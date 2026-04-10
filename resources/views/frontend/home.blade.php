<x-frontend-layout>


<!--====== SLIDER PART START ======-->

<section id="slider-part" class="slider-active">
    @foreach ($carousels as $carousel)
       <div class="single-slider bg_cover pt-150" style="background-image: url({{ Storage::url($carousel->image) }})" data-overlay="4">
        <div class="container">
            <div class="row">
                <div class="col-xl-7 col-lg-9">
                    <div class="slider-cont">
                        <h1 data-animation="bounceInLeft" data-delay="1s">{{$carousel->title}}</h1>
                        <p data-animation="fadeInUp" data-delay="1.3s">{{$carousel->description}}</p>
                        <ul>
                            <li><a data-animation="fadeInUp" data-delay="1.6s" class="main-btn" href="{{route('aboutus')}}#why-choose">Read More</a></li>
                            <li><a data-animation="fadeInUp" data-delay="1.9s" class="main-btn main-btn-2" href="{{ route('enquiry.store') }}" target="_blank">Get Started</a></li>
                        </ul>
                    </div>
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </div> <!-- single slider -->

    @endforeach

</section>

<!--====== SLIDER PART ENDS ======-->

<!--====== CATEGORY PART START ======-->

<section id="category-part">
    <div class="container">
        <div class="category pt-40 pb-80">
            <div class="row">
                <div class="col-lg-4">
                    <div class="category-text pt-40">
                        <h2>Best platform to learn everything</h2>
                    </div>
                </div>
                <div class="col-lg-6 offset-lg-1 col-md-8 offset-md-2 col-sm-8 offset-sm-2 col-8 offset-2">
                    <div class="row category-slied mt-40">
                        <div class="col-lg-4">
                            <a href="#">
                                <span class="singel-category text-center color-1">
                                    <span class="icon">
                                        <img src="{{ asset('template/images/all-icon/map.png') }}" alt="Icon">
                                    </span>
                                    <span class="cont">
                                        <span>Languages</span>
                                    </span>
                                </span> <!-- singel category -->
                            </a>
                        </div>
                        <div class="col-lg-4">
                            <a href="#">
                                <span class="singel-category text-center color-2">
                                    <span class="icon">
                                        <img src="{{ asset('template/images/all-icon/ctg-2.png') }}" alt="Icon">
                                    </span>
                                    <span class="cont">
                                        <span>Computer</span>
                                    </span>
                                </span> <!-- singel category -->
                            </a>
                        </div>
                        <div class="col-lg-4">
                            <a href="#">
                                <span class="singel-category text-center color-3">
                                    <span class="icon">
                                        <img src="{{ asset('template/images/all-icon/ctg-3.png') }}" alt="Icon">
                                    </span>
                                    <span class="cont">
                                        <span>Tution</span>
                                    </span>
                                </span> <!-- singel category -->
                            </a>
                        </div>
                        <div class="col-lg-4">
                            <a href="#">
                                <span class="singel-category text-center color-1">
                                    <span class="icon">
                                        <img src="{{ asset('template/images/all-icon/map.png') }}" alt="Icon">
                                    </span>
                                    <span class="cont">
                                        <span>Language</span>
                                    </span>
                                </span> <!-- singel category -->
                            </a>
                        </div>
                        <div class="col-lg-4">
                            <a href="#">
                                <span class="singel-category text-center color-2">
                                    <span class="icon">
                                        <img src="{{ asset('template/images/all-icon/ctg-2.png') }}" alt="Icon">
                                    </span>
                                    <span class="cont">
                                        <span>Business</span>
                                    </span>
                                </span> <!-- singel category -->
                            </a>
                        </div>
                        {{-- <div class="col-lg-4">
                            <a href="#">
                                <span class="singel-category text-center color-3">
                                    <span class="icon">
                                        <img src="{{ asset('template/images/all-icon/ctg-3.png') }}" alt="Icon">
                                    </span>
                                    <span class="cont">
                                        <span>Literature</span>
                                    </span>
                                </span> <!-- singel category -->
                            </a>
                        </div> --}}
                    </div> <!-- category slied -->
                </div>
            </div> <!-- row -->
        </div> <!-- category -->
    </div> <!-- container -->
