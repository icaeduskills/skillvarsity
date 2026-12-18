<div class="leadModel lead-capture_popup__form contact-form-validated form-one">
    <div class="row">
        <div class="col-md-5 position-relative form-right">

        </div>
        <div class="col-md-7">
            <div class="leadModelHeader">
                <div class="headerLogo">
                    <a class="td_site_branding td_accent_color" href="{{ url('/') }}">
                        <img src="{{ url('assets/frontend/img/skill-varsity-logo-white.webp') }}" class="width-100">
                    </a>
                </div>
            </div>
            <div class="leadModelBody">
                <div class="">
                    <a>Contact Details</a>
                </div>
                <form id="leadCaptureForm" class="" action="{{ route('capture-lead')}}" method="post">
                    @csrf
                    @include('common.leadCaptureFormField')
                </form>
            </div>
        </div>

    </div>
</div>