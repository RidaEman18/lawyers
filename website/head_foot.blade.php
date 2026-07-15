<!DOCTYPE html>
<html lang="zxx">

<!--   22 Nov 2019 12:00:55 GMT -->
<head>
    <meta charset="UTF-8">
    <title>@yield("title") Suprimo</title>

    <!-- Mobile Specific Metas-->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    
    <!-- Bootstrap-->
    <link rel="stylesheet" href="../websiteassets/stylesheet/bootstrap.css">

    <!-- Template Style-->
    <link rel="stylesheet" href="../websiteassets/stylesheet/all.css">
    <link rel="stylesheet" href="../websiteassets/stylesheet/animate.css">
    <link rel="stylesheet" href="../websiteassets/stylesheet/style.css">
    <link rel="stylesheet" href="../websiteassets/stylesheet/shortcodes.css">
    <link rel="stylesheet" href="../websiteassets/stylesheet/responsive.css">
    <link rel="stylesheet" href="../websiteassets/stylesheet/flexslider.css">
    <link rel="stylesheet" href="rev-slider/css/layers.css">
    <link rel="shortcut icon" href="../websiteassets/images/logo/01.png" type="image/x-icon">
    <link rel="stylesheet" href="../websiteassets/rev-slider/css/navigation.css">
    <link rel="stylesheet" href="../websiteassets/rev-slider/css/settings.css">

    <link href="icon/favicon.ico" rel="shortcut icon">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body class="counter-scroll">
    <div id="loading-overlay">
        <div class="loader"></div>
    </div>
    <div class="top-bar">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <ul class="flat-information d-lg-flex align-items-center">
                        <li class="email"><a href="#" title="Email">moiz2507f@aptechgdn.net</a></li>
                        <li class="address"><a href="#" title="Address">cheel chowk, Lyari Town</a></li>
                    </ul>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="flat-contact-us d-lg-flex align-items-center">
                        <a href="#" class="phone">03700355167</a>
                        <a href="#" class="cosulting hvr-vertical">FREE COSULTING
                            <div class="border-animate">
                                <div class="top"></div>
                                <div class="right"></div>
                                <div class="bottomb"></div>
                                <div class="left"></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- top-bar -->
    <header id="header" class="header bg-color">
        <div class="container">
            <div class="flex-header">
                <div id="logo" class="logo">
                </div>
                <div class="content-menu">
                    <div class="nav-wrap">
                        <div class="btn-menu"><span></span></div>
                        <nav id="mainnav" class="mainnav">
                            <ul class="menu">
                                <li>
                                    <a href="/index" class="active">Home</a>
                                    <ul class="sub-menu">
                                        <li><a href="/index" class="active">Home 1</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="#">About</a>
                                    <ul class="sub-menu">
                                        <li><a href="/about">About</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="#">Practice Area</a>
                                    <ul class="sub-menu">
                                        <li><a href="/practicearea">Practice area</a></li>
                                        <li><a href="/practicesinglearea">Practice single</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="#">Attorneys</a>
                                    <ul class="sub-menu">
                                        <li><a href="/fetchlawyerweb">Attorneys</a></li>
                                        <li><a href="/Attorneyssingle">Attorneys single</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="#">Cases</a>
                                    <ul class="sub-menu">
                                        <li><a href="/caseresult">Case results</a></li>
                                        <li><a href="/casedetails">Case details</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="#">News</a>
                                    <ul class="sub-menu">
                                        <li><a href="/blog">Blog</a></li>
                                        <li><a href="/blogsingle">Blog single</a></li>
                                    </ul>
                                </li>   
                                <li>
                                    <a href="#">Contact</a>
                                    <ul class="sub-menu">
                                        <li><a href="/contact">Contact</a></li>
                                        <li><a href="/faq">FAQ</a></li>
                                    </ul>
                                </li> 

                                @auth

                                 
                                   <li><a href="/faq">{{ Auth::user()->name }}</a></li>
                       
                                    
                                <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                 <button type="submit">logout</button>

                    
</form>