</section>

<!--====== CATEGORY PART ENDS ======-->

<!--====== ABOUT PART START ======-->

<section id="about-part" class="pt-65">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="about-event mt-50" style="background: rgba(4, 247, 41, 0.7); backdrop-filter: blur(10px); padding: 20px; border-radius: 8px;">
                    <h2>About Us</h2>
                    <h4>"Empowering Careers Since 2068 BS"</h4>
                </div> <!-- section title -->
                <div class="about-cont text-justify">
                    <p>With over 15 years of excellence in technical education, we are dedicated to shaping the next generation of professionals. From mastering the Microsoft Office Suite and Graphic Design to advanced Web Development and Video Production, we provide the skills that matter. Whether you are looking to excel in Hardware Networking, bridge communication gaps with our English Language Classes, or seek specialized Academic Tuition, we are here to guide your journey from the basics to the professional stage.</p>
                    <a href="{{route('aboutus')}}#why-choose" class="main-btn mt-55">Learn More</a>
                </div>
            </div> <!-- about cont -->
            <div class="col-lg-6 offset-lg-1">
               <div class="about-event mt-50" style="background: rgba(18, 227, 199, 0.5); backdrop-filter: blur(5px); padding: 20px; border-radius: 8px;">
                    <div class="event-title">
                        <h3>Upcoming events</h3>
                    </div> <!-- event title -->
                    <ul>
                        <li>
                            <div class="singel-event">
                                <span><i class="fa fa-calendar"></i> 20 September 2026</span>
                                <a href="events-singel.html"><h4>Theory Class of Digital Marketing</h4></a>
                                <span><i class="fa fa-clock-o"></i> 10:00 Am - 3:00 Pm</span>
                                <span><i class="fa fa-map-marker"></i>Office</span>
                            </div>
                        </li>
                        <li>
                            <div class="singel-event">
                                <span><i class="fa fa-calendar"></i> 2 May 2026</span>
                                <a href="events-singel.html"><h4>Tech Visit Kathmandu</h4></a>
                                <span><i class="fa fa-clock-o"></i> 10:00 Am - 3:00 Pm</span>
                                <span><i class="fa fa-map-marker"></i> Fun Park Ktm</span>
                            </div>
                        </li>
                        <li>
                            <div class="singel-event">
                                <span><i class="fa fa-calendar"></i> 10 June 2026</span>
                                <a href="events-singel.html"><h4>Content creation workshop</h4></a>
                                <span><i class="fa fa-clock-o"></i> 10:00 Am - 3:00 Pm</span>
                                <span><i class="fa fa-map-marker"></i> Office</span>
                            </div>
                        </li>
                    </ul>
                </div> <!-- about event -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
    <div class="about-bg">
        <img src="{{ asset('template/demoo.webp') }}" alt="About">
    </div>
</section>

<!--====== ABOUT PART ENDS ======-->

<!--====== APPLY PART START ======-->

<section id="apply-aprt" class="pb-120">
    <div class="container">
        <div class="apply">
            <div class="row no-gutters">
                <div class="col-lg-6">
                    <div class="apply-cont apply-color-1">
                        <h3>IT Journey After SEE?</h3>
                        <p>After the SEE 2026 exams, students in Nepal have a 2–3 month break that is considered the "golden period" to gain a competitive edge. Starting IT training during this time allows you to build a professional portfolio before even starting college.</p>
                        <a href="https://forms.gle/93NVyKoTeFtkMZTs9" target="_blank" class="main-btn">Apply Now</a>
                    </div> <!-- apply cont -->
                </div>
                <div class="col-lg-6">
                    <div class="apply-cont apply-color-2">
                        <h3>Apply for scholarship</h3>
                        <p>Staying home break free .Build a Future in Tech.
