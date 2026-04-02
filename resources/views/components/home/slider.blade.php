 <!-- Header Video -->
    <header class="header">
        <div class="video-fullscreen-wrap">
            <!-- The opacity on the image is made with "data-overlay-dark="number". You can change it using the numbers 0-9. -->
            <div class="video-fullscreen-video" data-overlay-dark="6">
                <video autoplay loop muted playsinline preload="auto">
                    <source src="https://duruthemes.com/demo/html/ornava/video.mp4" type="video/mp4">
                </video>
            </div>
            <div class="v-middle">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 col-md-12">
                            <h6>Living by Design</h6>
                            <h2>Where Space Becomes Art</h2>
                            <a href="{{ route ('project-details')}}" class="durubtn"><span class="text-wrapper"><span class="text slide-up">Explore project</span><span class="text slide-down">Explore project</span></span></a>
                        </div>
                        <div class="col-md-3 offset-md-1 text-center">
                            <a href="{{ route ('project-details')}}" class="hover-this circle-button-overlay">
                                <div class="circle-button in-bord hover-anim">
                                    <div class="rotate-circle">
                                        <svg class="textcircle" viewBox="0 0 500 500">
                                            <defs>
                                                <path id="textcircle" d="M250,400 a150,150 0 0,1 0,-300a150,150 0 0,1 0,300Z"></path>
                                            </defs>
                                            <text><textPath xlink:href="#textcircle" startOffset="0"> Ornava Interior Design </textPath></text>
                                        </svg>
                                    </div>
                                    <div class="in-circle text-center"><img src="{{ url ('assets/img/icon.png')}}" alt=""></div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- button scroll -->
        <a href="#" data-scroll-nav="1" class="mouse smoothscroll"> <span class="mouse-icon"><span class="mouse-wheel"></span> </span></a>
    </header>
    <!-- About -->