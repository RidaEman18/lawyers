@extends("website.head_foot")
@section("title")
blog
@endsection

@section("content")
 <div class="page-title">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="content">
                        <h2 class="title-banner">latest news</h2>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing<br> elit sed do eius mod tempor incididunt</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <ul class="breadcrumb">
                        <li><a href="#" class="active">Home</a></li>
                        <li><a href="#">News</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div><!-- page-title -->
    <div class="blog-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12">
                    <div class="post-blog">
                        <article class="main-post mg-bottom-bl">
                            <div class="featured-post">
                                <div class="entry-img">
                                    <a href="#"> <img src="../websiteassets/images/blog/10.png" alt="images"></a>
                                </div>
                            </div>
                            <div class="post-content content-blog clearfix">
                                <div class="post-meta-left">
                                    <div class="clendar-wrap">
                                        <div class="day">17</div>
                                        <div class="month">sep</div>
                                    </div>
                                </div>
                                <div class="post-meta-right">
                                    <div class="entry-content-bl">
                                        <h3 class="title"><a href="#">Mauris et neque hendrerit bortis turpis giat nisl</a></h3>
                                        <p>
                                            quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="post-footer-bl d-sm-flex">
                                <ul class="post-author d-flex align-items-center">
                                    <li class="author"><a href="#" title="">Johnson Doe</a></li>
                                    <li class="comment"><a href="#" title="">234</a></li>
                                </ul>
                                <div class="fl-btn d-flex">
                                    <a href="#" class="hvr-vertical">read more</a>
                                </div>
                            </div>
                        </article>
                        <article class="main-post mg-bottom-bl">
                            <div class="featured-post">
                                <div class="entry-img">
                                    <a href="#"> <img src="../websiteassets/images/blog/11.png" alt="images"></a>
                                </div>
                            </div>
                            <div class="post-content content-blog clearfix">
                                <div class="post-meta-left">
                                    <div class="clendar-wrap">
                                        <div class="day">17</div>
                                        <div class="month">sep</div>
                                    </div>
                                </div>
                                <div class="post-meta-right">
                                    <div class="entry-content-bl">
                                        <h3 class="title"><a href="#">Mauris et neque hendrerit bortis turpis giat nisl</a></h3>
                                        <p>
                                            quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="post-footer-bl d-sm-flex">
                                <ul class="post-author d-flex align-items-center">
                                    <li class="author"><a href="#" title="">Johnson Doe</a></li>
                                    <li class="comment"><a href="#" title="">234</a></li>
                                </ul>
                                <div class="fl-btn d-flex">
                                    <a href="#" class="hvr-vertical">read more</a>
                                </div>
                            </div>
                        </article>
                        <article class="main-post mg-bottom-bl">
                            <div class="featured-post">
                                <div class="entry-img">
                                    <a href="#"> <img src="../websiteassets/images/blog/12.png" alt="images"></a>
                                </div>
                            </div>
                            <div class="post-content content-blog clearfix">
                                <div class="post-meta-left">
                                    <div class="clendar-wrap">
                                        <div class="day">17</div>
                                        <div class="month">sep</div>
                                    </div>
                                </div>
                                <div class="post-meta-right">
                                    <div class="entry-content-bl">
                                        <h3 class="title"><a href="#">Mauris et neque hendrerit bortis turpis giat nisl</a></h3>
                                        <p>
                                            quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="post-footer-bl d-sm-flex">
                                <ul class="post-author d-flex align-items-center">
                                    <li class="author"><a href="#" title="">Johnson Doe</a></li>
                                    <li class="comment"><a href="#" title="">234</a></li>
                                </ul>
                                <div class="fl-btn d-flex">
                                    <a href="#" class="hvr-vertical">read more</a>
                                </div>
                            </div>
                        </article>
                        <div class="flat-pagination mg-pagination text-center">
                            <ul>
                                <li><a href="#" class="numbers">1</a></li>
                                <li><a href="#" class="numbers">2</a></li>
                                <li><a href="#" class="numbers">3</a></li>
                                <li><a href="#" class="numbers current">
                                        <span class="fa fa-angle-right" aria-hidden="true"></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="sidebar">
                        <div class="widget widget-search">
                            <h3 class="widget-title"><span>search</span></h3>
                            <form action="#" class="form-search">
                                <input type="text" class="search" placeholder="Search">
                                <button class="btn-search"><i class="fa fa-search" aria-hidden="true"></i></button>
                            </form>
                        </div>
                        <div class="widget widget-recent-posts">
                            <h3 class="widget-title"><span>recent posts</span></h3>
                            <ul>
                                <li>
                                    <div class="thumb-new">
                                         <img src="../websiteassets/images/blog/07.png" alt="images">
                                    </div>
                                    <div class="thumb-new-content ">
                                        <h4 class="thumb-title">
                                            Interdum et malesuada fames ac ante ipsum
                                        </h4>
                                        <p class="thumb-time">September 17, 2019</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="thumb-new">
                                         <img src="../websiteassets/images/blog/08.png" alt="images">
                                    </div>
                                    <div class="thumb-new-content ">
                                        <h4 class="thumb-title">
                                            Duis aliquet lectus nec faucibus laoreet feugiat
                                        </h4>
                                        <p class="thumb-time">September 17, 2019</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="thumb-new">
                                         <img src="../websiteassets/images/blog/09.png" alt="images">
                                    </div>
                                    <div class="thumb-new-content ">
                                        <h4 class="thumb-title">
                                            Sed condi mentum nim id luctus tempu que nibh
                                        </h4>
                                        <p class="thumb-time">September 17, 2019</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="widget widget-list-common">
                            <h3 class="widget-title"><span>categories</span></h3>
                            <ul>
                                <li><a href="#" class="active">treding news</a></li>
                                <li><a href="#">research & analycis</a></li>
                                <li><a href="#">case story</a></li>
                                <li><a href="#">bar news</a></li>
                                <li><a href="#">lawyer lifestyle</a></li>
                                <li><a href="#">law resources</a></li>
                                <li><a href="#">events & occasions</a></li>
                            </ul>
                        </div>
                        <div class="widget widget-tags">
                            <h3 class="widget-title"><span>tags</span></h3>
                            <div class="tags-list">
                                <a href="#" class="active">mirgbai</a>
                                <a href="#">bangla</a>
                                <a href="#">algorihm</a>
                                <a href="#">facebook</a>
                                <a href="#">social network</a>
                                <a href="#">los</a>
                                <a href="#">bootstraping</a>
                                <a href="#">android</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- blog-content -->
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
@endsection