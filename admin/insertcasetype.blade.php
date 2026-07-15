
@extends("admin.head_foot")
@section("title")
casetype
@endsection

@section("content")
 <section class="row g-3">
            <div class="col-12 col-xl-8">
              <form class="panel needs-validation" novalidate action="/casestore" method="post">
                @csrf
             <div class="panel-header"><div>
              <h2 class="h5 mb-1 section-title"><i class="bi bi-person-plus" aria-hidden="true"></i><span>case type</span></h2>
              
               @if(session('success'))
                    <div
                        class="alert alert-primary"
                        role="alert"
                    >
                        <strong>Alert Headi ng</strong>{{ (session('success')) }}
                    </div>
                    

                    @endif
                    
              <p class="text-muted mb-0">Create a user account with validated fields.</p></div></div>

                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="casename">casename</label>
                    <input class="form-control"  name="casename" id="casename" type="text">
                    <div class="invalid-feedback">casename</div>
                    @error('casename')
                    <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>
                  <div class="col-md-6">
                    <label class="form-label"  for="casedescription">casedescription</label>
                    <input class="form-control" name="casedescription"  id="casedescription" type="text">
                    <div class="invalid-feedback">casedescription</div>
                     @error('casedescription')
                    <span class="text-danger">{{$message}}</span>
                    @enderror
                  </div>
               </div>
                
                 
                <div class="d-flex flex-wrap justify-content-end gap-2 mt-4"><a class="btn btn-outline-secondary" href="users.html">Cancel</a><button class="btn btn-primary" type="submit"><i class="bi bi-person-check" aria-hidden="true"></i>Add case</button></div>
              </form>
            </div>
           
            </div>
          </section>
        </div>
      </main>
@endsection

