<x-frontend-layout>
    <section id="page-banner" class="pt-30 pb-110 bg_cover" data-overlay="8" style="background-image: url('{{ asset('template/images/page-banner-3.jpg') }}')">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-cont">
                        <h2>Recently Admitted Students</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Students</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Recently Admitted</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sort & Search Bar --}}
    <div class="container mx-auto mt-2" style="padding: 0 15px;">
        <div style="display: flex; justify-content: space-between; align-items: center; background: white; padding: 10px 20px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #eee;">
            <div style="color: #666; font-size: 13px;">
                Showing <strong>{{ $students->firstItem() ?? 0 }}</strong> to <strong>{{ $students->lastItem() ?? 0 }}</strong> of {{ $students->total() }} Results
            </div>

            <div style="display: flex; align-items: center; gap: 12px;">
                <form action="{{ route('students.index') }}" method="GET" style="display: flex; align-items: center; position: relative;">
                    <input type="text" name="search" placeholder="Search name..." value="{{ request('search') }}" style="padding: 6px 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 13px; outline: none; width: 200px;">
                </form>

                <div style="display: flex; align-items: center; gap: 6px; border-left: 1px solid #eee; padding-left: 12px;">
                    <span style="font-size: 11px; font-weight: bold; color: #aaa; text-transform: uppercase;">Sort:</span>
                    <select onchange="window.location.href=this.value" style="padding: 5px; border: 1px solid #ddd; border-radius: 4px; font-size: 13px; cursor: pointer;">
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'name_asc']) }}" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name (A-Z)</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <section id="students-page" class="pt-60 pb-120 gray-bg">
        <div class="container">
            <div class="row">
                @foreach($students as $student)
                <div class="col-lg-3 col-sm-6">
                    <div class="singel-teachers mt-30 text-center">
                        {{-- Photo Container: Edge-to-edge with Top Focus --}}
                        <div class="image" style="height: 320px; width: 100%; overflow: hidden; position: relative; background: #fff;">
                            <img src="{{ asset('storage/' . $student->photo) }}"
                                 alt="{{ $student->name }}"
                                 style="width: 100%; height: 100%; object-fit: cover; object-position: top; transition: all 0.4s ease;">
                        </div>

                        {{-- Floating Information Box --}}
                        <div class="cont" style="margin-top: -40px; position: relative; z-index: 5; background: #fff; width: 85%; margin-left: auto; margin-right: auto; padding: 15px; border-radius: 4px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                            <h6 style="margin-bottom: 5px; font-weight: 700;">{{ $student->name }}</h6>
                            <span style="font-size: 12px; color: #004a99; font-weight: 600; display: block;">{{ $student->course }}</span>
                            <p style="font-size: 11px; color: #777; margin-top: 5px;">Roll: {{ $student->roll }}</p>
                        </div>
                    </div>

                    {{-- Action Button --}}
                    <div class="text-center mt-15 mb-20">
                        <a href="{{ url('/preview-id/' . $student->id) }}" target="_blank"
                           style="display: inline-block; padding: 10px 22px; background: #004a99; color: white; border-radius: 5px; text-decoration: none; font-size: 13px; font-weight: 600; transition: 0.3s;">
                           ID Card & Attendance
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <nav class="courses-pagination mt-50">
                        <ul class="pagination justify-content-center">
                            {{-- Previous Page --}}
                            @if ($students->onFirstPage())
                                <li class="page-item disabled"><a href="javascript:void(0)"><i class="fa fa-angle-left"></i></a></li>
                            @else
                                <li class="page-item"><a href="{{ $students->appends(request()->query())->previousPageUrl() }}"><i class="fa fa-angle-left"></i></a></li>
                            @endif

                            {{-- Numeric Pages --}}
                            @foreach ($students->getUrlRange(1, $students->lastPage()) as $page => $url)
                                <li class="page-item">
                                    <a class="{{ ($page == $students->currentPage()) ? 'active' : '' }}"
                                       href="{{ $students->appends(request()->query())->url($page) }}">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endforeach

                            {{-- Next Page --}}
                            @if ($students->hasMorePages())
                                <li class="page-item"><a href="{{ $students->appends(request()->query())->nextPageUrl() }}"><i class="fa fa-angle-right"></i></a></li>
                            @else
                                <li class="page-item disabled"><a href="javascript:void(0)"><i class="fa fa-angle-right"></i></a></li>
                            @endif
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
