@extends('layout.master')
@section('content')

@include('components.about.breadcrumb')
 <!-- Services -->
    <section class="services section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="item mb-25">
                        <a href="{{ route ('service-details')}}"><span class="arrow fa-thin fa-arrow-up-right"></span></a>
                        <div class="icon"><i class="flaticon-houses"></i></div>
                        <h5>Architecture</h5>
                        <p>Architectural designs that balance aesthetics, function and innovative thinking.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="item mb-25"> 
                        <a href="{{ route ('service-details')}}"><span class="arrow fa-thin fa-arrow-up-right"></span></a>
                        <div class="icon"><i class="flaticon-living-room"></i></div>
                        <h5>Interior design</h5>
                        <p>We create elegant, functional interiors that reflect your lifestyle and personal taste.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="item mb-25"> 
                        <a href="{{ route ('service-details')}}"><span class="arrow fa-thin fa-arrow-up-right"></span></a>
                        <div class="icon"><i class="flaticon-interior-design"></i></div>
                        <h5>3D modelling</h5>
                        <p>High-quality 3D modelling solutions for architecture, interiors and products.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="item mb-25">
                        <a href="{{ route ('service-details')}}"><span class="arrow fa-thin fa-arrow-up-right"></span></a>
                        <div class="icon"><i class="flaticon-blueprint"></i></div>
                        <h5>Decor plan</h5>
                        <p>Creative decor plans that balance style, comfort and functional harmony.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="item mb-25">
                        <a href="{{ route ('service-details')}}"><span class="arrow fa-thin fa-arrow-up-right"></span></a>
                        <div class="icon"><i class="flaticon-kitchen"></i></div>
                        <h5>Kitchen design</h5>
                        <p>Transforming everyday cooking with elegant modern and functional kitchen design.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="item mb-25">
                        <a href="{{ route ('service-details')}}"><span class="arrow fa-thin fa-arrow-up-right"></span></a>
                        <div class="icon"><i class="flaticon-bathtub"></i></div>
                        <h5>Bathroom design</h5>
                        <p>Elevating daily routines with timeless, modern and elegant bathroom design.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center mt-30">
                    <div class="section-info">
                        <div class="tag"><i class="icon flaticon-interior-design"></i></div>
                        <div class="desc"><span class="text-decoration-line-bottom">Ornava</span> transforms spaces into living experiences.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection