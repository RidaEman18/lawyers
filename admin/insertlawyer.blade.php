@extends("admin.head_foot")
@section("title")
lawyers
@endsection

@section("content")
<!-- <style>
  .panel{
    width:100%;
    padding:30px;
    border-radius:10px;
    background:#fff;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}
</style> -->
 <section class="row justify-content-center">
    <div class="col-lg-10">
         @if(session('success'))
                    <div
                        class="alert alert-primary"
                        role="alert"
                    >
                        <strong>Alert Heading</strong>{{ session('success') }}
                    </div>
                    

                    @endif
        <form class="panel p-4 needs-validation" style="min-height:300px;" novalidate action="/lawyerstore" method="post" enctype="multipart/form-data">
            @csrf

            <div class="panel-header mb-4">
                <div>
                    <h2 class="h4 mb-1 section-title">
                        <i class="bi bi-person-plus"></i>
                        Insert Lawyers
                    </h2>
                   
                        
                    <p class="text-muted mb-0">
                        Create a lawyer account with validated fields.
                    </p>
                </div>
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Lawyer Name</label>
                    <input class="form-control" value="{{old('lname') }}" name="lname" type="text" >
                    <div class="invalid-feedback">Enter Lawyer Name</div>

                    @error('lname')
                    <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input class="form-control" name="lemail" type="email" >
                    <div class="invalid-feedback">Enter Email</div>
                    @error('lemail')
                    <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">License No</label>
                    <input class="form-control" name="license_no" type="text" >
                    <div class="invalid-feedback">Enter License Number</div>
                    @error('license_no')
                    <span class="text-danger">{{$message}}</span>
                    @enderror

                </div>

                <div class="col-md-6">
                    <label class="form-label">Experience (Years)</label>
                    <input class="form-control" name="experience_years" type="number" >
                    <div class="invalid-feedback">Enter Experience</div>
                    @error('experience_years')
                    <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>

                  <div class="col-md-6">
                    <label class="form-label">image</label>
                    <input class="form-control" name="image" type="file" >
                    <div class="invalid-feedback">image</div>
                    @error('image')
                    <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>

                <div class="col-md-6">
    <label class="form-label">Case Type</label>

    <select class="form-select" name="case_type_id" required>
        <option value="">Choose Case Type</option>
        <option value="1">Criminal</option>
        <option value="2">Civil</option>
        <option value="3">Divorce</option>
    </select>

    <div class="invalid-feedback">
        Please select a case type.
    </div>
</div>

            </div>

            <div class="text-end mt-4">
                <a href="#" class="btn btn-outline-secondary">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-person-check"></i>
                    Add Lawyer
                </button>
            </div>

        </form>
    </div>
</section>
@endsection