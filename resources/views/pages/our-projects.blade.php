@extends('layout.master')
@section('content')

@include('components.about.breadcrumb')

 <!-- Portfolio 3 -->
    <section class="portfolio3 section-padding bg-darkbrown">
        <div class="container">
                <div class="row portfolio3-wrap">
                   <div class="col-lg-4 col-md-6 items">
                       <div class="item-img"><img src="{{ url ('assets/img/v1.jpg')}}" alt=""></div>
                        <div class="info">
                            <h5><a href="{{ route ('project-details')}}">Casa Minimal Kitchen</a></h5>
                            <span>Interior Design</span>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 items">
                        <div class="item-img"><img src="{{ url ('assets/img/v2.jpg')}}" alt=""></div>
                        <div class="info">
                            <h5><a href="{{ route ('project-details')}}">Armada Center</a></h5>
                            <span>Urban Design</span>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 items">
                       <div class="item-img"><img src="{{ url ('assets/img/v3.jpg')}}" alt=""></div>
                        <div class="info">
                            <h5><a href="{{ route ('project-details')}}">Vista Modern Villa</a></h5>
                            <span>Architecture</span>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 items">
                        <div class="item-img"><img src="{{ url ('assets/img/v4.jpg')}}" alt=""></div>
                        <div class="info">
                            <h5><a href="{{ route ('project-details')}}">Loft Living Room</a></h5>
                            <span>Interior Design</span>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 items">
                        <div class="item-img"><img src="{{ url ('assets/img/v5.jpg')}}" alt=""></div>
                        <div class="info">
                            <h5><a href="{{ route ('project-details')}}">The Horizon Residence</a></h5>
                            <span>Architecture</span>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 items">
                        <div class="item-img"><img src="{{ url ('assets/img/v6.jpg')}}" alt=""></div>
                        <div class="info">
                            <h5><a href="{{ route ('project-details')}}">Luxury Bathroom</a></h5>
                            <span>Interior Design</span>
                        </div>
                    </div>
                    
                </div>
        </div>
    </section>
    <!-- Portfolio 3 -->
@endsection