@extends("admin.head_foot")
@section("title")
fetchlawyers
@endsection

@section("content")
 <a class="btn btn-danger" href="{{ url('/export-lawyers') }}" >Export to Excel</a>
 <section class="panel">
            <div class="panel-header">
              <div><h2 class="h5 mb-1 section-title"><i class="bi bi-table" aria-hidden="true"></i>
              <span>Pending Lawyer</span>
            </h2><p class="text-muted mb-0">Searchable responsive table for orders and customer data.</p></div><input class="form-control form-control-sm table-search" type="search" placeholder="Search orders" data-table-search="ordersTable" aria-label="Search orders"></div>
            <div class="table-responsive">
       <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
                <thead>
                  <tr>
                    <th>id</th>
                    <th>name</th>
                    <th>email</th>
                    <th>Status</th>
                     <th>image</th>
                    <th>Action</th>
                      <th>Action</th>
                      <th>Action</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody>
            @foreach($lawyer as $l)
            @if($l->status== 'pending')
            <tr>
              <td class="fw-semibold">{{$l->id}}</td>
              <td>{{$l->name}}</td>
              <td>{{$l->email}}</td>
              <td>{{$l->status}}</td>
                <td><img src="lawyerimage/{{$l->image}}" alt="" height="50px" width="50px" class="rounded-pill"></td>
              <td><a href="/approved/{{$l->id}}" class="btn btn-info">Approved</a></td>
              <td><a href="/reject/{{$l->id}}" class="btn btn-danger">Rejected</a></td>
                <td><a href="/deleterecord/{{$l->id}}" class="btn btn-success">delete</a></td> <td><a href="/editform/{{$l->id}}" class="btn btn-primary">edit</a></td>
            </tr>
            @endif

            @endforeach
            </tbody>
</table>
          </section>

          <br>
          
       <section class="panel">
            <div class="panel-header">
              <div><h2 class="h5 mb-1 section-title"><i class="bi bi-table" aria-hidden="true"></i>
              <span>Approved Lawyer</span>
            </h2><p class="text-muted mb-0">Searchable responsive table for orders and customer data.</p></div><input class="form-control form-control-sm table-search" type="search" placeholder="Search orders" data-table-search="ordersTable" aria-label="Search orders"></div>
            <div class="table-responsive">
       <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
                <thead>
                  <tr>
                    <th>id</th>
                    <th>name</th>
                    <th>email</th>
                    <th>Status</th>
                    <th>image</th>
                     <th>Action</th>
                     <th>Action</th>
                     <th>Action</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody>
            @foreach($lawyer as $l)
             @if($l->status== 'Approved')
            <tr>
              <td class="fw-semibold">{{$l->id}}</td>
              <td>{{$l->name}}</td>
              <td>{{$l->email}}</td>
              <td>{{$l->status}}</td>
              <td><img src="lawyerimage/{{$l->image}}" alt="" height="50px" width="50px" class="rounded-pill"></td>
              <td><a href="/pending/{{$l->id}}" class="btn btn-warning">pending</a></td>
              <td><a href="/reject/{{$l->id}}" class="btn btn-danger">Rejected</a></td>
               <td><a href="/editform/{{$l->id}}" class="btn btn-primary">edit</a></td>
                <td><a href="/deleterecord/{{$l->id}}" class="btn btn-success">delete</a></td>
            </tr>
            @endif
            @endforeach
            </tbody>
</table>
          </section>

            <br>

           <section class="panel">
            <div class="panel-header">
              <div><h2 class="h5 mb-1 section-title"><i class="bi bi-table" aria-hidden="true"></i>
              <span>Rejected Lawyer</span>
            </h2><p class="text-muted mb-0">Searchable responsive table for orders and customer data.</p></div><input class="form-control form-control-sm table-search" type="search" placeholder="Search orders" data-table-search="ordersTable" aria-label="Search orders"></div>
            <div class="table-responsive">
       <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
                <thead>
                  <tr>
                    <th>id</th>
                    <th>name</th>
                    <th>email</th>
                    <th>Status</th>
                     <th>image</th>
                  <th>Action</th>
                  <th>Action</th>
                  <th>Action</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody>
            @foreach($lawyer as $l)
             @if($l->status== 'rejected')
            <tr>
              <td class="fw-semibold">{{$l->id}}</td>
              <td>{{$l->name}}</td>
              <td>{{$l->email}}</td>
              <td>{{$l->status}}</td>
              <td><img src="lawyerimage/{{$l->image}}" alt="" height="50px" width="50px" class="rounded-pill"></td>
                <td><a href="/approved/{{$l->id}}" class="btn btn-info">Approved</a></td>
                 <td><a href="/pending/{{$l->id}}" class="btn btn-warning">pending</a></td>
                 <td><a href="/editform/{{$l->id}}" class="btn btn-primary">edit</a></td>
                <td><a href="/deleterecord/{{$l->id}}" class="btn btn-success">delete</a></td>
            
              <td></td>
              <td></td>
             
            </tr>
            @endif
            @endforeach
            </tbody>
</table>
          </section>
          

      

      
        
@endsection
