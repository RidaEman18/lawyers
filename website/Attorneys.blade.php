@extends("website.head_foot")
@section("title")
Attorneyssingle
@endsection

@section("content")
<link rel="stylesheet" href="websiteassets/rev-slider/css/navigation.css">
   <div class="page-title">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="content">
                        <h2 class="title-banner">attorneys</h2>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing<br> elit sed do eius mod tempor incididunt</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <ul class="breadcrumb">
                        <li><a href="#" class="active">Home</a></li>
                        <li><a href="#">Attorneys</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div><!-- page-title -->
    <div class="attorneys attorneys-style1">
        <div class="container">
            <div class="title-section text-center">
                <h3 class="flat-title">Our Attorney</h3>
                <p class="sub-title">Dolore magna aliqu onoet enim ad minim veniam</p>
            </div>
            <div class="attorneys-details">
                   <div class="row">
                    <div class="col-md-6">
                        <select name="case_type" id="caseid" class="form-control">
    <option value="" selected disabled>Select Your Type</option>
    <option value="1">Criminal</option>
    <option value="2">Civil</option>
    <option value="3">Divorce</option>
</select>
                    </div>
                      <div class="col-md-6">
                        <input type="text" placeholder="search..." id="searchid" class="form-control">
                    </div>
                </div>
                <div class="row" id="recordshow">

                    
                   
                </div>
            </div>
        </div>
    </div><!-- attorneys -->
    <div class="featured-banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-sm-12">
                    <div class="content">
                        <h6 class="title">Lets solve your problem today</h6>
                        <p>Lorem ipsum dolor sit amet, consecte dunt ut labore</p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-12">
                    <div class="fl-btn">
                        <a href="#" class="hvr-vertical">read more</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id=""></div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
 function load() {

    console.log("load() called");

    let caseid = $("#caseid").val();
    console.log("Case ID:", caseid);

    if (!caseid) {
        console.log("No case selected");
        $("#recordshow").html("");
        return;
    }

    $.ajax({
        url: "/getresult/" + caseid,
        type: "GET",
        data: {
            search: $("#searchid").val()
        },

        beforeSend: function () {
            console.log("AJAX Request Sent");
        },

        success: function(response) {

    let html = "";

    if(response.length == 0){

      html += `
<div class="col-12"> <div class="alert alert-danger text-center"> <h3>Record Not Found</h3> </div> </div>
`;

    }else{

        $.each(response,function(index,lawyer){

  html += `
<div class="col-lg-3 col-md-4 col-sm-6 mb-4">

    <div style="
        background:#fff;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 12px 30px rgba(0,0,0,.25);
        transition:.3s;
        text-align:center;
        height:100%;
        border:1px solid #eee;
    ">

        <img src="../lawyerimage/${lawyer.image}"
        style="
            width:100%;
            height:300px;
            object-fit:cover;
        ">

        <div style="padding:20px;">

            <h4 style="
                font-size:26px;
                font-weight:bold;
                color:#000;
                margin-bottom:15px;">
                ${lawyer.name}
            </h4>

            <p style="font-size:17px;color:#555;">
                <strong>Email:</strong><br>
                ${lawyer.email}
            </p>

            <p style="font-size:17px;color:#555;">
                <strong>License No:</strong><br>
                ${lawyer.li_no}
            </p>

            <p style="font-size:17px;color:#555;">
                <strong>Experience:</strong><br>
                ${lawyer.experience_years} Years
            </p>

            <a href="/movetobooking/${lawyer.id}"
            style="
                display:block;
                width:100%;
                margin-top:18px;
                padding:14px;
                background:#000;
                color:#fff;
                font-size:20px;
                font-weight:bold;
                text-decoration:none;
                border-radius:50px;
                transition:.3s;
                letter-spacing:1px;
            ">
                BOOK NOW
            </a>

        </div>

    </div>

</div>
`;
        });

    }

    $("#recordshow").html(html);
},

        error: function(xhr, status, error) {
            console.log("AJAX Error");
            console.log("Status:", status);
            console.log("Error:", error);
            console.log(xhr.responseText);
        }
    });
}

$("#caseid").change(function () {
    console.log("Dropdown Changed");
    load();
});

$("#searchid").keyup(function () {
    console.log("Search Keyup");
    load();
});



</script>

@endsection
<!-- 
html += `
<div class="col-lg-4 col-md-6 mb-4">

<div style="
background:#fff;
border-radius:25px;
box-shadow:0 15px 35px rgba(0,0,0,.25);
overflow:hidden;
padding:20px;
text-align:center;
height:100%;
">

<img src="../lawyerimage/${lawyer.image}"
style="
width:100%;
height:320px;
object-fit:cover;
border-radius:20px;
">

<h2 style="
margin-top:20px;
font-size:30px;
font-weight:bold;
color:#111;
">
${lawyer.name}
</h2>

<p style="font-size:18px;color:#555;margin:8px 0;">
<b>Email:</b><br>
${lawyer.email}
</p>

<p style="font-size:18px;color:#555;margin:8px 0;">
<b>License No:</b><br>
${lawyer.li_no}
</p>

<p style="font-size:18px;color:#555;margin:8px 0;">
<b>Experience:</b><br>
${lawyer.experience_years} Years
</p>

<a href="/movetobooking/${lawyer.id}"
style="
display:block;
margin-top:20px;
background:#000;
color:#fff;
padding:16px;
font-size:22px;
font-weight:bold;
border-radius:50px;
text-decoration:none;
">
BOOK NOW
</a>

</div>

</div>
`; -->