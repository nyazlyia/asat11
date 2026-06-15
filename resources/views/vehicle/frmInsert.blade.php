<div class="col-12">
    <div class="card mb-4">
        <div class="card-header pb-0">
            <h6>Input {{ $title }} Data</h6>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
            <form action="{{ route('vehicle.store') }}" method="post" id="frm">
                @csrf
                <div class="table-responsive p-0">
                    <div class="m-3">
                        <label class="form-label">Vehicle Type</label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" placeholder="Select Vehicle Type">
                        <option value="motorcycle">Motorcycle</option>
                        <option value="car">Car</option>
                        <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="m-3">
                        <label for="perjam_pertama" class="form-label">First Hour Charges</label>
                        <input type="number" class="form-control" id="perjam_pertama" name="perjam_pertama" placeholder="0">
                    </div>
                    <div class="m-3">
                        <label for="perjam_berikutnya" class="form-label">Next Hourly Charges</label>
                        <input type="number" class="form-control" id="perjam_berikutnya" name="perjam_berikutnya" placeholder="0">
                    </div>
                    <div class="m-3">
                        <label for="max_perhari" class="form-label">Max Cost Per Day</label>
                        <input type="number" class="form-control" id="max_perhari" name="max_perhari" placeholder="0">
                    </div>
                </div>
            </form>
        </div>
        <div class="m-3">
            <a href="{{route('vehicle.index')}}" class="btn btn-outline-secondary">Cancel</a>
            <button type="button" class="btn btn-primary" id="btnSimpan">Save {{$title}}</button>
        </div>
    </div>
</div>

    <script>
      var frm = document.getElementById('frm');
      var btnSimpan = document.getElementById('btnSimpan');
      var type = document.getElementById('type');
      var perjam_pertama = document.getElementById('perjam_pertama');
      var perjam_berikutnya = document.getElementById('perjam_berikutnya');
      var max_perhari = document.getElementById('max_perhari');

      btnSimpan.addEventListener('click', function(){
        if(type.value.trim() === ''){
          type.focus();
          swal("Invalid Data!", "Type cannot be empty!", "error");
        } else if(perjam_pertama.value.trim() === ''){
          perjam_pertama.focus();
          swal("Invalid Data!", "First Hour Charges cannot be empty!", "error");
        } else if(perjam_berikutnya.value.trim() === ''){
          perjam_berikutnya.focus();
          swal("Invalid Data!", "Next Hourly Charges cannot be empty!", "error");
        } else if(max_perhari.value.trim() === ''){
          max_perhari.focus();
          swal("Invalid Data!", "Max cost per day cannot be empty!", "error");
        } else {
          frm.submit();
        }
      });

    </script>
      </div>