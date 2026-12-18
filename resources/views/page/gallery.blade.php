@extends('layouts.main')
@section('content')
    <!--============================== Breadcumb ============================== -->
    <div class="inner-banner-wrapper d-flex align-items-center"
        style="background-image: url('/assets/frontend/img/shape/breadcrumb-shep.png');">
        <div class="breadcumb-banner-right-img d-none d-lg-block"
            style="background-image: url('/assets/frontend/img/inner-banner-img-all.webp');"></div>
        <div class="container th-container4">
            <div class="row d-flex align-items-center">
                <div class="col-lg-6">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">{{ $contentMain->name }}</h1>
                        <ul class="breadcumb-menu mb-4">
                            <li><a href="home-university.html">Home</a></li>
                            <li>{{ $contentMain->name }}</li>
                        </ul>
                        <p>{{ $contentMain->excerpt }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="campus-area-2 position-relative overflow-hidden space" id="campus-sec">
        <div class="container th-container3">
            <div class="row justify-content-lg-between justify-content-center align-items-center">
                <div class="col-lg-8 col-12">
                    <div class="title-area text-center text-lg-start">
                        <span class="sub-title text-anim">CAMPUS LIFE</span>
                        <h2 class="sec-title text-anim2">Campus Life</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-2">
                    @foreach (getGallery() as $gallery)
                        <li><a href="?gallery-slug={{$gallery->slug}}"><i class="fa fa-image" aria-hidden="true"></i>
                                {{ $gallery->name}}</a></li>
                    @endforeach
                </div>
                <div class="col-md-8">
                    <div class="row">
                        @foreach(getGalleryImage() as $value)
                            <div class="col-lg-4 my-2">
                                <div class="campus-card style2">
                                    <div class="box-thumb">
                                        <img src="{{$value}}" alt="Icon">
                                    </div>
                                    <div class="campus-content">
                                        <a href="{{$value}}" class="popup-image">
                                            <i class="fa-light fa-plus"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection