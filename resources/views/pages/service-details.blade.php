@extends('layout.master')
@section('content')

@include('components.about.breadcrumb')


 <!-- Services Details -->
    <div class="service-details section-padding pb-0">
        <div class="container">
            <div class="row mb-60">
                <div class="col-lg-7 col-md-12">
                    <p class="mb-60"><span class="first-letter">A</span>We create interior spaces that reflect individuality and enhance everyday living. Our approach balances style and practicality to achieve beautiful and livable environments, highlighting thoughtful details and seamless integration of modern design principles.</p>
                </div>
                <div class="col-lg-4 offset-lg-1 col-md-12">
                    <blockquote class="vert-move">
                        <p>The details are not the details. They make the design.</p> <cite>Charles Eames</cite>
                    </blockquote>
                </div>
            </div>
        </div>
    </div>
    <!-- Gallery Scroll Image -->
    <div class="galleryscroll">
        <div class="container-fluid p-0 box-right-7">
            <div class="row">
                <div class="col-md-12">
                    <div class="owl-carousel owl-theme">
                        <div class="item">
                            <a href="{{ url ('assets/img/galleryscroll/1.jpg')}}" title="" class="img-zoom">
                                <div class="img"> <img src="{{ url ('assets/img/galleryscroll/1.jpg')}}" class="img-fluid mx-auto d-block" alt=""> </div>
                            </a>
                        </div>
                        <div class="item">
                            <a href="{{ url ('assets/img/galleryscroll/2.jpg')}}" title="" class="img-zoom">
                                <div class="img"> <img src="{{ url ('assets/img/galleryscroll/2.jpg')}}" class="img-fluid mx-auto d-block" alt=""> </div>
                            </a>
                        </div>
                        <div class="item">
                            <a href="{{ url ('assets/img/galleryscroll/3.jpg')}}" title="" class="img-zoom">
                                <div class="img"> <img src="{{ url ('assets/img/galleryscroll/3.jpg')}}" class="img-fluid mx-auto d-block" alt=""> </div>
                            </a>
                        </div>
                        <div class="item">
                            <a href="{{ url ('assets/img/galleryscroll/4.jpg')}}" title="" class="img-zoom">
                                <div class="img"> <img src="{{ url ('assets/img/galleryscroll/4.jpg')}}" class="img-fluid mx-auto d-block" alt=""> </div>
                            </a>
                        </div>
                        <div class="item">
                            <a href="{{ url ('assets/img/galleryscroll/5.jpg')}}" title="" class="img-zoom">
                                <div class="img"> <img src="{{ url ('assets/img/galleryscroll/5.jpg')}}" class="img-fluid mx-auto d-block" alt=""> </div>
                            </a>
                        </div>
                        <div class="item">
                            <a href="{{ url ('assets/img/galleryscroll/6.jpg')}}" title="" class="img-zoom">
                                <div class="img"> <img src="{{ url ('assets/img/galleryscroll/6.jpg')}}" class="img-fluid mx-auto d-block" alt=""> </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Services Details -->
    <section class="service-details section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-12 mb-30">
                    <h4>Key Features:</h4>
                    <ul class="list-unstyled list">
                        <li>
                            <div class="list-icon"> <span class="ti-check"></span> </div>
                            <div class="list-text">
                                <p>Personalized concepts tailored to client lifestyles</p>
                            </div>
                        </li>
                        <li>
                            <div class="list-icon"> <span class="ti-check"></span> </div>
                            <div class="list-text">
                                <p>Elegant material and color coordination</p>
                            </div>
                        </li>
                        <li>
                            <div class="list-icon"> <span class="ti-check"></span> </div>
                            <div class="list-text">
                                <p>Seamless fusion of aesthetics and functionality</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6 offset-lg-1 col-md-12">
                    <h4>Frequently Asked Questions</h4>
                    <ul class="accordion-box clearfix">
                        <li class="accordion block">
                            <div class="acc-btn"><span class="count">1.</span> What does your design package include?</div>
                            <div class="acc-content">
                                <div class="content">
                                    <div class="text">Our packages cover concept development, space planning, material selection, and 3D visualization tailored to your needs.</div>
                                </div>
                            </div>
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn"><span class="count">2.</span> How long does a typical project take?</div>
                            <div class="acc-content">
                                <div class="content">
                                    <div class="text">Project duration depends on scope, but most designs are completed within 2 to 6 weeks efficiently.</div>
                                </div>
                            </div>
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn"><span class="count">3.</span> Can I request changes during the design process?</div>
                            <div class="acc-content">
                                <div class="content">
                                    <div class="text">Yes, all packages include a set number of revisions to ensure the design meets your expectations.</div>
                                </div>
                            </div>
                        </li>
                    </ul>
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
                        <div class="img bg-img" data-background="{{ url ('assets/img/03.jpg')}}">
                            <div class="text-left ontop">
                                <h5><a href="{{ route ('service-details')}}">Architecture</a></h5>
                            </div>
                            <div class="overly"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 text-center rest">
                    <a href="{{ route('our-services') }}" class="all-works d-flex align-items-center"> <span class="icon full-width ti-layout-grid3"></span> </a>
                </div>
                <div class="col-md-5 rest">
                    <div class="nxt">
                        <div class="img bg-img" data-background="{{ url ('assets/img/01.jpg')}}">
                            <div class="text-right ontop">
                                <h5><a href="{{ route ('service-details')}}">Kitchen Design</a></h5>
                            </div>
                            <div class="overly"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection