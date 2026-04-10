<x-frontend-layout>
    <section id="page-banner" class="pt-30 pb-110 bg_cover" data-overlay="8" style="background-image: url(/template/images/page-banner-2.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-cont">
                        <h2>Student Registration</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Admission</a></li>
                                <li class="breadcrumb-item active">Registration Form</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(session('success'))
        <div class="container mt-4">
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="background-color: #d4edda; color: #155724; border-color: #c3e6cb; padding: 20px; border-radius: 10px;">
                <strong style="font-size: 18px;">Congratulations!</strong>
                <p class="mb-0">{{ session('success') }}</p>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    @endif

    <section class="registration-area pt-50 pb-50 gray-bg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <div class="registration-form bg-white p-4 p-md-5 shadow-sm rounded-lg">
                        <div class="text-center mb-5">
                            <h1 class="h3 font-weight-bold">Student Registration Form</h1>
                            <p class="text-muted">Join Microsoft Silverlight Institute today</p>
                        </div>

                        <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Full Name">
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}" placeholder="Address">
                                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="small text-muted">Date of Birth</label>
                                    <input type="date" name="dateofbirth" class="form-control @error('dateofbirth') is-invalid @enderror" value="{{ old('dateofbirth') }}">
                                    @error('dateofbirth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="small text-muted">Phone Number</label>
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="98XXXXXXXX">
                                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <select name="qualification" class="form-control @error('qualification') is-invalid @enderror">
                                        <option value="">Select Qualification</option>
                                        @foreach(['SEE', '+2', 'Bachelor', 'Other'] as $q)
                                            <option value="{{ $q }}" {{ old('qualification') == $q ? 'selected' : '' }}>{{ $q }}</option>
                                        @endforeach
                                    </select>
                                    @error('qualification') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <select name="course" class="form-control @error('course') is-invalid @enderror">
                                        <option value="">Select Course</option>
                                        @foreach(['Basic Computer Course', 'Ms-Office Package', 'Digital Marketing', 'Graphic Design', 'Website Development', 'Professional Video Editing', 'Music Production'] as $c)
                                            <option value="{{ $c }}" {{ old('course') == $c ? 'selected' : '' }}>{{ $c }}</option>
                                        @endforeach
                                    </select>
                                    @error('course') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <select name="class_time" class="form-control @error('class_time') is-invalid @enderror">
                                        <option value="">Select Class Time</option>
                                        @for($i = 6; $i <= 11; $i++)
                                            <option value="{{ sprintf('%02d:00 AM', $i) }}" {{ old('class_time') == sprintf('%02d:00 AM', $i) ? 'selected' : '' }}>{{ sprintf('%02d:00 AM', $i) }}</option>
                                        @endfor
                                        <option value="12:00 PM" {{ old('class_time') == '12:00 PM' ? 'selected' : '' }}>12:00 PM</option>
                                        @for($i = 1; $i <= 5; $i++)
                                            <option value="{{ sprintf('%02d:00 PM', $i) }}" {{ old('class_time') == sprintf('%02d:00 PM', $i) ? 'selected' : '' }}>{{ sprintf('%02d:00 PM', $i) }}</option>
                                        @endfor
                                    </select>
                                    @error('class_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>



                                <div class="col-md-6 mb-3">
                                    <label class="small text-muted">Admission Date</label>
                                    <input type="date" name="admissiondate" class="form-control @error('admissiondate') is-invalid @enderror" value="{{ old('admissiondate', date('Y-m-d')) }}">
                                    @error('admissiondate') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                   <div class="col-md-6 mb-3">
                                    <label class="small text-muted">Roll Number (Compulsory)</label>
                                    <input type="text" name="roll" class="form-control @error('roll') is-invalid @enderror"
                                        value="{{ old('roll') }}" placeholder="Enter Roll No.">
                                    @error('roll') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <input type="text" name="guardian" class="form-control @error('guardian') is-invalid @enderror" value="{{ old('guardian') }}" placeholder="Guardian's Name">
                                    @error('guardian') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <input type="text" name="guardiancontact" class="form-control @error('guardiancontact') is-invalid @enderror" value="{{ old('guardiancontact') }}" placeholder="Guardian's Contact">
                                    @error('guardiancontact') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12 mb-4">
                                    <label for="photo" class="font-weight-bold">Upload Student Photo max 200kb (Passport Size)</label>
                                    <input type="file" name="photo" class="form-control-file border p-2 w-100 rounded @error('photo') is-invalid @enderror">
                                    @error('photo') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-warning btn-block py-3 font-weight-bold shadow-sm">
                                        SUBMIT REGISTRATION
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