@else

                                <li><a href="{{ route('login') }}">login</a></li>
                             <li><a href="{{ route('register') }}">register</a></li>
                             @endauth
                        </nav>
                    </div>
                    <div class="flat-show-search">
                        <div class="show-search">
                            <a href="#"><i class="fa fa-search" aria-hidden="true"></i></a>                                             
                        </div>   
                        <div class="top-search">  
                            <div>                      
                                <form action="#" id="searchform-all" method="get">
                                    <input type="text" id="s" class="ss" placeholder="Search...">
                                    <button class="search-submit">
                                        <i class="fa fa-search" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header><!-- header -->
   @yield("content")
    <footer id="footer" class="footer">
        <div class="footer-widgets">
            <div class="container">
                <div class="footer-top">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="widget widget-contact mg-footer-mbb">
                                <h2 class="widget-title">Contact</h2>
                                <div class="content">
                                    <ul>
                                        <li><span class="text address">cheel chowk, Lyari Town</span></li>
                                        <li><span class="text phone">03700355167</span></li>
                                        <li><span class="text email">moiz2507f@aptechgdn.net</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="widget widget-services mg-footer-mbb">
                                <h2 class="widget-title">About</h2>
                                <div class="content">
                                    <ul class="widget-menu">
                                        <li><a href="#">About us</a></li>
                                        <li><a href="#">home</a></li>
                                        <li><a href="#">About</a></li>
                                        <li><a href="#">practicearea</a></li>
                                        <li><a href="#">practicesinglearea</a></li>
                                        <li><a href="#">Attorney</a></li>
                                          <li><a href="#">Attorneyssingle</a></li>
                                            <li><a href="#">caseresult</a></li>
                                              <li><a href="#">casedetails</a></li>
                                                <li><a href="#">blog</a></li>
                                                 <li><a href="#">blogsingle</a></li>
                                                  <li><a href="#">Contact</a></li>
                                                  <li><a href="#">FAQ</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="widget widget-services mg-footer-mbs">
                                <h2 class="widget-title">Help Desk</h2>
                                <div class="content">
                                    <ul class="widget-menu">
                                        <li><a href="#">Customer Care</a></li>
                                        <li><a href="#">Legal Help</a></li>
                                        <li><a href="#">Service</a></li>
                                        <li><a href="#">Donation</a></li>
                                        <li><a href="#">Child Care</a></li>
                                        <li><a href="#">Presonal Care</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="widget widget-newsletter">
                                <h2 class="widget-title">Newsletter</h2>
                                <div class="content">
                                    <p>Subscribe to our newsletter to receive the latest legal updates, expert advice, and important news to help you stay informed and protect your rights.</p>
                                    <form action="#" class="form-email-footer">
                                        <input type="text" class="your-email" placeholder="Your email">
                                        <button class="btn-email">
                                            <i class="fa fa-envelope" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-bottom">
                    <div class="row">
                        <div class="col-lg-6 col-md-12">
                            <div class="widget widget-text mg-footer-mbb">
                                <div class="content">
                                    <div class="images-logo">
                                        <img src="../websiteassets/images/footer/07.png" alt="images">
                                    </div>
                                    <p>
                                        Naboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proiden
                                    </p>
                                    <div class="list-socials">
                                        <a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                                        <a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                                        <a href="#"><i class="fa fa-google-plus" aria-hidden="true"></i></a>
                                        <a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-5 col-sm-5">
                            <div class="widget widget-gallery mg-footer-mbs clearfix">
                                <h2 class="widget-title">Gallery</h2>
                                <div class="content">
                                    <div class="images-gallery hv-gallery-icon">
                                        <div class="overlay-gallery">
                                            <div class="item-link">
                                                <a href="#" class="popup-gallery"><i class="fa fa-search" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <img src="../websiteassets/images/footer/01.png" alt="images">
                                    </div>
                                    <div class="images-gallery hv-gallery-icon">
                                        <div class="overlay-gallery">
                                            <div class="item-link">
                                                <a href="#" class="popup-gallery"><i class="fa fa-search" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <img src="../websiteassets/images/footer/02.png" alt="images">
                                    </div>
                                    <div class="images-gallery hv-gallery-icon">
                                        <div class="overlay-gallery">
                                            <div class="item-link">
                                                <a href="#" class="popup-gallery"><i class="fa fa-search" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <img src="../websiteassets/images/footer/03.png" alt="images">
                                    </div>
                                    <div class="images-gallery hv-gallery-icon">
                                        <div class="overlay-gallery">
                                            <div class="item-link">
                                                <a href="#" class="popup-gallery"><i class="fa fa-search" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <img src="../websiteassets/images/footer/04.png" alt="images">
                                    </div>
                                    <div class="images-gallery hv-gallery-icon">
                                        <div class="overlay-gallery">
                                            <div class="item-link">
                                                <a href="#" class="popup-gallery"><i class="fa fa-search" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <img src="../websiteassets/images/footer/05.png" alt="images">
                                    </div>
                                    <div class="images-gallery hv-gallery-icon">
                                        <div class="overlay-gallery">
                                            <div class="item-link">
                                                <a href="#" class="popup-gallery"><i class="fa fa-search" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <img src="../websiteassets/images/footer/06.png" alt="images">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-7 col-sm-7">
                            
                    </div>
                </div>
            </div>
            <div class="bottom">
                <div class="container">
                    <div class="bottom-wrap">
                        <div class="row">
                            <div class="col-lg-5 col-md-12">
                                <div class="copyright">
                                    <a href="templateshub.net">Templateshub</a>
                                </div>
                            </div>
                            <div class="col-lg-7 col-md-12">
                                <div class="menu-footer">
                                    <ul>
                                        <li><a href="#">Terms & Condition</a></li>
                                        <li><a href="#">Privacy Policy</a></li>
                                        <li><a href="#">Legal</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a id="scroll-top" class="show"></a>
    </footer><!-- footer -->
    
    <script src="../websiteassets/javascript/jquery.min.js"></script>
    <script src="../websiteassets/javascript/plugins.js"></script>
    <script src="../websiteassets/javascript/jquery-ui.js"></script>
    <script src="../websiteassets/javascript/gmap3.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCo_pcAdFNbTDCAvMwAD19oRTuEmb9M50c"></script>
    <script src="../websiteassets/javascript/jquery-isotope.js"></script>
    <script src="../websiteassets/javascript/equalize.min.js"></script>
    <script src="../websiteassets/javascript/jquery-countTo.js"></script>
    <script src="../websiteassets/javascript/flex-slider.min.js"></script>
    <script src="../websiteassets/javascript/main.js"></script>

    <!-- slider -->
    <script src="../websiteassets/rev-slider/js/jquery.themepunch.tools.min.js"></script>
    <script src="../websiteassets/rev-slider/js/jquery.themepunch.revolution.min.js"></script>
    <script src="../websiteassets/javascript/rev-slider.js"></script>

    <!-- Load Extensions only on Local File Systems ! The following part can be removed on Server for On Demand Loading -->
    <script src="../websiteassets/rev-slider/js/extensions/extensionsrevolution.extension.actions.min.js"></script>
    <script src="../websiteassets/rev-slider/js/extensions/extensionsrevolution.extension.carousel.min.js"></script>
    <script src="../websiteassets/rev-slider/js/extensions/extensionsrevolution.extension.kenburn.min.js"></script>
    <script src="../websiteassets/rev-slider/js/extensions/extensionsrevolution.extension.layeranimation.min.js"></script>
    <script src="../websiteassets/rev-slider/js/extensions/extensionsrevolution.extension.migration.min.js"></script>
    <script src="../websiteassets/rev-slider/js/extensions/extensionsrevolution.extension.navigation.min.js"></script>
    <script src="../websiteassets/rev-slider/js/extensions/extensionsrevolution.extension.parallax.min.js"></script>
    <script src="../websiteassets/rev-slider/js/extensions/extensionsrevolution.extension.slideanims.min.js"></script>
    <script src="../websiteassets/rev-slider/js/extensions/extensionsrevolution.extension.video.min.js"></script>
</body>

<!--   22 Nov 2019 12:03:04 GMT -->
</html>