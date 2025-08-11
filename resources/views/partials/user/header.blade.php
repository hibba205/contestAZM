
<header>
    <!-- Header Start -->
    <div class="header-area header-transparent">
        <div class="main-header header-sticky">
            <div class="container-fluid">
                <div class="menu-wrapper d-flex align-items-center justify-content-between">
                    <!-- Logo -->
                    <div class="logo">
                        <a href="index.html"><img src="{{ asset('user/assets/img/logo/logo.png') }}" alt=""></a>
                    </div>
                    <!-- Main-menu -->
                    <div class="main-menu f-right d-none d-lg-block">
                       <nav>
    <ul id="navigation">
        <li><a href="{{ url('/home') }}">Home</a></li>
        <li><a href="{{ url('/about') }}">About</a></li>
        <li><a href="{{ url('/services') }}">Services</a></li>
        <li><a href="{{ url('/projects') }}">Gallery</a></li>
        <li><a href="{{ url('/contact') }}">Contact</a></li>
        <li><a href="{{ url('/feedback') }}">Feedback</a></li>
        <li><a href="">PRODUCTS</a>
                <ul class="submenu">
                    <li><a href="/products">FURNITURE</a></li>
                    <li><a href="/products">KITCHEN</a></li>
                    <li><a href="/products">LIGHTING</a></li>
                    <li><a href="/products">BATHROOM</a></li>
                    <li><a href="/products">DECOR</a></li>
                    </ul>
                </ul>
            </nav>

                    </div>          
                    <!-- Header-btn -->
                    <div class="header-btns d-none d-lg-block f-right">
                        <a href="{{ url('signIn') }}" class="btn header-btn">Sign Up</a>
                    </div>
                    <!-- Mobile Menu -->
                    <div class="col-12">
                        <div class="mobile_menu d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->
</header>
