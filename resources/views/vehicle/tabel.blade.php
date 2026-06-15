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
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Vehicle Type</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">First Hour Charges</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Next Hour Charges</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Max Cost Per Day</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($datas as $nmr => $data)
                    <tr>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ $nmr + 1 }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ $data->type }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ $data->perjam_pertama }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ $data->perjam_berikutnya }}</p>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">{{ $data->max_perhari }}</p>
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