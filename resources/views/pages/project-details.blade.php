@extends('layout.master')
@section('content')
@include('components.about.breadcrumb')
 <!-- Portfolio Details -->
    <section class="portfolio-single section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-md-12 mb-30">
                    <h4>Description</h4>
                    <p class="mb-30">A modern architectural approach inspired by Canada’s dynamic urban landscapes and natural beauty. This project combines innovation, and functionality to create timeless spaces.</p>
                    <ul class="page-list list-unstyled">
                        <li>
                            <div class="page-list-icon"> <span class="ti-check"></span> </div>
                            <div class="page-list-text">
                                <p>Eco-friendly materials that support sustainable construction</p>
                            </div>
                        </li>
                        <li>
                            <div class="page-list-icon"> <span class="ti-check"></span> </div>
                            <div class="page-list-text">
                                <p>Minimalist and elegant layouts enhancing spatial harmony</p>
                            </div>
                        </li>
                        <li>
                            <div class="page-list-icon"> <span class="ti-check"></span> </div>
                            <div class="page-list-text">
                                <p>Smart technology integration for modern living comfort</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4 offset-lg-1 col-md-12">
                    <div class="cont">
                        <div class="item">
                            <div class="icon"><i class="fa-light fa-calendar-alt"></i></div>
                            <div class="title">Project Date</div>
                            <div class="value">26.05.2026</div>
                        </div>
                        <div class="item">
                            <div class="icon"><i class="fa-light fa-ruler-combined"></i></div>
                            <div class="title">Project Size</div>
                            <div class="value">1,450 m²</div>
                        </div>
                        <div class="item">
                            <div class="icon"><i class="fa-light fa-building"></i></div>
                            <div class="title">Number of Floors</div>
                            <div class="value">10</div>
                        </div>
                        <div class="item">
                            <div class="icon"><i class="fa-light fa-map-marker-alt"></i></div>
                            <div class="title">Location</div>
                            <div class="value">NY, USA</div>
                        </div>
                        <div class="item">
                            <div class="icon status-completed"><i class="fa-light fa-circle-check"></i></div>
                            <div class="title">Status</div>
                            <div class="value status-completed">Completed</div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
    <!-- Gallery Scroll Image -->
    <section class="galleryscroll section-padding pt-0">
        <div class="container">
            <div class="section-linetitle">
                <div class="d-flex align-items-center"><div class="leter"><h4>G</h4></div><div class="line"></div></div>
                <div class="title"><h6 class="sub-title">Gallery.</h6></div>
            </div>
        </div>
        <div class="container-fluid p-0 box-right-7">
            <div class="row">
                <div class="col-md-12">
                    <div class="owl-carousel owl-theme">
                        <div class="item">
                            <a href="{{ url ('assets/img/galleryscroll/01.jpg')}}" title="" class="img-zoom">
                                <div class="img"> <img src="{{ url ('assets/img/galleryscroll/01.jpg')}}" class="img-fluid mx-auto d-block" alt=""> </div>
                            </a>
                        </div>
                        <div class="item">
                            <a href="{{ url ('assets/img/galleryscroll/02.jpg')}}" title="" class="img-zoom">
                                <div class="img"> <img src="{{ url ('assets/img/galleryscroll/02.jpg')}}" class="img-fluid mx-auto d-block" alt=""> </div>
                            </a>
                        </div>
                        <div class="item">
                            <a href="{{ url ('assets/img/galleryscroll/03.jpg')}}" title="" class="img-zoom">
                                <div class="img"> <img src="{{ url ('assets/img/galleryscroll/03.jpg')}}" class="img-fluid mx-auto d-block" alt=""> </div>
                            </a>
                        </div>
                        <div class="item">
                            <a href="{{ url ('assets/img/galleryscroll/04.jpg')}}" title="" class="img-zoom">
                                <div class="img"> <img src="{{ url ('assets/img/galleryscroll/04.jpg')}}" class="img-fluid mx-auto d-block" alt=""> </div>
                            </a>
                        </div>
                        <div class="item">
                            <a href="{{ url ('assets/img/galleryscroll/05.jpg')}}" title="" class="img-zoom">
                                <div class="img"> <img src="{{ url ('assets/img/galleryscroll/05.jpg')}}" class="img-fluid mx-auto d-block" alt=""> </div>
                            </a>
                        </div>
                        <div class="item">
                            <a href="{{ url ('assets/img/galleryscroll/06.jpg')}}" title="" class="img-zoom">
                                <div class="img"> <img src="{{ url ('assets/img/galleryscroll/06.jpg')}}" class="img-fluid mx-auto d-block" alt=""> </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Next & Prev -->
    <section class="nex-prv">
        <div class="container">
            <div class="row">
                <div class="col-md-5 rest">
                    <div class="prv">
                        <div class="img bg-img" data-background="{{ url ('assets/img/03.jpg">
           ')}}                 <div class="text-left ontop">
                                <h5><a href="{{ route ('project-details')}}">Armada Center</a></h5>
                            </div>
                            <div class="overly"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 text-center rest">
                    <a href="{{ route('our-projects') }}" class="all-works d-flex align-items-center"> <span class="icon full-width ti-layout-grid3"></span> </a>
                </div>
                <div class="col-md-5 rest">
                    <div class="nxt">
                        <div class="img bg-img" data-background="{{ url ('assets/img/01.jpg">
           ')}}                 <div class="text-right ontop">
                                <h5><a href="{{ route ('project-details')}}">Minimal Kitchen</a></h5>
                            </div>
                            <div class="overly"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer -->
@endsection