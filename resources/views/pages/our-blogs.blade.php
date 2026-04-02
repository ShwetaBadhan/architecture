@extends('layout.master')
@section('content')

@include('components.about.breadcrumb')

 <!-- Blog -->
    <section class="blog section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                        <div class="item mt-10 mb-30">
                            <div class="img"> <img src="{{ url ('assets/img/07.jpg')}}" class="img-fluid" alt=""></div>
                            <div class="cont">
                                <h4><a href="{{ route ('blog-details')}}">Modern Bathroom Details</a></h4>
                                <p>Soft lighting and clean materials define a calm, contemporary bathroom atmosphere.</p>
                                <div class="author">
                                    <div>
                                        <h5><i class="fa-light fa-calendar"></i>29 Apr 2026</h5>
                                        <h5><i class="fa-light fa-user"></i>by <a href="#" class="text-decoration-line-bottom">Martin Dan</a></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="more">
                                <a href="{{ route ('blog-details')}}"> <span class="icon-wrap"><span class="icon"><i class="ti-arrow-top-right"></i></span> </span></a>
                            </div>
                        </div>
                </div>
                <div class="col-md-4">
                        <div class="item mt-10 mb-30">
                            <div class="img"> <img src="{{ url ('assets/img/02.jpg')}}" class="img-fluid" alt=""></div>
                            <div class="cont">
                                <h4><a href="{{ route ('blog-details')}}">Coastal Villa Project</a></h4>
                                <p>Bright interiors meet ocean views, blending luxury with natural seaside charm.</p>
                                <div class="author">
                                    <div>
                                        <h5><i class="fa-light fa-calendar"></i> 27 Apr 2026</h5>
                                        <h5><i class="fa-light fa-user"></i> by <a href="#" class="text-decoration-line-bottom">Micheal White</a></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="more">
                                <a href="{{ route ('blog-details')}}"> <span class="icon-wrap"><span class="icon"><i class="ti-arrow-top-right"></i></span> </span></a>
                            </div>
                        </div>
                </div>
               <div class="col-md-4">
                        <div class="item mt-10 mb-30">
                            <div class="img"> <img src="{{ url ('assets/img/08.jpg')}}" class="img-fluid" alt=""></div>
                            <div class="cont">
                                <h4><a href="{{ route ('blog-details')}}">Functional Kitchen Design</a></h4>
                                <p>Smart organization, elegant materials, and lighting enhance everyday cooking experiences.</p>
                                <div class="author">
                                    <div>
                                        <h5><i class="fa-light fa-calendar"></i>25 Apr 2026</h5>
                                        <h5><i class="fa-light fa-user"></i>by <a href="#" class="text-decoration-line-bottom">Emily Brown</a></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="more">
                                <a href="{{ route ('blog-details')}}"> <span class="icon-wrap"><span class="icon"><i class="ti-arrow-top-right"></i></span> </span></a>
                            </div>
                        </div>
                </div>
                <div class="col-md-4">
                        <div class="item mt-10 mb-30">
                            <div class="img"> <img src="{{ url ('assets/img/04.jpg')}}" class="img-fluid" alt=""></div>
                            <div class="cont">
                                <h4><a href="{{ route ('blog-details')}}">Luxury Living Inspirations</a></h4>
                                <p>Sophisticated textures and tones bring timeless harmony to modern living spaces.</p>
                                <div class="author">
                                    <div>
                                        <h5><i class="fa-light fa-calendar"></i>23 Apr 2026</h5>
                                        <h5><i class="fa-light fa-user"></i>by <a href="#" class="text-decoration-line-bottom">Frank White</a></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="more">
                                <a href="{{ route ('blog-details')}}"> <span class="icon-wrap"><span class="icon"><i class="ti-arrow-top-right"></i></span> </span></a>
                            </div>
                        </div>
                </div>
                <div class="col-md-4">
                        <div class="item mt-10 mb-30">
                            <div class="img"> <img src="{{ url ('assets/img/03.jpg')}}" class="img-fluid" alt=""></div>
                            <div class="cont">
                                <h4><a href="{{ route ('blog-details')}}">Hillside Villa Architecture</a></h4>
                                <p>Modern structure blends seamlessly with natural hillside landscape.</p>
                                <div class="author">
                                    <div>
                                        <h5><i class="fa-light fa-calendar"></i>21 Apr 2026</h5>
                                        <h5><i class="fa-light fa-user"></i>by <a href="#" class="text-decoration-line-bottom">Olivia Dan</a></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="more">
                                <a href="{{ route ('blog-details')}}"> <span class="icon-wrap"><span class="icon"><i class="ti-arrow-top-right"></i></span> </span></a>
                            </div>
                        </div>
                </div>
                <div class="col-md-4">
                        <div class="item mt-10 mb-30">
                            <div class="img"> <img src="{{ url ('assets/img/09.jpg')}}" class="img-fluid" alt=""></div>
                            <div class="cont">
                                <h4><a href="{{ route ('blog-details')}}">Living Room Aesthetics</a></h4>
                                <p>Balanced proportions and warm textures create inviting, elegant living environments.</p>
                                <div class="author">
                                    <div>
                                        <h5><i class="fa-light fa-calendar"></i>20 Apr 2026</h5>
                                        <h5><i class="fa-light fa-user"></i>by <a href="#" class="text-decoration-line-bottom">Arla Brown</a></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="more">
                                <a href="{{ route ('blog-details')}}"> <span class="icon-wrap"><span class="icon"><i class="ti-arrow-top-right"></i></span> </span></a>
                            </div>
                        </div>
                    </div>
            </div>
            <!-- pagination -->
            <div class="row">
                <div class="col-md-12 text-center mt-30">
                    <ul class="pagination-wrap">
                        <li><a href="{{ route ('our-blogs')}}"><i class="fa-light fa-angle-left"></i></a></li>
                        <li><a href="{{ route ('our-blogs')}}">1</a></li>
                        <li><a href="{{ route ('our-blogs')}}" class="active">2</a></li>
                        <li><a href="{{ route ('our-blogs')}}">3</a></li>
                        <li><a href="{{ route ('our-blogs')}}"><i class="fa-light fa-angle-right"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection