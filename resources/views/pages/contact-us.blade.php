@extends('layout.master')
@section('content')

@include('components.about.breadcrumb')


<!-- Contact Box -->
    <div class="contact-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 animate-box" data-animate-effect="fadeInUp">
                    <div class="item"> <span class="icon fa-thin fa-envelope"></span>
                        <h5>E-mail address</h5>
                        <p>design@ornava.com</p> <i class="numb fa-solid fa-envelope"></i>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-box" data-animate-effect="fadeInUp">
                    <div class="item"> <span class="icon fa-thin fa-location-dot"></span>
                        <h5>Our address</h5>
                        <p>0665 Broadway St. New York, USA</p> <i class="numb fa-solid fa-location-dot"></i>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-box" data-animate-effect="fadeInUp">
                    <div class="item active"> <span class="icon fa-thin fa-phone"></span>
                        <h5>Call us</h5>
                        <p>+(1) 123 456 7890</p> <i class="numb fa-solid fa-phone"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact -->
    <div class="info-box section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section-title mb-30 text-center">Get in touch!</div>
                    <div class="contact-form">
                        <form method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group"> <span class="form-icon"><i class="fa-light fa-face-smile"></i></span>
                                        <input type="text" name="name" id="name" placeholder="Your name" required="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group"> <span class="form-icon"><i class="fa-light fa-envelope"></i></span>
                                        <input type="email" name="email" id="email" placeholder="Your email" required="">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group"> <span class="form-icon"><i class="fa-light fa-book"></i></span>
                                        <input type="text" name="subject" id="subject" placeholder="Subject" required="">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-textarea"> <span class="form-icon"><i class="fa-light fa-comment"></i></span>
                                        <textarea name="message" id="message" cols="30" rows="3" placeholder="Message" required=""></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button class="durubtn4"><span class="text-wrapper"><span class="text slide-up">Send message</span><span class="text slide-down">Send message</span></span></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection