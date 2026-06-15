<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

use App\Models\Location;
use App\Models\VehicleTypes;
use Carbon\Carbon;

class TransactionsContoller extends Controller
{
    public function index()
    {
        $locations = Location::all();
        $types = VehicleTypes::all();
        $openTickets = Transaction::whereNull('keluar')->orderBy('masuk','desc')->limit(5)->get();
        $allOpen = Transaction::whereNull('keluar')->with('vehicleType')->get();
        $transactions = Transaction::with(['location', 'vehicleType'])->orderBy('masuk','desc')->get();

        $locationStatus = [];
        foreach ($locations as $location) {
            $parkedMotorcycle = $allOpen->where('id_lokasi', $location->id)->filter(function ($tx) {
                return $tx->vehicleType && $tx->vehicleType->type === 'motorcycle';
            })->count();
            $parkedCar = $allOpen->where('id_lokasi', $location->id)->filter(function ($tx) {
                return $tx->vehicleType && $tx->vehicleType->type === 'car';
            })->count();
            $parkedOther = $allOpen->where('id_lokasi', $location->id)->filter(function ($tx) {
                return $tx->vehicleType && $tx->vehicleType->type === 'other';
            })->count();

            $locationStatus[$location->id] = [
                'parked_motorcycle' => $parkedMotorcycle,
                'parked_car' => $parkedCar,
                'parked_other' => $parkedOther,
                'available_motorcycle' => max(0, $location->max_motorcycle - $parkedMotorcycle),
                'available_car' => max(0, $location->max_car - $parkedCar),
                'available_other' => max(0, $location->other - $parkedOther),
            ];
        }

        $nextTicketId = (Transaction::max('id') ?? 0) + 1;

        return view('transactions.index', [
            'title' => 'Transaction',
            'locations' => $locations,
            'types' => $types,
            'openTickets' => $openTickets,
            'transactions' => $transactions,
            'locationStatus' => $locationStatus,
            'nextTicketId' => $nextTicketId,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'no_polisi' => 'nullable|string',
            'id_lokasi' => 'required|exists:locations,id',
            'id_jenis' => 'required|exists:vehicle_types,id'
        ]);

        $location = Location::find($data['id_lokasi']);
        $type = VehicleTypes::find($data['id_jenis']);

        $openCount = Transaction::whereNull('keluar')
            ->where('id_lokasi', $location->id)
            ->where('id_jenis', $type->id)
            ->count();

        $capacityField = $type->type === 'motorcycle' ? 'max_motorcycle' : ($type->type === 'car' ? 'max_car' : 'other');
        $capacity = $location->{$capacityField};

        if ($openCount >= $capacity) {
            return redirect()->route('transactions.index')->with('error', sprintf('%s for %s is full.', ucfirst($type->type), $location->location_name));
        }

        $nextId = (Transaction::max('id') ?? 0) + 1;
        $ticketNumber = now()->format('YmdHis') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        $transaction = Transaction::create([
            'no_tiket' => $ticketNumber,
            'no_polisi' => $data['no_polisi'] ?? null,
            'id_lokasi' => $location->id,
            'id_jenis' => $type->id,
            'masuk' => Carbon::now(),
            'perjam_pertama' => $type->perjam_pertama,
            'perjam_berikutnya' => $type->perjam_berikutnya,
            'max_perhari' => $type->max_perhari,
        ]);

        return redirect()->route('transactions.index')->with('success', "Vehicle entered: $ticketNumber");
    }

    // Exit by ticket number
    public function exitVehicle(Request $request)
    {
        $req = $request->validate([
            'no_tiket' => 'required|string'
        ]);

        $ticket = trim($req['no_tiket']);
        $tx = Transaction::where('no_tiket', $ticket)->whereNull('keluar')->first();
        if (! $tx) {
            return redirect()->route('transactions.index')->with('error','Open ticket not found');
        }

        $tx->keluar = Carbon::now();

        $minutes = max(1, $tx->keluar->diffInMinutes($tx->masuk));
        $hours = (int) ceil($minutes / 60);
        $tx->total_jam = $hours;

        $total = 0;
        if ($tx->id_jenis) {
            $type = VehicleTypes::find($tx->id_jenis);
            if ($type) {
                if ($minutes > 1440) {
                    $fullDays = intdiv($minutes, 1440);
                    $remainingMinutes = $minutes % 1440;
                    $total = $fullDays * $type->max_perhari;

                    if ($remainingMinutes > 0) {
                        $remainingHours = max(1, (int) ceil($remainingMinutes / 60));
                        $remainingTotal = $type->perjam_pertama + ($remainingHours - 1) * $type->perjam_berikutnya;
                        $total += min($remainingTotal, $type->max_perhari);
                    }
                } else {
                    $total = $type->perjam_pertama;
                    if ($hours > 1) {
                        $total += ($hours - 1) * $type->perjam_berikutnya;
                    }
                    if ($total > $type->max_perhari) {
                        $total = $type->max_perhari;
                    }
                }
            }
        }

        $tx->total_bayar = $total;
        $tx->save();

        return redirect()->route('transactions.index')->with('success', "Vehicle exited: {$tx->no_tiket}");
    }
}