Turn your post-SEE 2026 break into a career launchpad. Master high-demand skills in Python, Web Development, or UI/UX Design and start building your professional portfolio today.</p>
                        <a href="https://forms.gle/93NVyKoTeFtkMZTs9" target="_blank" class="main-btn">Apply Now</a>
                    </div> <!-- apply cont -->
                </div>
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
</section>

<!--====== APPLY PART ENDS ======-->

<!--====== COURSE PART START ======-->

<section id="course-part" class="pt-115 pb-120 gray-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-title pb-45">
                    <h5>Our course</h5>
                    <h2>Featured courses </h2>
                </div> <!-- section title -->
            </div>
        </div> <!-- row -->
        <div class="row course-slied mt-30">
           @foreach ($courses as $course)
             <div class="col-lg-4">
                <div class="singel-course">
                    <div class="thum">
                        <div class="image">
                            <img src="{{ Storage::url($course->image) }}" alt="Course">
                        </div>
                        <div class="price">
                            <span>Offer</span>
                        </div>
                    </div>
                    <div class="cont">
                        <ul>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                        </ul>
                        <span>({{ $course->reviews->count() }} Reviews)</span>
                        <a href="{{route('course',$course->id)}}">
                            <h4>{{$course->title }}</h4></a>
                        <div class="course-teacher">
                            <div class="thum">
                                <a href="#"><img src="{{ Storage::url($course->teacher->photo)}}" alt="teacher"></a>
                            </div>
                            <div class="name">
                                <a href="#"><h6>{{$course->teacher->name}}</h6></a>
                            </div>
                            <div class="admin">
                                <ul>
                                     <li><a href="#"><i class="fa fa-user"></i><span>{{ $course->students ? $course->students->count() : 0 }}</span></a></li>

                                            {{-- for heart icon --}}
                                                <li>
                                                    <form action="{{ route('course.like', $course->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        <button type="submit" style="background:none; border:none; padding:0; cursor:pointer;">
                                                            <i class="fa fa-heart text-danger"></i>
                                                            <span class="ms-1">{{ $course->likes ?? 0 }}</span>
                                                        </button>
                                                    </form>
                                                </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div> <!-- singel course -->
            </div>
           @endforeach

        </div> <!-- course slied -->
    </div> <!-- container -->
</section>

<!--====== COURSE PART ENDS ======-->

<!--====== VIDEO FEATURE PART START ======-->

<section id="video-feature" class="bg_cover pt-60 pb-60" style="background-image: url(/template/thumb.png)">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-last order-lg-first">
                <div class="video text-lg-left text-center pt-50">
                    <a class="Video-popup" href="/template/Manisha Ad-2.mp4"><i class="fa fa-play"></i></a>
                </div> <!-- row -->
            </div>
            <div class="col-lg-5 offset-lg-1 order-first order-lg-last">
                <div class="feature pt-50">
                    <div class="feature-title">
                        <h3>Our Facilities</h3>
                    </div>
                    <ul>
                        <li>
                            <div class="singel-feature text- text-justify">
                                <div class="icon">
                                    <img src="/template/images/all-icon/f-1.png" alt="icon">
                                </div>
                                <div class="cont">
                                    <h4>Global Certification</h4>
                                    <p> Obtaining a Global Certification is the fastest way to prove your skills to internationally, Unlike local diplomas, these credentials are recognized in every country, giving you a massive advantage for future university applications or remote freelancing.</p>
                                </div>
                            </div> <!-- singel feature -->
                        </li>
                        <li>
                            <div class="singel-feature text- text-justify">
                                <div class="icon">
                                    <img src="/template/images/all-icon/f-2.png" alt="icon">
                                </div>
                                <div class="cont">
                                    <h4>Learn Once. Get Supported Forever</h4>
                                    <p>We don't just finish the syllabus and leave. Enjoy ongoing classroom support even after your course ends. Come back anytime to sharpen your skills or get help with new tech challenges.</p>
                                </div>
                            </div> <!-- singel feature -->
                        </li>
                        <li>
                            <div class="singel-feature text- text-justify">
                                <div class="icon">
                                    <img src="/template/images/all-icon/f-3.png" alt="icon">
                                </div>
                                <div class="cont">
                                    <h4>Books & Gadgets</h4>
                                    <p>Our expert-led training, comprehensive books, and PDFs. We support your journey with post-completion classes to keep your skills sharp for the global market..</p>
                                </div>
                            </div> <!-- singel feature -->
                        </li>
                    </ul>
                </div> <!-- feature -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
    <div class="feature-bg"></div> <!-- feature bg -->
