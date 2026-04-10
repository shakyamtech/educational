<x-frontend-layout>

    <!--====== SEARCH BOX PART START ======-->

    <div class="search-box">
        <div class="serach-form">
            <div class="closebtn">
                <span></span>
                <span></span>
            </div>
            <form action="#">
                <input type="text" placeholder="Search by keyword">
                <button><i class="fa fa-search"></i></button>
            </form>
        </div> <!-- serach form -->
    </div>

    <!--====== SEARCH BOX PART ENDS ======-->



    <!--====== COURSES SINGEl PART START ======-->

    <section id="corses-singel" class="pt-90 pb-120 gray-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="corses-singel-left mt-30">
                        <div class="title">
                            <h3>{{$course->title}}</h3>
                        </div> <!-- title -->
                        <div class="course-terms">
                            <ul>
                                <li>
                                    <div class="teacher-name">
                                        <div class="thum">
                                            <img src="{{ Storage::url($course->teacher->photo)}}"
                                            class=rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover" alt="Teacher">
                                        </div>
                                        <div class="name">
                                            <span>Teacher</span>
                                            <h6>{{$course->teacher->name}}</h6>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="course-category">
                                        <span>Category</span>
                                        <h6>Applications </h6>
                                    </div>
                                </li>
                                <li>
                                    <div class="review">
                                        <div class="review-header">
                                            <div class="stars text-warning">
                                                @php $avg = $course->reviews->avg('rating') ?: 5; @endphp
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="fa{{ $i <= round($avg) ? 's' : 'r' }} fa-star"></i>
                                                @endfor
                                            </div>
                                            <span class="review-count">Comment & Suggestions({{ $course->reviews->count() }})</span>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div> <!-- course terms -->

                        <div class="corses-singel-image pt-50">
                            <img src="{{ asset(Storage::url($course->image)) }}" alt="Courses">
                        </div> <!-- corses singel image -->

                        <div class="corses-tab mt-30">
                            <ul class="nav nav-justified" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">Overview</a>
                                </li>
                                <li class="nav-item">
                                    <a id="curriculam-tab" data-toggle="tab" href="#curriculam" role="tab" aria-controls="curriculam" aria-selected="false">Curriculum</a>
                                </li>
                                <li class="nav-item">
                                    <a id="instructor-tab" data-toggle="tab" href="#instructor" role="tab" aria-controls="instructor" aria-selected="false">Instructor</a>
                                </li>
                                <li class="nav-item">
                                    <a id="reviews-tab" data-toggle="tab" href="#reviews" role="tab" aria-controls="reviews" aria-selected="false">Reviews</a>
                                </li>
                            </ul>

                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                                    <div class="overview-description">
                                        <div class="singel-description pt-40">
                                            {!!$course->overview!!}
                                        </div>
                                    </div> <!-- overview description -->
                                </div>
                                <div class="tab-pane fade" id="curriculam" role="tabpanel" aria-labelledby="curriculam-tab">
                                    <div class="curriculam-cont">
                                        <div class="title">
                                            <h6>{{ $course->title}}</h6>
                                        </div>
                                        <div class="accordion" id="accordionExample">
                                            @foreach ($course->curriculams as $index=>$c)
                               <div class="card">
                                                <div class="card-header" id="headingOne{{ $c->id}}">
                                                    <a href="#" data-toggle="collapse" data-target="#collapseOne{{$c->id}}" aria-expanded="{{$index==0 ? true : false}}" aria-controls="collapseOne{{$c->id}}">
                                                        <ul>
                                                            <li><i class="fa fa-file-o"></i></li>
                                                            <li><span class="lecture">Lecture {{ $index+1 }}</span></li>
                                                            <li><span class="head">{{$c->title}}</span></li>
                                                            <li><span class="time d-none d-md-block"><i class="fa fa-clock-o"></i> <span> 00.30.00</span></span></li>
                                                        </ul>
                                                    </a>
                                                </div>

                                                <div id="collapseOne{{ $c->id }}" class="collapse show" aria-labelledby="headingOne{{ $c->id }}" data-parent="#accordionExample">
                                                    <div class="card-body">
                                                        <p>{{$c->description}}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div> <!-- curriculam cont -->
                                </div>
                                <div class="tab-pane fade" id="instructor" role="tabpanel" aria-labelledby="instructor-tab">
                                    <div class="instructor-cont">
                                        <div class="instructor-author">
                                            <div class="author-thum">
                                                <img src="{{ Storage::url($course->teacher->photo) }}" class="w-50 h-50" alt="Instructor">
                                            </div>
                                            <div class="author-name text-blue pt-20 ">
                                                <a href="#"><h5>{{$course->teacher->name}}</h5></a>
                                                <span>{{$course->teacher->specialist}}</span>
                                                <ul class="social">
                                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                                    <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                                    <li><a href="#"><i class="fa-brands fa-tiktok"></i></a></li>
                                                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="instructor-description pt-25">
                                            {{-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Delectus fuga ratione molestiae unde provident quibusdam sunt, doloremque. Error omnis mollitia, ex dolor sequi. Et, quibusdam excepturi. Animi assumenda, consequuntur dolorum odio sit inventore aliquid, optio fugiat alias. Veritatis minima, dicta quam repudiandae repellat non sit, distinctio, impedit, expedita tempora numquam?</p> --}}
                                        </div>
                                    </div> <!-- instructor cont -->
                                </div>
                                <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                                    <div class="reviews-cont">
                                        <div class="title">
                                            <h6>Student Reviews ({{ $course->reviews->count() }})</h6>
                                        </div>
                                        <ul>
                                           <li>

                                        {{-- foreachstart  --}}
                                        <div class="reviews-cont">

                                            <ul class="list-unstyled">
                                                @forelse($course->reviews as $review)
                                                    <li class="mb-5 pb-4 border-bottom">
                                                        <div class="d-flex align-items-start">
                                                            <div class="avatar mr-3">
                                                               <img src="https://ui-avatars.com/api/?name={{ urlencode($review->first_name) }}&background=random&color=fff"
                                                                class="rounded shadow-sm">
                                                            </div>

                                                            <div class="review-details w-100">
                                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                                    <h6 class="mb-0 font-weight-bold">{{ $review->first_name }} {{ $review->last_name }}</h6>
                                                                    <small class="text-muted">{{ $review->created_at->format('M d, Y') }}</small>
                                                                </div>

                                                                <p class="text-muted mb-2" style="font-size: 0.9rem; line-height: 1.4;">
                                                                        {{ $review->comment }}
                                                                    </p>
                                                                <div class="rating d-flex align-items-center">
                                                                    <div class="text-warning mr-2">
                                                                        @for($i = 1; $i <= 5; $i++)
                                                                            <i class="fa{{ $i <= $review->rating ? 's' : 'r' }} fa-star small"></i>
                                                                        @endfor
                                                                    </div>
                                                                    <small class="font-weight-bold">/ {{ $review->rating }} Star</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                @empty
                                                    <p class="text-muted">No reviews yet. Be the first to leave a comment!</p>
                                                @endforelse
                                            </ul>

                                            </div>


                                           </li>
                                           {{-- <li>
                                               <div class="singel-reviews">
                                                    <div class="reviews-author">
                                                        <div class="author-thum">
                                                            <img src="/template/images/review/r-2.jpg" alt="Reviews">
                                                        </div>
                                                        <div class="author-name">
                                                            <h6>Humayun Ahmed</h6>
                                                            <span>April 13, 2019</span>
                                                        </div>
                                                    </div>
                                                    <div class="reviews-description pt-20">
                                                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which.</p>
                                                        <div class="rating">
                                                            <ul>
                                                                <li><i class="fa fa-star"></i></li>
                                                                <li><i class="fa fa-star"></i></li>
                                                                <li><i class="fa fa-star"></i></li>
                                                                <li><i class="fa fa-star"></i></li>
                                                                <li><i class="fa fa-star"></i></li>
                                                            </ul>
                                                            <span>/ 5 Star</span>
                                                        </div>
                                                    </div>
                                                </div> <!-- singel reviews -->
                                           </li>
                                           <li>
                                               <div class="singel-reviews">
                                                    <div class="reviews-author">
                                                        <div class="author-thum">
                                                            <img src="/template/images/review/r-3.jpg" alt="Reviews">
                                                        </div>
                                                        <div class="author-name">
                                                            <h6>Tania Aktar</h6>
                                                            <span>April 20, 2019</span>
                                                        </div>
                                                    </div>
                                                    <div class="reviews-description pt-20">
                                                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which.</p>
                                                        <div class="rating">
                                                            <ul>
                                                                <li><i class="fa fa-star"></i></li>
                                                                <li><i class="fa fa-star"></i></li>
                                                                <li><i class="fa fa-star"></i></li>
                                                                <li><i class="fa fa-star"></i></li>
                                                                <li><i class="fa fa-star"></i></li>
                                                            </ul>
                                                            <span>/ 5 Star</span>
                                                        </div>
                                                    </div>
                                                </div> <!-- singel reviews -->
                                           </li>
                                        </ul> --}}
                                        <div class="title pt-15">
                                            <h6>Leave A Comment</h6>
                                        </div>
                                        <div class="reviews-form">
                                       <form action="{{ route('reviews.store', $course->id) }}" method="POST">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
                                                    </div>
                                                </div>

                                                    <div class="mb-3">
                                                        <label class="d-block">Your Rating:</label>
                                                        <div class="star-rating d-flex flex-row-reverse justify-content-end">
                                                            <input type="radio" id="star5" name="rating" value="5" /><label for="star5" title="5 stars"><i class="fas fa-star"></i></label>
                                                            <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="4 stars"><i class="fas fa-star"></i></label>
                                                            <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="3 stars"><i class="fas fa-star"></i></label>
                                                            <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="2 stars"><i class="fas fa-star"></i></label>
                                                            <input type="radio" id="star1" name="rating" value="1" /><label for="star1" title="1 star"><i class="fas fa-star"></i></label>
                                                        </div>
                                                    </div>

                                                    <style>
                                                        .star-rating input { display: none; }
                                                        .star-rating label { font-size: 25px; color: #ccc; cursor: pointer; transition: color 0.2s; margin-right: 5px; }
                                                        /* Highlights stars to the left of the hovered/checked star */
                                                        .star-rating input:checked ~ label,
                                                        .star-rating label:hover ~ label,
                                                        .star-rating label:hover { color: #ffc107; }
                                                    </style>

                                                <textarea name="comment" class="form-control mb-3" rows="4" placeholder="Comment" required></textarea>

                                                <button type="submit" class="btn btn-warning">Post Comment</button>
                                            </form>
                                        </div>
                                    </div> <!-- reviews cont -->
                                </div>
                            </div> <!-- tab content -->
                        </div>
                    </div> <!-- corses singel left -->

                </div>
                <div class="col-lg-4">
                    <div class="row">
                        <div class="col-lg-12 col-md-6">
                            <div class="course-features mt-30">
                               <h4>Course Features </h4>
                                <ul>
                                    <li><i class="fa fa-clock"></i>Duration : <span>{{$course->duration}}</span></li>
                                    <li><i class="fa fa-clone"></i>Lectures : <span>{{$course->lectures_count}}</span></li>
                                    <li><i class="fa fa-computer"></i>Practical Test :  <span>{{$course->quizzes_count}}</span></li>
                                    <li><i class="fa fa-user-group"></i>Students :  <span>{{$course->student_limit}}</span></li>
                                </ul>
                                <div class="price-button pt-10">
                                    <span>Price-{{$course->price}}</span>
                                    <a href="{{ route('enquiry', ['course_id' => $course->id]) }}" class="main-btn">Enroll Now</a>
                                </div>
                            </div> <!-- course features -->
                        </div>
                        <div class="col-lg-12 col-md-6">
                            <div class="You-makelike mt-30">
                                <h4>You make like </h4>
                                <div class="singel-makelike mt-20">
                                    <div class="image">
                                        <img src="/template/images/your-make/y-1.jpg" alt="Image">
                                    </div>
                                    <div class="cont">
                                        <a href="#"><h4>Introduction to machine languages</h4></a>
                                        <ul>
                                            <li><a href="#"><i class="fa fa-user"></i>31</a></li>
                                            <li>comming soon</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="singel-makelike mt-20">
                                    <div class="image">
                                        <img src="/template/images/your-make/y-1.jpg" alt="Image">
                                    </div>
                                    <div class="cont">
                                        <a href="#"><h4>How to build a basic game with java </h4></a>
                                        <ul>
                                            <li><a href="#"><i class="fa fa-user"></i>31</a></li>
                                            <li>comming soon</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="singel-makelike mt-20">
                                    <div class="image">
                                        <img src="/template/images/your-make/y-1.jpg" alt="Image">
                                    </div>
                                    <div class="cont">
                                        <a href="#"><h4>Cyber Security</h4></a>
                                        <ul>
                                            <li><a href="#"><i class="fa fa-user"></i>31</a></li>
                                            <li>comming soon</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- row -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="releted-courses pt-95">
                        <div class="title">
                            <h3>Releted Courses</h3>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="singel-course mt-30">
                                    <div class="thum">
                                        <div class="image">
                                            <img src="/template/images/course/cu-3.jpg" alt="Course">
                                        </div>
                                        <div class="price">
                                            <span>2026</span>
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
                                        <span>(20 Reviews)</span>
                                        <a href="courses-singel.html"><h4>Learn basic javascript from scratch for beginner</h4></a>
                                        <div class="course-teacher">
                                            <div class="thum">
                                                <a href="#"><img src="/template/images/course/teacher/t-3.jpg"></a>
                                            </div>
                                            <div class="name">
                                                <a href="#"><h6>Mahesh Sir</h6></a>
                                            </div>
                                            <div class="admin">
                                                <ul>
                                                    <li><a href="#"><i class="fa fa-user"></i><span>31</span></a></li>
                                                    <li><a href="#"><i class="fa fa-heart"></i><span>10</span></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- singel course -->
                            </div>
                            <div class="col-md-6">
                                <div class="singel-course mt-30">
                                    <div class="thum">
                                        <div class="image">
                                            <img src="/template/images/course/cu-1.jpg" alt="Course">
                                        </div>
                                        <div class="price">
                                            <span>Free</span>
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
                                        <span>(200 Reviews)</span>
                                        <a href="courses-singel.html"><h4>Accounting Tally Prime</h4></a>
                                        <div class="course-teacher">
                                            <div class="thum">
                                                <a href="#"><img src="/template/images/course/teacher/t-3.jpg" alt="teacher"></a>
                                            </div>
                                            <div class="name">
                                                <a href="#"><h6>Mahesh Sir</h6></a>
                                            </div>
                                            <div class="admin">
                                                <ul>
                                                    <li><a href="#"><i class="fa fa-user"></i><span>31</span></a></li>
                                                    <li><a href="#"><i class="fa fa-heart"></i><span>10</span></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- singel course -->
                            </div>
                        </div> <!-- row -->
                    </div> <!-- releted courses -->
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </section>

</x-frontend-layout>
