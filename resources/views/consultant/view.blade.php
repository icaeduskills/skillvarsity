<!DOCTYPE HTML>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>
        {{ isset($contentMain->title) ? $contentMain->title : 'Accounts | Finance | Taxation | Courses | Training Institute' }}
    </title>
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">
    <meta name="description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'Eduversity' }}" />
    <link rel="canonical" href="{{url()->current()}}" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="{{ isset($contentMain->title) ? $contentMain->title : '' }}">
    <meta name="robots" content="{{ isset($contentMain->robots) ? $contentMain->robots : '' }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/style.css') }}">
    <style>
        .consultant-form {
            padding: 30px;
            border: 1px solid #ffbbcb;
            margin: 30px 0;
            border-radius: 6px;
            background: #ffffff;
            z-index: 2;
            display: block;
            position: relative;
        }

        .page-banner-area:before {
            position: absolute;
            content: " ";
            width: 100%;
            background: #000000a8;
            height: 100%;
        }
    </style>
</head>

<body>
    <section class="page-banner-area"
        style="background-image: url(/assets/frontend/img/consultant.webp);background-position: center;background-size: cover;height: 100vh;position: relative;display: flex;align-items: center;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="consultant-form text-white">
                        <form action="{{ route('save-consultant-lead')}}" method="post" class="row" id="consultantForm">
                            @csrf
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if(session()->has('message'))
                                <div class="alert alert-success">
                                    {{ session()->get('message') }}
                                </div>
                            @endif
                            <div class="row">
                                <div class="consultant-form-header">
                                    <h3>Lead details for Online Admission</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="full_name" id="full_name"
                                            placeholder="Full Name" value="{{ old('full_name') }}" autocomplete="off"
                                            required>
                                        <label id="full_name-error" class="error" for="full_name"
                                            style="display:none"></label>
                                        <label for="full_name">Full Name</label>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" name="email" id="email"
                                            placeholder="Email" value="{{ old('email') }}" autocomplete="off"
                                            required="">
                                        <label id="email-error" class="error" for="email" style="display:none"></label>
                                        <label for="email">Email</label>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" name="mobile" id="mobile"
                                            placeholder="Mobile" value="{{ old('mobile') }}" autocomplete="off"
                                            required="">
                                        <label id="mobile-error" class="error" for="mobile"
                                            style="display:none"></label>
                                        <label for="mobile">Mobile</label>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-floating">
                                        <select class="form-control" name="university" id="university"
                                            onchange="getCourse(this.value)" autocomplete="off" required>
                                            <option value="">Select University</option>
                                            @foreach (getUniversities($contentMain->universities) as $university)
                                                <option value="{{ $university->id }}">
                                                    {{ $university->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label id="university-error" class="error" for="university"
                                            style="display:none"></label>
                                        <label for="university">University</label>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-floating">
                                        <select class="form-control" name="course" id="course" autocomplete="off"
                                            required>
                                            <option value="">Select Course</option>
                                        </select>
                                        <label id="course-error" class="error" for="course"
                                            style="display:none"></label>
                                        <label for="course">Course</label>
                                    </div>
                                </div>
                                <div class="col-lg-12 mb-2">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" name="pincode" id="pincode"
                                            placeholder="Enter Pincode" value="{{ old('pincode') }}" autocomplete="off"
                                            required="">
                                        <label id="pincode-error" class="error" for="pincode"
                                            style="display:none"></label>
                                        <label for="pincode">Enter Pincode</label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <input type="hidden" value="{{ $code }}">
                                    <button type="submit" class="th-btn btn-fw th-radius2 "> Continue
                                        <i class="fal fa-chevron-right ml-2"></i>
                                    </button>
                                </div>
                            </div>
                            <input type="hidden" name="code" value="{{ $code }}">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        let globalUrl = "{{ env("APP_URL") }}"
    </script>
    <script src="{{ url('assets/frontend/js/vendor/jquery-3.7.1.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/gh/HichemTab-tech/OTP-designer-jquery@2.0.1/dist/otpdesigner.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"></script>
    <script src="{{ url('assets/frontend/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/jquery-ui.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/wow.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/gsap.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/SplitText.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/lenis.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/main.js') }}"></script>
</body>

</html>