</section>

<!--====== VIDEO FEATURE PART ENDS ======-->

<!--====== TEACHERS PART START ======-->

<section id="teachers-part" class="pt-70 pb-120">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="section-title mt-50">
                    <h5>Featured Teachers</h5>
                    <h2>Meet Our teachers</h2>
                </div> <!-- section title -->
                <div class="teachers-cont text-justify">
                    <p>Skip the boring lectures. Meet our team of passionate IT experts dedicated to your growth. From providing physical books and PDFs to offering extra classes after your course is over, our teachers are with you every step of the way.

                        <br><br><br>But our commitment doesn’t end when the curriculum does. We understand that true mastery takes time, which is why we offer a "Refresher Policy"—if you ever feel stuck or need to brush up on a concept months later, our doors remain open for you. Whether you're preparing for a Global Certification exam or building your first professional portfolio, you'll have a lifelong support system to ensure you're never just another face in the crowd.</p>
                    <a href="#" class="main-btn mt-55">Career with us</a>
                </div> <!-- teachers cont -->
            </div>
            <div class="col-lg-6 offset-lg-1">
                <div class="teachers mt-20">
                    <div class="row">
                      @foreach ($teachers as $teacher)
                              <div class="col-sm-6">
                            <div class="singel-teachers mt-30 text-center">
                                <div class="image">
                                    <img src="{{ asset('storage/' . $teacher->photo) }}" alt="Teachers">
                                </div>
                                <div class="cont">
                                    <a href="teachers-singel.html"><h6>{{ $teacher->name }}</h6></a>
                                    <span>{{ $teacher->specialist }}</span>
                                </div>
                            </div> <!-- singel teachers -->
                        </div>
                      @endforeach
                        {{-- <div class="col-sm-6">
                            <div class="singel-teachers mt-30 text-center">
                                <div class="image">
                                    <img src="/template/images/teachers/t-2.jpg" alt="Teachers">
                                </div>
                                <div class="cont">
                                    <a href="teachers-singel.html"><h6>David card</h6></a>
                                    <span>Pro chencelor</span>
                                </div>
                            </div> <!-- singel teachers -->
                        </div>
                        <div class="col-sm-6">
                            <div class="singel-teachers mt-30 text-center">
                                <div class="image">
                                    <img src="/template/images/teachers/t-3.jpg" alt="Teachers">
                                </div>
                                <div class="cont">
                                    <a href="teachers-singel.html"><h6>Rebeka alig</h6></a>
                                    <span>Pro chencelor</span>
                                </div>
                            </div> <!-- singel teachers -->
                        </div>
                        <div class="col-sm-6">
                            <div class="singel-teachers mt-30 text-center">
                                <div class="image">
                                    <img src="/template/images/teachers/t-4.jpg" alt="Teachers">
                                </div>
                                <div class="cont">
                                    <a href="teachers-singel.html"><h6>Hanna bein</h6></a>
                                    <span>Aerobics head</span>
                                </div>
                            </div> <!-- singel teachers -->
                        </div> --}}
                    </div> <!-- row -->
                </div> <!-- teachers -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
    @forelse($teachers as $teacher)
    @empty
    <p class="text-muted">New instructors joining soon!</p>
@endforelse
</section>

<!--====== TEACHERS PART ENDS ======-->

<!--====== PUBLICATION PART START ======-->

