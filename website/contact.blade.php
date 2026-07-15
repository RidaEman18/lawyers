@extends("website.head_foot")
@section("title")
Contact
@endsection

@section("content")
<div class="page-title">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="content">
                        <h2 class="title-banner">contact</h2>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing<br> elit sed do eius mod tempor incididunt</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <ul class="breadcrumb">
                        <li><a href="#" class="active">Home</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div><!-- page-title -->
    <div class="contact clearfix">
        <div class="container">
            <div class="contact-us">
                <div class="title-section text-center">
                    <h3 class="flat-title">Connect With Us</h3>
                    <p class="sub-title">Dolore magna aliqu onoet enim ad minim veniam</p>
                </div>
                <div class="contact-options">
                    <div class="icon-box">
                        <div class="icon">
                            <i class="fa fa-map-marker" aria-hidden="true"></i>
                        </div>
                        <div class="content-info">
                            <h4 class="name">Address</h4>
                            <div class="info-wrap">
                                <p>cheel chowk liyari town</p>
                            </div>
                        </div>
                    </div>
                    <div class="icon-box border-both-sides">
                        <div class="icon">
                            <i class="fa fa-phone" aria-hidden="true"></i>
                        </div>
                        <div class="content-info">
                            <h4 class="name">Phone Number</h4>
                            <div class="info-wrap">
                                <p>03700355167</p>
                                <p>03022689081</p>
                            </div>
                        </div>
                    </div>
                    <div class="icon-box">
                        <div class="icon">
                            <i class="fa fa-envelope" aria-hidden="true"></i>
                        </div>
                        <div class="content-info">
                            <h4 class="name">Email Address</h4>
                            <div class="info-wrap">
                                <p>bilal2507f@aptechgdn.net</p>
                                <p>moiz2507f@aptechgdn.net</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- contact -->
    <div class="write-something">
        <div class="container">
            <div class="title-section text-center">
                <h3 class="flat-title">Write Us Something</h3>
            </div>
            @if(session('success'))
            <script>
                alert("form done")
            </script>
            @endif
            <form action="/formstore" class="form-message-pct" method="post">
                @csrf

                @if(session('success'))
                <div
                    class="alert alert-primary alert-dismissible fade show"
                    role="alert"
                >
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"
                    ></button>
                    <strong>Alert Heading</strong>{{ session('success')}}
                </div>
                
                <script>
                    var alertList = document.querySelectorAll(".alert");
                    alertList.forEach(function (alert) {
                        new bootstrap.Alert(alert);
                    });
                </script>
                
                @endif
                <div class="text-wrap d-md-flex clearfix">
                    <div class="wr-sm">
                        <input type="text" class="your-name" name="uname" placeholder="Your name">
                        @error('uname')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="wr-sm">
                        <input type="text" class="your-email" name="uemail" placeholder="Your email">
                         @error('uemail')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="wr-sm">
                        <input type="text" class="your-phone" name="uphone" placeholder="Your phone">
                        @error('uphone')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                </div>
                <textarea  id="comment-message" rows="8" name="umessage" placeholder="Write your message here"></textarea>
                @error('umessage')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                <div class="fl-btn">
                    <button class="hvr-vertical" type="submit">send now</button>
                </div>
            </form>
        </div>
    </div><!-- write-something -->
    <div class="flat-map">
        
    </div>
@endsection