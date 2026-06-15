<?php

namespace App\Http\Controllers;

use App\Models\VehicleTypes;
use Illuminate\Http\Request;

class VehicleContoller extends Controller
{
    public function index()
    {
        return view('vehicle.index', ['title' => 'Vehicle Type', 'datas' => VehicleTypes::all()]);
    }

    public function create()
    {
        return view('vehicle.create', ['title' => 'Vehicle Type']);
    }

    public function store(Request $request)
    {
        $data = $request->only([
            'type', 'perjam_pertama', 'perjam_berikutnya', 'max_perhari'
        ]);
        VehicleTypes::create($data);
        return redirect()->route('vehicle.index')->with('success', 'New vehicle type was successfully saved!');
    }
}