<section id="publication-part" class="pt-115 pb-120 gray-bg">
    <div class="container">
        <div class="row align-items-end">
            <div class="col-lg-6 col-md-8 col-sm-7">
                <div class="section-title pb-60">
                    <h5>Publications</h5>
                    <h2>From Store </h2>
                </div> <!-- section title -->
            </div>
            <div class="col-lg-6 col-md-4 col-sm-5">
                <div class="products-btn text-right pb-60">
                    <a href="javascript:void(0)" onclick="comingSoon()" class="main-btn">All Products</a>
                </div> <!-- products btn -->
            </div>
        </div> <!-- row -->
        <div class="row justify-content-center">
            <div class="col-lg-3 col-md-6 col-sm-8">
                <div class="singel-publication mt-30">
                    <div class="image">
                        <img src="/template/images/publication/p-1.jpg" alt="Publication">
                        <div class="add-cart">
                            <ul>
                                <li><a href="#"><i class="fa fa-shopping-cart"></i></a></li>
                                <li><a href="#"><i class="fa fa-heart-o"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="cont">
                        <div class="name">
                            <a href="shop-singel.html"><h6>Set for life </h6></a>
                            <span>By Scott Trench</span>
                        </div>
                        <div class="button text-right">
                            <a href="javascript:void(0)" onclick="comingSoon()" class="main-btn">Buy Now</a>
                        </div>
                    </div>
                </div> <!-- singel publication -->
            </div>
            <div class="col-lg-3 col-md-6 col-sm-8">
                <div class="singel-publication mt-30">
                    <div class="image">
                        <img src="/template/images/publication/p-2.jpg" alt="Publication">
                        <div class="add-cart">
                            <ul>
                                <li><a href="#"><i class="fa fa-shopping-cart"></i></a></li>
                                <li><a href="#"><i class="fa fa-heart-o"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="cont">
                        <div class="name">
                            <a href="shop-singel.html"><h6>A Daughters </h6></a>
                            <span>By Scott Trench</span>
                        </div>
                        <div class="button text-right">
                            <a href="javascript:void(0)" onclick="comingSoon()" class="main-btn">Buy Now</a>
                        </div>
                    </div>
                </div> <!-- singel publication -->
            </div>
            <div class="col-lg-3 col-md-6 col-sm-8">
                <div class="singel-publication mt-30">
                    <div class="image">
                        <img src="/template/images/publication/p-3.jpg" alt="Publication">
                        <div class="add-cart">
                            <ul>
                                <li><a href="#"><i class="fa fa-shopping-cart"></i></a></li>
                                <li><a href="#"><i class="fa fa-heart-o"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="cont">
                        <div class="name">
                            <a href="shop-singel.html"><h6>A Magnet </h6></a>
                            <span>By Scott Trench</span>
                        </div>
                        <div class="button text-right">
                            <a href="javascript:void(0)" onclick="comingSoon()" class="main-btn">Buy Now</a>
                        </div>
                    </div>
                </div> <!-- singel publication -->
            </div>
            <div class="col-lg-3 col-md-6 col-sm-8">
                <div class="singel-publication mt-30">
                    <div class="image">
                        <img src="/template/images/publication/p-4.jpg" alt="Publication">
                        <div class="add-cart">
                            <ul>
                                <li><a href="#"><i class="fa fa-shopping-cart"></i></a></li>
                                <li><a href="#"><i class="fa fa-heart-o"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="cont">
                        <div class="name">
                            <a href="shop-singel.html"><h6>Pices of light</h6></a>
                            <span>By Scott Trench</span>
                        </div>
                        <div class="button text-right">
                            <a href="javascript:void(0)" onclick="comingSoon()" class="main-btn">Buy Now</a>
                        </div>
                    </div>
                </div> <!-- singel publication -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
</section>

<!--====== PUBLICATION PART ENDS ======-->

<!--====== TEASTIMONIAL PART START ======-->

