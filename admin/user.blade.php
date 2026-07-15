@extends("admin.head_foot")
@section("title")
fetchlawyers
@endsection

@section("content")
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
                    
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody>
            @foreach($lawyer as $l)
            @if($l->role== 0)
            <tr>
              <td class="fw-semibold">{{$l->id}}</td>
              <td>{{$l->name}}</td>
              <td>{{$l->email}}</td>
              <td>{{$l->address}}</td>
                
              
               
            </tr>
            @endif

            @endforeach
            </tbody>
</table>
          </section>

          <br>
   

      

      
        
@endsection
