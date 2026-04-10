<header id="header-part">

    <div class="header-top d-none d-lg-block">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="header-contact text-lg-left text-center">
                        <ul>
                            <li><img src="{{ asset('template/images/all-icon/map.png') }}" alt="Icon"><span>Lagankhel, Buspark , Lalitpur</span></li>
                            <li><img src="{{ asset('template/images/all-icon/email.png') }}" alt="icon"><span><a href="mailto:info@msilverlight.com.np"></a>info@msilverlight.com.np</span></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="header-opening-time text-lg-right text-center">
                        <p>Opening Hours : Sunday to Friday - 7 Am to 5 Pm  </p>
                    </div>
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </div> <!-- header top -->

<div class="header-logo-support pt-10 pb-10">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="header-contact text-lg-left text-center">
                        <a href="{{ route('home') }}">
                            <ul>
                                <li><img src="{{ asset('template/images/logo.webp') }}" height="60" width="65" alt="Logo"></li>
                                <li><h3> Microsoft Silverlight Institute</h3></li>
                            </ul>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="support-button float-right d-none d-md-block">
                        <div class="support float-left">
                            <div class="icon">
                                <img src="{{ asset('template/images/all-icon/support.png') }}" alt="icon">
                            </div>
                            <div class="cont">
                                <p>Need Help? call us free</p>
                                <span>
                                    <a href="tel:015430967" style="color: inherit; text-decoration: none;">
                                <h6>01-5430967</h6>
                                </span>
                            </div>
                        </div>
                        <div class="button float-left">

                                <a href="/student" class="main-btn">Login</a>

                        </div>
                    </div>
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </div> <!-- header logo support -->
    </div>
</div>

    <div class="navigation">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 col-md-10 col-sm-9 col-8">
                    <nav class="navbar navbar-expand-lg">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>

                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                        <ul class="navbar-nav mr-auto">
                            <li class="nav-item">
                                <a class="{{ Request::is('/') ? 'active' : '' }}" href="{{route('home')}}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="{{ Request::is('aboutus*') ? 'active' : '' }}" href="{{route('aboutus')}}">About us</a>
                            </li>
                            <li class="nav-item">
                                <a class="{{ Request::is('maincourse*') ? 'active' : '' }}" href="{{route('maincourse')}}">Courses</a>
                                <ul class="sub-menu">
                                    <li><a href="{{route('maincourse')}}">Software</a></li>
                                    <li><a href="{{route('maincourse')}}">Hardware</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="{{ Request::is('teachers*') || Request::is('admission*') ? 'active' : '' }}" href="{{route('teachers.index')}}">Admission</a>
                                <ul class="sub-menu">
                                    <li><a href="{{ route('students.registration') }}">Registration Form</a></li>
                                    <li><a href="javascript:void(0)" onclick="comingSoon()">teacher log in</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                 <a class="{{ Request::is('students*') ? 'active' : '' }}" href="{{route('students.index')}}">Students</a>
                                <ul class="sub-menu">
                                    <li><a href="{{route('students.index')}}">Students</a></li>
                                    <li><a href="/student">STUDENT LOGIN</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="{{ Request::is('shop*') ? 'active' : '' }}" href="{{route('shop.index')}}">Shop</a>
                                <ul class="sub-menu">
                                    <li><a href="{{route('shop.index')}}">Books</a></li>
                                    <li><a href="javascript:void(0)" onclick="comingSoon()">Gadgets</a></li>
                                    <li><a href="javascript:void(0)" onclick="comingSoon()">Apps and Subscription</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="{{ Request::is('contactus*') ? 'active' : '' }}" href="{{route('contactus')}}">Contact</a>
                                <ul class="sub-menu">
                                    <li><a href="{{route('contactus')}}">Contact Us</a></li>
                                </ul>
                            </li>
                        </ul>
                                </div>
                        </nav> <!-- nav -->
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-3 col-4">
                        <div class="right-icon text-right">
                            <ul>
                                <li><a href="#" id="search"><i class="fa fa-search"></i></a></li>
                                <li>
                                    {{-- new student notification --}}
                                    <a href="{{ auth()->check() ? url('/admin/students') : url('/admission/registration') }}"
                                            style="position: relative; display: inline-block; padding: 5px;">
                                                <i class="fa fa-graduation-cap" style="font-size: 22px; color: #1e3a8a;"></i>

                                                @if($unreadCount > 0)
                                                    <span style="
                                                        position: absolute;
                                                        top: 0;
                                                        right: 0;
                                                        background-color: #fcc419;
                                                        color: #1e3a8a;
                                                        font-size: 10px;
                                                        font-weight: 900;
                                                        width: 18px;
                                                        height: 18px;
                                                        border-radius: 50%;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                        border: 2px solid white;
                                                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                                    ">
                                                        {{ $unreadCount }}
                                                    </span>
                                                @endif
                                            </a>
                                </li>
                            {{-- total number of students --}}
                                                                {{-- <li>

                                                                    <a href="{{ url('/admin/students') }}" style="position: relative; display: inline-block; padding: 5px;">
                                    <i class="fa fa-user" style="font-size: 22px; color: #1e3a8a;"></i>

                                    @if($totalStudents > 0)
                                        <span style="
                                            position: absolute;
                                            top: 0;
                                            right: 0;
                                            background-color: #1e3a8a; /* Blue background to distinguish from unread */
                                            color: white;
                                            font-size: 10px;
                                            font-weight: 900;
                                            width: 18px;
                                            height: 18px;
                                            border-radius: 50%;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            border: 2px solid white;
                                            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                        ">
                                            {{ $totalStudents }}
                                        </span>
                                    @endif
                                </a>
                                                                </li> --}}
                            </ul>

                    </div> <!-- right icon -->
                                        </div>
                                    </div> <!-- row -->
                                </div> <!-- container -->
                            </div>

</header>