<section id="testimonial" class="bg_cover pt-115 pb-115" data-overlay="8" style="background-image: url(/template/1530.jpg)">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-title pb-40">
                    <h5>Testimonial</h5>
                    <h2>What they say</h2>
                </div> <!-- section title -->
            </div>
        </div> <!-- row -->
        <div class="row testimonial-slied mt-40">
            <div class="col-lg-6">
                <div class="singel-testimonial">
                    <div class="testimonial-thum">
                        <img src="/template/images/testimonial/Sunil Nagarkoti.png" alt="Testimonial">
                        <div class="quote">
                            <i class="fa fa-quote-right"></i>
                        </div>
                    </div>
                    <div class="testimonial-cont text-justify">
                        <p>"सजिलो सिकाइ, अनुभवी शिक्षक र व्यवहारिक ज्ञान — यो कम्प्युटर तालिम केन्द्र हरेक विद्यार्थीका लागि उपयुक्त गन्तव्य हो। आधारभूतदेखि उन्नत स्तरसम्मको तालिम सहज रूपमा प्राप्त हुन्छ।" 👍🤝 …</p>
                        <h6>Sunil Nagarkoti</h6>
                        <span>+2</span>
                    </div>
                </div> <!-- singel testimonial -->
            </div>
            <div class="col-lg-6">
                <div class="singel-testimonial">
                    <div class="testimonial-thum">
                        <img src="/template/images/testimonial/Rabin.png" alt="Testimonial">
                        <div class="quote">
                            <i class="fa fa-quote-right"></i>
                        </div>
                    </div>
                    <div class="testimonial-cont text-justify">
                        <p>"Wow, it was very good, the environment and training here, I think it's very good to learn basic computer, digital marketing, graphic design, and other computer-related knowledge".</p>
                        <h6>Rabindra Karki</h6>
                        <span>BBS</span>
                    </div>
                </div> <!-- singel testimonial -->
            </div>
             <div class="col-lg-6">
                <div class="singel-testimonial">
                    <div class="testimonial-thum">
                        <img src="/template/images/testimonial/Tina Dangol.png" alt="Testimonial">
                        <div class="quote">
                            <i class="fa fa-quote-right"></i>
                        </div>
                    </div>
                    <div class="testimonial-cont text-justify">
                        <p><br>"I highly recommend this class to anyone looking to improve their computer skills".👌…</p>
                        <h6>Tina Dangol</h6>
                        <span>Masters</span>
                    </div>
                </div> <!-- singel testimonial -->
            </div>
            <div class="col-lg-6">
                <div class="singel-testimonial">
                    <div class="testimonial-thum">
                        <img src="/template/images/testimonial/Pushpa Magar.png" alt="Testimonial">
                        <div class="quote">
                            <i class="fa fa-quote-right"></i>
                        </div>
                    </div>
                    <div class="testimonial-cont text-justify">
                        <p><br>Such a Great Learning environment and friendly Teacher i"ve ever seen...😍 … thankyou teacher</p>
                        <h6>Pushpa Magar</h6>
                        <span>BBA</span>
                    </div>
                </div> <!-- singel testimonial -->
            </div>
                <div class="col-lg-6">
                <div class="singel-testimonial">
                    <div class="testimonial-thum">
                        <img src="/template/images/testimonial/Pratikshya Malla.png" alt="Testimonial">
                        <div class="quote">
                            <i class="fa fa-quote-right"></i>
                        </div>
                    </div>
                    <div class="testimonial-cont text-justify">
                        <p><br>"Always brings a positive attitude and a strong work ethic to class"</p>
                        <h6>Pratikshya Malla</h6>
                        <span>12</span>
                    </div>
                </div> <!-- singel testimonial -->
            </div>
        </div> <!-- testimonial slied -->
    </div> <!-- container -->
</section>

<!--====== TEASTIMONIAL PART ENDS ======-->

