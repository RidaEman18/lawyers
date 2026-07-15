@extends("website.head_foot")
@section("title")
Attorneyssingle
@endsection

@section("content")

<div class="container" style="margin:60px auto;">
    <div class="row align-items-stretch">

        <!-- Image -->
        <div class="col-md-6 mb-4">

            <div style="background:#fff;
                        border-radius:20px;
                        box-shadow:0 10px 30px rgba(0,0,0,.25);
                        padding:20px;
                        height:100%;">

                <img src="../lawyerimage/{{$thatlawyer->image}}"
                     style="width:100%;
                            height:700px;
                            object-fit:cover;
                            border-radius:15px;">

            </div>

        </div>

        <!-- Details -->
        <div class="col-md-6 mb-4">

            <div style="background:#fff;
                        border-radius:20px;
                        box-shadow:0 10px 30px rgba(0,0,0,.25);
                        padding:35px;
                        height:100%;">

                <h2 style="text-align:center;
                           font-size:38px;
                           font-weight:bold;
                           color:#000;
                           margin-bottom:30px;">
                    Lawyer Details
                </h2>

                <p style="font-size:24px;"><b>Name :</b> {{$thatlawyer->name}}</p>

                <p style="font-size:22px;"><b>Email :</b> {{$thatlawyer->email}}</p>

                <p style="font-size:22px;"><b>License No :</b> {{$thatlawyer->li_no}}</p>

                <p style="font-size:22px;"><b>Experience :</b> {{$thatlawyer->experience_years}} Years</p>

                <p style="font-size:26px;color:green;font-weight:bold;">
                    Price : 5000 Rs
                </p>

                @if($thatlawyer->case_type_id==1)
                    <p style="font-size:22px;color:#c0392b;font-weight:bold;">
                        Criminal
                    </p>
                @elseif($thatlawyer->case_type_id==2)
                    <p style="font-size:22px;color:#2980b9;font-weight:bold;">
                        Civil
                    </p>
                @elseif($thatlawyer->case_type_id==3)
                    <p style="font-size:22px;color:#8e44ad;font-weight:bold;">
                        Divorce
                    </p>
                @endif

                <hr>
                @if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

             <form action="{{ route('storebooking') }}" method="POST">
    @csrf
                    <input type="hidden" name="lawyerid" value="{{$thatlawyer->id}}">
                    <input type="hidden" name="lawyername" value="{{$thatlawyer->name}}">
                    <input type="hidden" name="lawyeremail" value="{{$thatlawyer->email}}">

                   <div class="mb-3">
    <label style="font-size:20px;font-weight:bold;">
        Case Description
    </label>

    <textarea
        class="form-control"
        name="casedescription"
        rows="4"
        placeholder="Enter your Description"
        style="font-size:18px;border-radius:10px;">{{ old('casedescription') }}</textarea>

  @error('casedescription')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>

                    <div class="mb-3">
    <label style="font-size:20px;font-weight:bold;">
        Booking Person
    </label>

    <input
        type="text"
        class="form-control"
        name="bookingperson"
        value="{{ old('bookingperson') }}"
        placeholder="Enter Your Name"
        style="height:55px;font-size:18px;border-radius:10px;">

 @error('bookingperson')
<div class="text-danger">{{ $message }}</div>
@enderror

</div>

                    <div class="mb-4">
    <label style="font-size:20px;font-weight:bold;">
        Reference
    </label>

    <input
        type="text"
        class="form-control"
        name="reference"
        value="{{ old('reference') }}"
        placeholder="Enter Reference"
        style="height:55px;font-size:18px;border-radius:10px;">

  @error('reference')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>

                    <button
                        type="submit"
                        class="btn btn-dark"
                        style="width:100%;
                               height:65px;
                               font-size:24px;
                               font-weight:bold;
                               border-radius:50px;
                               letter-spacing:1px;">

                        BOOK NOW

                    </button>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection