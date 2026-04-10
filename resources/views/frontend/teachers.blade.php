<x-frontend-layout>

    <section id="page-banner" class="pt-30 pb-110 bg_cover" data-overlay="8" style="background-image: url(/template/images/page-banner-1.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-cont">
                        <h2>Our Teachers</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Admission</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Teachers</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="teachers-page" class="pt-90 pb-120 gray-bg">
        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <div style="display: flex; justify-content: space-between; align-items: center; background: white; padding: 12px 20px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #eee; margin-bottom: 20px;">

                        <div style="color: #666; font-size: 13px;">
                            Showing <strong>{{ $teachers->firstItem() ?? 0 }}</strong> to <strong>{{ $teachers->lastItem() ?? 0 }}</strong> of {{ $teachers->total() }} Results
                        </div>

                        <div style="display: flex; align-items: center; gap: 15px;">
                            <form action="{{ url()->current() }}" method="GET" style="display: flex; align-items: center; position: relative;">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name..."
                                       style="padding: 6px 35px 6px 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 13px; outline: none; width: 220px;">
                                <button type="submit" style="position: absolute; right: 10px; background: none; border: none; color: #aaa;"><i class="fa fa-search"></i></button>
                            </form>

                            <div style="display: flex; align-items: center; gap: 8px; border-left: 1px solid #eee; padding-left: 15px;">
                                <span style="font-size: 11px; font-weight: bold; color: #bbb; text-transform: uppercase;">Sort:</span>
                                <select onchange="window.location.href=this.value" style="padding: 5px 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 13px; cursor: pointer; background: #fff;">
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'default']) }}" {{ !request('sort') || request('sort') == 'default' ? 'selected' : '' }}>Default</option>
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'name_asc']) }}" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name (A-Z)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach ($teachers as $teacher)
                    <div class="col-lg-3 col-sm-6">
                        <div class="singel-teachers mt-30 text-center">
                            <div class="image">
                                <img src="{{ $teacher->photo ? asset('storage/' . $teacher->photo) : asset('images/default-avatar.png') }}"
                                    alt="{{ $teacher->name }}"
                                    class="teacher-photo">
                            </div>
                            <div class="cont">
                                <a href="#"><h6>{{ $teacher->name }}</h6></a>
                                <span>{{ $teacher->specialist }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <nav class="courses-pagination mt-50">
                        <ul class="pagination justify-content-center">
                            {{-- Previous --}}
                            @if ($teachers->onFirstPage())
                                <li class="page-item disabled">
                                    <a href="javascript:void(0)"><i class="fa fa-angle-left"></i></a>
                                </li>
                            @else
                                <li class="page-item">
                                    <a href="{{ $teachers->appends(request()->query())->previousPageUrl() }}"><i class="fa fa-angle-left"></i></a>
                                </li>
                            @endif

                            {{-- Numbers --}}
                            @foreach ($teachers->getUrlRange(1, $teachers->lastPage()) as $page => $url)
                                <li class="page-item">
                                    <a class="{{ ($page == $teachers->currentPage()) ? 'active' : '' }}"
                                       href="{{ $teachers->appends(request()->query())->url($page) }}">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endforeach

                            {{-- Next --}}
                            @if ($teachers->hasMorePages())
                                <li class="page-item">
                                    <a href="{{ $teachers->appends(request()->query())->nextPageUrl() }}"><i class="fa fa-angle-right"></i></a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <a href="javascript:void(0)"><i class="fa fa-angle-right"></i></a>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
            </div>

        </div>
    </section>

</x-frontend-layout>
