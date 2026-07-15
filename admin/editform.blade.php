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
        <form class="panel p-4 needs-validation" style="min-height:300px;" novalidate action="/LawyerController" method="post" enctype="multipart/form-data">>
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
                    <input class="form-control" name="uname" value="{{$sort->name}}" type="text" required>
                    <div class="invalid-feedback">Enter Lawyer Name</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input class="form-control" name="lemail"  value="{{$sort->email}}" type="email" required>
                    <div class="invalid-feedback">Enter Email</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">License No</label>
                    <input class="form-control" name="li_no"  value="{{$sort->li_no}}" type="text" required>
                    <div class="invalid-feedback">Enter License Number</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Experience (Years)</label>
                    <input class="form-control" name="experience_years" value="{{$sort->experience_years}} type="number" required>
                    <div class="invalid-feedback">Enter Experience</div>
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