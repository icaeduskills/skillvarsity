<div class="preloader ">
	<div class="preloader-inner">
		<img src="{{ url('assets/frontend/img/skill-varsity-loader.webp') }}" alt="Skillvarsity loading">
		<span class="loader">
			Skillvarsity
			<span class="loading-text">Skillvarsity</span>
		</span>

	</div>

</div>

<!--============================== Sidemenu ============================== -->

<div class="sidemenu-wrapper ">
	<div class="sidemenu-content">
		<button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>

		<div class="widget footer-widget">

			<div class="th-widget-about">

				<div class="about-logo">

					<a href="{{ url('/') }}">

						<img src="{{ url('assets/frontend/img/skill-varsity-logo-white.webp') }}" alt="Skillvarsity">

					</a>

				</div>

			</div>

		</div>

		<!-- <div class="widget footer-widget">

			<h3 class="widget_title">All Courses</h3>

			<div class="recent-post-wrap">

				@foreach($courses as $key => $value)

					<div class="recent-post">

						<div class="media-body">

							<h4 class="post-title">

								<a class="text-inherit" href="{{ route('course', $value->slug) }}">{{$value->name}}</a>

							</h4>

						</div>

					</div>

				@endforeach

			</div>

		</div> -->

	</div>

</div>



<!--============================== Mobile Menu ============================== -->

<div class="th-menu-wrapper">

	<div class="th-menu-area text-center">

		<button class="th-menu-toggle"><i class="fal fa-times"></i></button>

		<div class="mobile-logo">

			<a href="{{ url('/') }}"><img src="{{ url('assets/frontend/img/skill-varsity-logo-white.webp') }}" alt="Skillvarsity"></a>

		</div>

		<div class="th-mobile-menu">

			<ul>

				<!-- <li class="menu-item-has-children">

					<a href="{{ route('page', 'programs') }}">Programs</a>

					<ul class="sub-menu">

						@foreach($courses as $key => $value)

							<li><a href="{{ route('course', $value->slug) }}">

									{{$value->name}}</a></li>

						@endforeach

					</ul>

				</li> -->

				<li class="menu-item-has-children">
					<a href="/programs">Programs +</a>
					<ul class="sub-menu">
						<li class="menu-item-has-children">
							<a href="javascript:void(0)">Classroom</a>
							<ul class="sub-menu">
								<li><a href="/programs/bcom-finance-and-accounts">B.Com Finance & Accounts</a></li>
								<li><a href="/programs/bba-finance-marketing">BBA - Finance & Marketing</a></li>
								<li><a href="/programs/bcom-finance-taxation">B.Com – Finance & Taxation</a></li>
								<li><a href="/programs/bsc-hons-data-science">B.Sc (H) – Data Science</a></li>
								<li><a href="/programs/bba-fintech-and-ai">BBA in Fintech & AI</a></li>
								<li><a href="/programs/bba-finance-accounting">BBA – Finance & Accounting</a></li>
								<li><a href="/programs/bba-digital-marketing">BBA Digital Marketing</a></li>
							</ul>
						</li>

						<li class="menu-item-has-children">
							<a href="javascript:void(0)">Online</a>
							<ul class="sub-menu">
								<li><a href="/programs/online-bba-in-accounting-finance">Online BBA in Accounting and Finance</a></li>
								<li><a href="/programs/mba-digital-finance-accounting-analytics">Online MBA - Elective Digital Finance & Accounting Analytics</a></li>
								<li><a href="/programs/bba-accounting-analytics-financial-technology">Online BBA Accounting Analytics & Financial Technology</a></li>
							</ul>
						</li>
					</ul>
				</li>

				<li class="menu-item-has-children">
					<a href="/universities">University +</a>
					<ul class="sub-menu">
						<li class="menu-item-has-children">
							<a href="javascript:void(0)">Classroom</a>
							<ul class="sub-menu">
								<li><a href="/universities/arka-jain-university">Arka Jain University</a></li>
								<li><a href="/universities/royal-global-university">Royal Global University</a></li>
								<li><a href="/universities/sharda-university">Sharda University</a></li>
								<li><a href="/universities/snu-university">Sister Nivedita University</a></li>
								<li><a href="/universities/srinath-university">Srinath University</a></li>
								<li><a href="/universities/vihar-university">Suresh Gyan Vihar University</a></li>
								<li><a href="/universities/techno-india-university">Techno India University</a></li>
							</ul>
						</li>

						<li class="menu-item-has-children">
							<a href="javascript:void(0)">Online</a>
							<ul class="sub-menu">
								<li><a href="/universities/shobhit-university">Shobhit University</a></li>
								<li><a href="/universities/vgu-university">Vivekananda Global University</a></li>
								<li><a href="/universities/assam-down-town-university">Assam Down Town University</a></li>
							</ul>
						</li>
					</ul>
				</li>


				<!-- <li>
					<div class="nav-item-label">
						<a href="programs">Programs +</a>
					</div>

					<ul class="htmlCss-sub-menu sub-menu sub-menu-two">
						<li class="more">
							<div class="more-label">
								<a href="javascript:void(0)">Classroom</a>
							</div>
							<ul class="more-sub-menu sub-menu">
								<li><a href="/programs/bcom-finance-and-accounts">B.Com Finance & Accounts</a></li>
								<li><a href="/programs/bba-finance-marketing">BBA - Finance & Marketing</a></li>
								<li><a href="/programs/bcom-finance-taxation">B.Com – Finance & Taxation</a></li>
								<li><a href="/programs/bsc-hons-data-science">B.Sc (H) – Data Science</a></li>
								<li><a href="/programs/bba-fintech-and-ai">BBA in Fintech & AI</a></li>
								<li><a href="/programs/bba-finance-accounting">BBA – Finance & Accounting</a></li>
								<li><a href="/programs/bba-digital-marketing">BBA Digital Marketing</a></li>
							</ul>
						</li>
						<li class="more">
							<div class="more-label">
								<a href="javascript:void(0)">Online</a>
							</div>
							<ul class="more-sub-menu sub-menu">
								<li><a href="/programs/online-bba-in-accounting-finance">Online BBA in Accounting and Finance</a></li>
								<li><a href="/programs/mba-digital-finance-accounting-analytics">Online MBA - Elective Digital Finance & Accounting Analytics</a></li>
								<li><a href="/programs/bba-accounting-analytics-financial-technology">Online BBA Accounting Analytics & Financial Technology</a></li>
							</ul>
						</li> 
					</ul>
				</li>


				<li>
					<div class="nav-item-label">
						<a href="javascript:void(0)">University +</a>
					</div>
					<ul class="htmlCss-sub-menu sub-menu sub-menu-two">
						<li class="more">
							<div class="more-label">
								<a href="javascript:void(0)">Classroom</a>
							</div>
							<ul class="more-sub-menu sub-menu">
								<li><a href="https://www.skillvarsity.in/universities/arka-jain-university">Arka Jain University</a></li>
								<li><a href="https://www.skillvarsity.in/universities/royal-global-university">Royal Global University</a></li>
								<li><a href="https://www.skillvarsity.in/universities/sharda-university">Sharda University</a></li>
								<li><a href="https://www.skillvarsity.in/universities/snu-university">Sister Nivedita University</a></li>
								<li><a href="https://www.skillvarsity.in/universities/srinath-university">Srinath University</a></li>
								<li><a href="https://www.skillvarsity.in/universities/vihar-university">Suresh Gyan Vihar University</a></li>
								<li><a href="https://www.skillvarsity.in/universities/techno-india-university">Techno India University</a></li>
							</ul>
						</li>
						<li class="more">
							<div class="more-label">
								<a href="javascript:void(0)">Online</a>
							</div>
							<ul class="more-sub-menu sub-menu">
								<li><a href="https://www.skillvarsity.in/universities/shobhit-university">Shobhit University</a></li>
								<li><a href="https://www.skillvarsity.in/universities/vgu-university">Vivekananda Global University</a></li>
							</ul>
						</li> 
					</ul>
				</li> -->

				<!-- <li class="menu-item-has-children">

					<a href="{{ route('page', 'universities') }}">University</a>

					<ul class="sub-menu">

						@foreach($universities as $key => $value)

							<li><a href="{{ route('university', $value->slug) }}">

									{{$value->name}}</a></li>

						@endforeach

					</ul>

				</li> -->

				@foreach($primaryMenu as $key => $menuItem)

					<li><a href="{{ url($menuItem['url']) }}"> {{ $menuItem['name'] }} </a></li>

				@endforeach



			</ul>

		</div>

	</div>

