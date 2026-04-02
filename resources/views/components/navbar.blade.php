<!-- Preloader -->
    <div class="preloader-bg"></div>
    <div id="preloader">
        <div id="preloader-status">
            <div class="preloader-position loader"> <span></span> </div>
        </div>
    </div>
    <!-- Cursor -->
    <div class="cursor js-cursor"></div>
    <!-- Progress scroll totop -->
    <div class="progress-wrap cursor-pointer">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <!-- Logo -->
            <div class="logo-wrapper">
                <a class="logo" href="{{ route ('home')}}"><img src="{{url('assets/img/logo/logo-new.png')}}" class="logo-img" alt=""></a>
            </div>
            <!-- Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"><i class="ti-menu"></i></span> </button>
            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown"> <a class="nav-link active" href="{{ route('home') }}" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"><span class="rolling-text">Home</span></a>
                       
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about-us') }}"><span class="rolling-text">About Us</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('our-services') }}"><span class="rolling-text">Our Services</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('our-projects') }}"><span class="rolling-text">Our Projects</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('our-blogs') }}"><span class="rolling-text">Our Blogs</span></a></li>
                    
                    
                    
                   
                  
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact-us') }}"><span class="rolling-text">Contact Us</span></a></li>
                </ul>
            </div>
        </div>
    </nav>