{{-- <!--====== NEWS PART START ======-->

<section id="news-part" class="pt-115 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-title pb-50">
                    <h5>Latest News</h5>
                    <h2>From the news</h2>
                </div> <!-- section title -->
            </div>
        </div> <!-- row -->
        <div class="row">
            <div class="col-lg-6">
                <div class="singel-news mt-30">
                    <div class="news-thum pb-25">
                        <img src="/template/images/news/n-1.jpg" alt="News">
                    </div>
                    <div class="news-cont">
                        <ul>
                            <li><a href="#"><i class="fa fa-calendar"></i>2 December 2018 </a></li>
                            <li><a href="#"> <span>By</span> Adam linn</a></li>
                        </ul>
                        <a href="blog-singel.html"><h3>Tips to grade high cgpa in university life</h3></a>
                        <p>Lorem ipsum gravida nibh vel velit auctor aliquetn sollicitudirem quibibendum auci elit cons equat ipsutis sem nibh id elit. Duis sed odio sit amet nibh vulputate cursus a sit amet mauris. Morbi accumsan ipsum velit. Nam nec tellus a odio tincidunt .</p>
                    </div>
                </div> <!-- singel news -->
            </div>
            <div class="col-lg-6">
                <div class="singel-news news-list">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="news-thum mt-30">
                                <img src="/template/images/news/ns-1.jpg" alt="News">
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="news-cont mt-30">
                                <ul>
                                    <li><a href="#"><i class="fa fa-calendar"></i>2 December 2018 </a></li>
                                    <li><a href="#"> <span>By</span> Adam linn</a></li>
                                </ul>
                                <a href="blog-singel.html"><h3>Intellectual communication</h3></a>
                                <p>Gravida nibh vel velit auctor aliquetn sollicitudirem quibibendum auci elit cons  vel.</p>
                            </div>
                        </div>
                    </div> <!-- row -->
                </div> <!-- singel news -->
                <div class="singel-news news-list">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="news-thum mt-30">
                                <img src="/template/images/news/ns-2.jpg" alt="News">
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="news-cont mt-30">
                                <ul>
                                    <li><a href="#"><i class="fa fa-calendar"></i>2 December 2018 </a></li>
                                    <li><a href="#"> <span>By</span> Adam linn</a></li>
                                </ul>
                                <a href="blog-singel.html"><h3>Study makes you perfect</h3></a>
                                <p>Gravida nibh vel velit auctor aliquetn sollicitudirem quibibendum auci elit cons  vel.</p>
                            </div>
                        </div>
                    </div> <!-- row -->
                </div> <!-- singel news -->
                <div class="singel-news news-list">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="news-thum mt-30">
                                <img src="/template/images/news/ns-3.jpg" alt="News">
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="news-cont mt-30">
                                <ul>
                                    <li><a href="#"><i class="fa fa-calendar"></i>2 December 2018 </a></li>
                                    <li><a href="#"> <span>By</span> Adam linn</a></li>
                                </ul>
                                <a href="blog-singel.html"><h3>Technology edcution is now....</h3></a>
                                <p>Gravida nibh vel velit auctor aliquetn sollicitudirem quibibendum auci elit cons  vel.</p>
                            </div>
                        </div>
                    </div> <!-- row -->
                </div> <!-- singel news -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
</section>

<!--====== NEWS PART ENDS ======--> --}}

<!--====== PATNAR LOGO PART START ======-->

