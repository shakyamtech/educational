<x-frontend-layout>

        <section id="page-banner" class="pt-105 pb-110 bg_cover" data-overlay="8" style="background-image: url(/template/1507.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-cont">
                        <h2>Are you new??🫡</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">No Worries</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Enroll Now</li>
                            </ol>
                        </nav>
                    </div>  <!-- page banner cont -->
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </section>

    <!--====== PAGE BANNER PART ENDS ======-->

<div class="container my-5">
    <div class="card shadow p-4">
        <h2 class="mb-2">Course Enquiry</h2>
        <p class="text-muted mb-4">Fill out the form and we’ll get back to you shortly.</p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form id="enquiryForm" action="{{ route('enquiry.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label d-block">
                        Interested Course</label>
                    <select name="course_id" class="form-select">
                        <option value="">-- Select Course --</option>
                        @foreach($courses as $course)
                             <option value="{{ $course->id }}"
                            {{ old('course_id', $selectedCourseId ?? '') == $course->id ? 'selected' : '' }}>
                            {{ $course->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Additional Message</label>
                <textarea name="message" class="form-control" rows="4"></textarea>
            </div>

            <button type="submit" class="btn btn-warning px-4">
                Submit Enquiry
            </button>
        </form>
    </div>
</div>

</x-frontend-layout>