</div>

<!--============================== Header Area ==============================-->

<header class="th-header header-layout2">

	<div class="header-top">

		<div class="container th-container4">

			<div class="row justify-content-center justify-content-lg-between align-items-center gy-2">

				<div class="col-auto d-none d-lg-block">

					<div class="header-links">

						<ul class="header-left-wrap">

							<li><a href="{{ get_theme_setting('facebook') }}"><i class="ri-facebook-fill"></i></a></li>

							<li><a href="{{ get_theme_setting('instagram') }}"><i class="ri-instagram-line"></i></a>

							</li>

							<li><a href="{{ get_theme_setting('twitter') }}"><i class="ri-twitter-x-line"></i></a></li>

						</ul>

					</div>

				</div>

				<div class="col-auto">

					<div class="header-links">

						<ul class="header-right-wrap">

							<li><i class="fa-solid fa-user"></i><a

									href="tel:{{ get_theme_setting('mobile')}}">{{ get_theme_setting('mobile')}}</a>

							</li>

							<li><i class="fas fa-comments"></i><a

									href="mailto:{{ get_theme_setting('email')}}">{{ get_theme_setting('email')}}</a>

							</li>

						</ul>

					</div>

				</div>

			</div>

		</div>

	</div>

	<div class="sticky-wrapper">

		<!-- Main Menu Area -->

		<div class="menu-area">

			<div class="container th-container4">

				<div class="row align-items-center justify-content-between">

					<div class="col-auto">

						<div class="header-logo">

							<a href="{{ url('/') }}">

								<img src="{{ url('assets/frontend/img/skill-varsity-logo-white.webp') }}" alt="Skillvarsity">

							</a>

						</div>

					</div>

					<div class="col-auto d-none d-lg-block">

						<nav class="main-menu">

							<!-- <ul class="nav-courses">

								<li class="menu-item-has-children">

									<a href="{{ route('page', 'programs') }}">All Programs</a>

									<ul class="sub-menu">

										@foreach($courses as $key => $value)

											<li>

												<a href="{{ route('course', $value->slug) }}">{{$value->name}}</a>

											</li>

										@endforeach

									</ul>

								</li>

							</ul> -->

						</nav>

					</div>

					<div class="col-auto d-none d-xl-block">

						<nav class="main-menu">
							{!! menu('primary') !!}
						</nav>

					</div>

					<div class="col-auto">

						<div class="header-right">

							<div class="header-action">

								<a href="#lead-generate-popup" class="th-btn th-icon popup-content"> Enquire Now</a>

							</div>

							<button type="button" class="th-menu-toggle d-inline-block d-xl-none"><i

									class="far fa-bars"></i></button>

						</div>

					</div>

				</div>

			</div>

		</div>

	</div>

</header>

<!--============================== Hero Area ==============================-->