<div id="patnar-logo" class="pt-40 pb-80 gray-bg">
    <div class="container">
        <div class="section-title px-10  font-weight-bold  bgcolor bg-red-500 text-center">
            Past Collaborations & Partners
        </div>
        <div class="row patnar-slied">
            <div class="col-lg-8">
                <div class="singel-patnar text-center mt-80">
                    <img src="/template/images/patnar-logo/reliance.jpg" alt="Logo">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="singel-patnar text-center mt-80">
                    <img src="/template/images/patnar-logo/nagarjuna1.jpg" alt="Logo">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="singel-patnar text-center mt-80">
                    <img src="/template/images/patnar-logo/pmst.jpg" alt="Logo">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="singel-patnar text-center mt-80">
                    <img src="/template/images/patnar-logo/dreamm.png" alt="Logo">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="singel-patnar text-center mt-40">
                    <img src="/template/images/patnar-logo/nepal.webp" alt="Logo">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="singel-patnar text-center mt-40">
                    <img src="/template/images/patnar-logo/mskya3.jpg" alt="Logo">
                </div>
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
</div>
{{-- <div id="admissionModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.6); backdrop-filter: blur(8px); align-items: center; justify-content: center; padding: 20px;">

    <div style="background: rgba(0, 0, 0, 0.4); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 40px; border-radius: 20px; width: 100%; max-width: 450px; position: relative; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">

        <button onclick="closeModal()" class="btn-close-x" style="position: absolute; top: 20px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer; font-weight: bold;">&times;</button>

        <h2 style="margin: 0 0 10px 0; font-size: 26px; text-align: center; color: #ffffff; font-weight: 800; text-shadow: 2px 2px 10px rgba(0,0,0,0.5);">Admission Inquiry</h2>
<p style="text-align: center; margin-bottom: 25px; color: #ffc107; font-weight: 700; font-size: 16px; letter-spacing: 0.5px;">
    Microsoft Silverlight Institute
</p> --}}

 {{-- Short notification after success popup --}}
        @if(session('success'))
            <div id="successContent" style="text-align: center; padding: 20px 0;">
    <div style="font-size: 50px; color: #ffc107; margin-bottom: 15px;">✓</div>
    <h3 style="color: white; margin-bottom: 10px;">Thank You!</h3>
    <p style="color: rgba(255,255,255,0.8); margin-bottom: 20px;">
        Your inquiry for {{ session('subject') }} has been received. <br>
        We will contact you shortly at {{ session('phone') }}.
    </p>
    <button onclick="closeModal()" style="background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.4); padding: 10px 25px; border-radius: 8px; cursor: pointer;">Close</button>
            </div>

            <style> #admissionModal form { display: none !important; } </style>
             @endif

     {{-- form start --}}
     {{-- <form action="{{ route('contact.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 15px; margin-top: 20px;">
    @csrf

    <input type="text" name="name" placeholder="Full Name" required
           style="width: 100%; padding: 14px; border-radius: 12px; outline: none;">

    <input type="text" name="address" placeholder="Address (e.g., Lagankhel, Lalitpur)" required
           style="width: 100%; padding: 14px; border-radius: 12px; outline: none;">

    <input type="text" name="phone" placeholder="Phone Number" required
           style="width: 100%; padding: 14px; border-radius: 12px; outline: none;">

 <select name="subject" required
    style="width: 100%; padding: 14px; margin-bottom: 20px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.3); background: white; color: black; outline: none; appearance: auto; font-weight: 700;">

    <option value="" disabled selected style="color: #666;">Select Course</option>
    <option value="Computer Basics">Computer Basics</option>
    <option value="Graphic Design">Graphic Design</option>
    <option value="Microsoft Office Package">Microsoft Office Package</option>
    <option value="Accounting Tally Prime">Accounting Tally Prime</option>
    <option value="Digital Marketing">Digital Marketing</option>
    <option value="Full-Stack Web Development">Website Development -Full-Stack</option>
    <option value="Video Editing">Video-Editing</option>
    <option value="Photography">Photography/Videography</option>
    <option value="Content Creation">Content Creation Package</option>
    <option value="Hardware Networking">Hardware and Networking</option>
    <option value="Others">Others -> ask in the box below</option>
</select>
    <textarea name="message" placeholder="Write your inquiry here..." rows="3" required
              style="width: 100%; padding: 14px; border-radius: 12px; outline: none; resize: none;"></textarea>

    <button type="submit" class="btn-send-inquiry" style="width: 100%; background: #ffc107; color: black; font-weight: 800; padding: 15px; border-radius: 12px; border: none; cursor: pointer; text-transform: uppercase; letter-spacing: 1px;">
    SEND INQUIRY
    </button>
</form> --}}
    </div>
</div>
<!--====== PATNAR LOGO PART ENDS ======-->
</x-frontend-layout>
