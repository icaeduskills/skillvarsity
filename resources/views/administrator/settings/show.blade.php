@extends('administrator.layouts.admin')
@section('content')
	<div class="row">
		<div class="col-md-12">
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
				<div class="alert alert-success" role="alert">{{ session()->get('message') }}</div>
			@endif
			<form id="formAccountSettings" method="POST" action="{{ route('admin-save-settings') }}"
				enctype="multipart/form-data">
				@csrf
				<div class="nav-align-top mb-4">
					<ul class="nav nav-pills flex-column flex-md-row mb-3" role="tablist">
						<li class="nav-item">
							<button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
								data-bs-target="#navs-pills-justified-home" aria-controls="navs-pills-justified-home"
								aria-selected="true">
								<i class="tf-icons bx bx-home"></i> General Settings
							</button>
						</li>
						<li class="nav-item">
							<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
								data-bs-target="#navs-pills-justified-profile" aria-controls="navs-pills-justified-profile"
								aria-selected="false">
								<i class="tf-icons bx bx-user"></i> Contact Settings
							</button>
						</li>
						<li class="nav-item">
							<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
								data-bs-target="#navs-pills-justified-utm" aria-controls="navs-pills-justified-utm"
								aria-selected="false">
								<i class="tf-icons bx bx-message-square"></i> Utm Settings
							</button>
						</li>
						<li class="nav-item">
							<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
								data-bs-target="#navs-pills-justified-social-media"
								aria-controls="navs-pills-justified-social-media" aria-selected="false">
								<i class="tf-icons bx bx-message-square"></i> Social Settings
							</button>
						</li>
						<li class="nav-item">
							<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
								data-bs-target="#navs-pills-justified-faq" aria-controls="navs-pills-justified-faq"
								aria-selected="false">
								<i class="tf-icons bx bx-help-circle"></i> FAQ Settings
							</button>
						</li>
						<li class="nav-item">
							<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
								data-bs-target="#navs-pills-auth" aria-controls="navs-pills-auth"
								aria-selected="false">
								<i class="tf-icons bx bx-home"></i> Auth Settings
							</button>
						</li>
					</ul>
					<div class="tab-content">
						<div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">
							<h5 class="card-header">General</h5>							
							<div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<div class="row">
											<div class="mb-3 col-12">
												<label for="enable_otp" class="form-label">Enable Otp</label>
												<select id="enable_otp" name="enable_otp" class="select2 form-select">
													<option value="">Enable Otp</option>
													<option value="1" {{ (isset($settings["enable_otp"]) && $settings["enable_otp"] == "1") ? "selected" : "" }}> Yes</option>
													<option value="0" {{ (isset($settings["enable_otp"]) && $settings["enable_otp"] == "0") ? "selected" : "" }}> No </option>
												</select>
											</div>
											<div class="mb-3 col-12">
												<label for="firstName" class="form-label">Razorpay Key</label>
												<input class="form-control" type="text" name="razorpay_key"
													id="razorpay_key"
													value="{{ (isset($settings['razorpay_key'])) ? $settings['razorpay_key'] : '' }}"
													autofocus />
											</div>
											<div class="mb-3 col-12">
												<label for="razorpay_secret" class="form-label">Razorpay Secret</label>
												<input class="form-control" type="text" name="razorpay_secret"
													id="razorpay_secret"
													value="{{ (isset($settings['razorpay_secret'])) ? $settings['razorpay_secret'] : '' }}"
													autofocus />
											</div>

											<div class="mb-3 col-12">
												<label for="footer_about" class="form-label">Footer About</label>
												<textarea class="form-control" name="footer_about" id="footer_about"
													autofocus>{{ (isset($settings['footer_description'])) ? $settings['footer_about'] : '' }}</textarea>
											</div>
											<div class="mb-3 col-12">
												<label for="footer_description" class="form-label">Footer
													Description</label>
												<textarea class="form-control editor" name="footer_description"
													id="footer_description"
													autofocus>{{ (isset($settings['footer_description'])) ? $settings['footer_description'] : '' }}</textarea>
											</div>
											<div class="mb-3 col-12">
												<label for="copyright" class="form-label">Copyright</label>
												<textarea class="form-control" name="copyright" id="copyright"
													autofocus>{{ (isset($settings['copyright'])) ? $settings['copyright'] : '' }}</textarea>
											</div>

										</div>
									</div>
								</div>
							</div>
							<!-- /Account -->
						</div>
						<div class="tab-pane fade" id="navs-pills-justified-profile" role="tabpanel">
							<h5 class="card-header">Contact Information</h5>
							<div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<div class="row">
											<div class="mb-3 col-md-12">
												<label for="firstName" class="form-label">Mobile Number</label>
												<input class="form-control" type="text" name="mobile" id="mobile"
													value="{{ (isset($settings['mobile'])) ? $settings['mobile'] : '' }}"
													autofocus />
											</div>
											<div class="mb-3 col-md-12">
												<label for="firstName" class="form-label">Email Address</label>
												<input class="form-control" type="text" name="email" id="email"
													value="{{ (isset($settings['email'])) ? $settings['email'] : '' }}"
													autofocus />
											</div>
											<div class="mb-3 col-md-12">
												<label for="firstName" class="form-label">Whatsapp Number</label>
												<input class="form-control" type="text" name="whatsapp" id="whatsapp"
													value="{{ (isset($settings['whatsapp'])) ? $settings['whatsapp'] : '' }}"
													autofocus />
											</div>
											<div class="mb-3 col-md-12">
												<label for="address" class="form-label">HO Address</label>
												<textarea class="form-control" name="address" id="address"
													autofocus>{{ (isset($settings['address'])) ? $settings['address'] : '' }}</textarea>
											</div>
											<div class="mb-3 col-md-12">
												<label for="gmap" class="form-label">Google Map</label>
												<textarea class="form-control" name="gmap" id="gmap"
													autofocus>{{ (isset($settings['gmap'])) ? $settings['gmap'] : '' }}</textarea>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="navs-pills-justified-utm" role="tabpanel">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<div class="row">
											<div class="mb-3 col-md-12">
												<label for="firstName" class="form-label">UTM Campaign</label>
												<input class="form-control" type="text" name="utm_campaign"
													id="utm_campaign" placeholder="Enter UTM Campaign Here"
													value="{{ (isset($settings['utm_campaign'])) ? $settings['utm_campaign'] : '' }}"
													autofocus />
											</div>
											<div class="mb-3 col-md-12">
												<label for="firstName" class="form-label">Utm Source</label>
												<input class="form-control" type="text" name="utm_source" id="utm_source"
													placeholder="Enter Twitter Link Here"
													value="{{ (isset($settings['utm_source'])) ? $settings['utm_source'] : '' }}"
													autofocus />
											</div>
											<div class="mb-3 col-md-12">
												<label for="firstName" class="form-label">Communication Medium</label>
												<input class="form-control" type="text" name="lead_type" id="lead_type"
													placeholder="Enter Communication Medium Here"
													value="{{ (isset($settings['lead_type'])) ? $settings['lead_type'] : '' }}"
													autofocus />
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="navs-pills-justified-social-media" role="tabpanel">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<div class="row">
											<div class="mb-3 col-md-12">
												<label for="firstName" class="form-label">Facebook</label>
												<input class="form-control" type="text" name="facebook" id="facebook"
													placeholder="Enter Facebook Link Here"
													value="{{ (isset($settings['facebook'])) ? $settings['facebook'] : '' }}"
													autofocus />
											</div>
											<div class="mb-3 col-md-12">
												<label for="firstName" class="form-label">Instagram</label>
												<input class="form-control" type="text" name="instagram" id="instagram"
													placeholder="Enter Instagram Link Here"
													value="{{ (isset($settings['instagram'])) ? $settings['instagram'] : '' }}"
													autofocus />
											</div>
											<div class="mb-3 col-md-12">
												<label for="firstName" class="form-label">Twitter</label>
												<input class="form-control" type="text" name="twitter" id="twitter"
													placeholder="Enter Twitter Link Here"
													value="{{ (isset($settings['twitter'])) ? $settings['twitter'] : '' }}"
													autofocus />
											</div>
											<div class="mb-3 col-md-12">
												<label for="firstName" class="form-label">LinkedIn</label>
												<input class="form-control" type="text" name="linkedin" id="linkedin"
													placeholder="Enter Linkedin Link Here"
													value="{{ (isset($settings['linkedin'])) ? $settings['linkedin'] : '' }}"
													autofocus />
											</div>
											<div class="mb-3 col-md-12">
												<label for="firstName" class="form-label">Youtube</label>
												<input class="form-control" type="text" name="youtube" id="youtube"
													placeholder="Enter YouTube Link Here"
													value="{{ (isset($settings['youtube'])) ? $settings['youtube'] : '' }}"
													autofocus />
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="navs-pills-justified-faq" role="tabpanel">
							<div class="col-md-6">
								<div class="row">
									<div class="mb-3 col-md-12">
										<label for="firstName" class="form-label">FAQ</label>
										<div class="multiselect-checkbox">
											@foreach (getFaqCategories() as $faq)
												<div class="checkbox">
													<input type="checkbox" name="faqs[]" value="{{ $faq->id }}"
														@if (isset($settings['faqs']))
															@foreach (json_decode($settings['faqs']) as $faqContent)
																@if ($faq->id == $faqContent)
																	checked = "checked";
																@endif
															@endforeach
														@endif>
													<label for="faqs[]">{{ $faq->name }}</label>
												</div>
											@endforeach
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="navs-pills-auth" role="tabpanel">
							<div class="card-body">
								<div class="mb-3 col-12">
									<label for="brevo_key" class="form-label">Google Client Id</label>
									<input class="form-control" type="text" name="google_client_id" id="google_client_id"
										value="{{ (isset($settings['google_client_id'])) ? $settings['google_client_id'] : '' }}"
										autofocus />
								</div>
								<div class="mb-3 col-12">
									<label for="brevo_key" class="form-label">Google Client Secret</label>
									<input class="form-control" type="text" name="google_client_secret" id="google_client_secret"
										value="{{ (isset($settings['google_client_secret'])) ? $settings['google_client_secret'] : '' }}"
										autofocus />
								</div>
							</div>
						</div>
					</div>
					<div class="mt-2">
						<button type="submit" class="btn btn-primary me-2">Save changes</button>
						<button type="reset" class="btn btn-outline-secondary">Cancel</button>
					</div>
				</div>
			</form>
		</div>
	</div>
@endsection

@section('script')

	<!-- ============================================================== -->

	<!-- CHARTS -->

@endsection