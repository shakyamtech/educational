<x-frontend-layout>
    <div class="search-box">
        <div class="serach-form">
            <div class="closebtn">
                <span></span>
                <span></span>
            </div>
            <form action="{{ route('maincourse') }}" method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by keyword">
                <button type="submit"><i class="fa fa-search"></i></button>
            </form>
        </div> </div>

    <section id="page-banner" class="pt-20 pb-110 bg_cover" data-overlay="8" style="background-image: url(/template/images/page-banner-2.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-cont">
                        <h2>Our Courses</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Courses</li>
                            </ol>
                        </nav>
                    </div>  </div>
            </div> </div> </section>

    <section id="courses-part" class="pt-120 pb-120 gray-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="courses-top-search">
                        <ul class="nav float-left" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="active" id="courses-grid-tab" data-toggle="tab" href="#courses-grid" role="tab" aria-controls="courses-grid" aria-selected="true"><i class="fa fa-th-large"></i></a>
                            </li>
                            <li class="nav-item">
                                <a id="courses-list-tab" data-toggle="tab" href="#courses-list" role="tab" aria-controls="courses-list" aria-selected="false"><i class="fa fa-th-list"></i></a>
                            </li>
                            <li class="nav-item">Showing {{ $courses->firstItem() ?? 0 }} to {{ $courses->lastItem() ?? 0 }} of {{ $courses->total() }} Results</li>
                        </ul> <div class="courses-search float-right">
                            <form action="{{ route('maincourse') }}" method="GET">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search">
                                <button type="submit"><i class="fa fa-search"></i></button>
                            </form>
                        </div> </div> </div>
            </div> <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="courses-grid" role="tabpanel" aria-labelledby="courses-grid-tab">
                    <div class="row">

                        @foreach ($courses as $course)
                        <div class="col-lg-4 col-md-6">
                            <div class="singel-course mt-30">
                                <div class="thum">
                                    <div class="image">
                                        <a href="{{ route('course', $course->id) }}">
                                            <img src="{{ Storage::url($course->image) }}" alt="Course">
                                        </a>
                                    </div>
                                    <div class="price">
                                        <span>New</span>
                                    </div>
                                </div>
                                <div class="cont">
                                    <ul>
                                        <div class="stars text-warning">
                                            @php $avg = $course->reviews->avg('rating') ?: 5; @endphp
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="fa{{ $i <= round($avg) ? 's' : 'r' }} fa-star"></i>
                                            @endfor
                                        </div>
                                    </ul>
                                    <span>({{ $course->reviews->count() }} Reviews)</span>
                                    <a href="{{ route('course', $course->id) }}">
                                        <h4>{{ $course->title }}</h4>
                                    </a>
                                    <div class="course-teacher">
                                        <div class="thum">
                                            <a href="#"><img src="{{ Storage::url($course->teacher->photo)}}"
                                                class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover" alt="teacher"></a>
                                        </div>
                                        <div class="name">
                                            <a href="#"><h6>{{ $course->teacher->name }}</h6></a>
                                        </div>
                                        <div class="admin">
                                            <ul>
                                                <li><a href="#"><i class="fa fa-user"></i><span>{{ $course->students ? $course->students->count() : 0 }}</span></a></li>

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
                            </div> </div>
                        @endforeach

                    </div> </div> </div> <div class="row">
                <div class="col-lg-12">
                    <nav class="courses-pagination mt-50">
                        <ul class="pagination justify-content-center">
                            {{-- Previous Page Link --}}
                            @if ($courses->onFirstPage())
                                <li class="page-item disabled"><a href="javascript:void(0)"><i class="fa fa-angle-left"></i></a></li>
                            @else
                                <li class="page-item"><a href="{{ $courses->appends(request()->query())->previousPageUrl() }}"><i class="fa fa-angle-left"></i></a></li>
                            @endif

                            {{-- Pagination Elements Loop --}}
                            @foreach ($courses->getUrlRange(1, $courses->lastPage()) as $page => $url)
                                <li class="page-item">
                                    <a class="{{ ($page == $courses->currentPage()) ? 'active' : '' }}" href="{{ $courses->appends(request()->query())->url($page) }}">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endforeach

                            {{-- Next Page Link --}}
                            @if ($courses->hasMorePages())
                                <li class="page-item"><a href="{{ $courses->appends(request()->query())->nextPageUrl() }}"><i class="fa fa-angle-right"></i></a></li>
                            @else
                                <li class="page-item disabled"><a href="javascript:void(0)"><i class="fa fa-angle-right"></i></a></li>
                            @endif
                        </ul>
                    </nav>  </div>
            </div>  </div> </section>

    </x-frontend-layout>
