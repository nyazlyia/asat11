<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>{{ $title }} Data</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center justify-content-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No.</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ticket Number</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Police Number</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Location</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Vehicle Type</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Entry</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Exit</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total Hours</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total Pay</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($datas as $nmr => $data)
                    <tr>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ $nmr + 1 }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ $data->no_tiket }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ $data->no_polisi }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ optional($data->location)->location_name }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ optional($data->vehicleType)->type }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ $data->masuk }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ $data->keluar }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ $data->total_jam }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ $data->total_bayar }}</p>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>