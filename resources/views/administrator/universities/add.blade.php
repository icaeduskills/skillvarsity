@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		<div class="card">
			<form class="form-horizontal" method="post" action="{{ route('admin-create-university') }}">
				@csrf
				<div class="card-body">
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
						<div class="col-md-8">
							<div class="form-group row mb-2">
								<label for="name" class="col-sm-3 text-right control-label col-form-label">Name</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="name" id="name"
										placeholder="Enter Name Here">
								</div>
							</div>

							<div class="form-group row mb-2">
								<label for="slug" class="col-sm-3 text-right control-label col-form-label">Slug</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="slug" id="slug" placeholder="Slug Here">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="description"
									class="col-sm-3 text-right control-label col-form-label">Description</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="description" id="description"
										placeholder="Enter description Here"></textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="excerpt" class="col-sm-3 text-right control-label col-form-label">Exerpt</label>
								<div class="col-sm-9">
									<textarea class="form-control" name="excerpt" id="excerpt"
										placeholder="Enter excerpt Here"></textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="facilities"
									class="col-sm-3 text-right control-label col-form-label">Facilities</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="facilities" id="facilities"
										placeholder="Enter facilities Here"></textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="highlights"
									class="col-sm-3 text-right control-label col-form-label">Highlights</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="highlights" id="highlights"
										placeholder="Enter highlights Here"></textarea>
								</div>
							</div>

							<div class="form-group row mb-2">
								<label for="courses" class="col-sm-3 text-right control-label col-form-label">Select
									Course</label>
								<div class="col-sm-9">
									<div class="course-content">
										@foreach($courses as $course)
											<p>
												<input type="checkbox" name="courses[]" value="{{$course->id}}"
													id="admin-course_{{$course->id}}">
												<ladel for="admin-course_{{$course->id}}">{{$course->name}} </label>
											</p>
										@endforeach
									</div>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="location"
									class="col-sm-3 text-right control-label col-form-label">Location</label>
								<div class="col-sm-9">
									<textarea class="form-control" name="location" id="location"
										placeholder="Enter location Here"></textarea>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group row mb-2">
								<label for="zone" class="col-sm-3 text-left control-label col-form-label">Select
									Zone</label>
								<div class="col-sm-9">
									<select name="zone" id="zone" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Select Zone</option>
										<option value="east">East</option>
										<option value="west">West</option>
										<option value="north">North</option>
										<option value="south">South</option>
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="state" class="col-sm-3 text-left control-label col-form-label">Select
									State</label>
								<div class="col-sm-9">
									<select name="state_id" id="state_id" class="select2 form-control custom-select"
										style="width: 100%; height:36px;" onChange="getCitiesByStateId(this);">
										<option value="">Select State</option>
										@foreach ($states as $value)
											<option value="{{ $value->id }}"> {{ $value->name }} </option>
										@endforeach
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="state" class="col-sm-3 text-left control-label col-form-label">Select
									City</label>
								<div class="col-sm-9">
									<select name="city_id" id="city_id" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Select City</option>
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="state" class="col-sm-3 text-left control-label col-form-label">Enable
									OTP</label>
								<div class="col-sm-9">
									<select name="enable_otp" id="enable_otp" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Enable Otp</option>
										<option value="1" selected> Yes</option>
										<option value="0"> No </option>
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="state" class="col-sm-3 text-left control-label col-form-label">Status</label>
								<div class="col-sm-9">
									<select name="status" id="status" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Update Status</option>
										<option value="1" selected> Publish</option>
										<option value="0"> Private </option>
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="state"
									class="col-sm-3 text-left control-label col-form-label">Visibility</label>
								<div class="col-sm-9">
									<select name="visibility" id="visibility" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Update Visibility</option>
										<option value="1"> Visible</option>
										<option value="0"> Invisible </option>
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="crm" class="col-sm-3 text-left control-label col-form-label">Select
									CRM</label>
								<div class="col-sm-9">
									<select name="crm" id="crm" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Select CRM</option>
										<option value="meritto">Meritto</option>
										<option value="icaunipro">IcaUniPro</option>
										<option value="skillvarsityonline">SkillVarsityOnline</option>
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="tags" class="col-md-6 text-left control-label col-form-label">Featured
									Image</label>
								<div class="col-sm-6 text-center">
									<a href="#imageBox" class="image-profile open-popup-link">
										<img src="https://dummyimage.com/150x150?text=Add%20Image" alt="">
										<input type="hidden" name="featured_image" id="featured_image" value="">
									</a>
									@if(isset($universityCourse->featured_image))
										<a href="javascript:void(0)" class="removeImage"
											style="color: #c90f0f;font-weight: 600;"> Remove Image </a>
									@endif
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="tags" class="col-md-6 text-left control-label col-form-label">Banner
									Image</label>
								<div class="col-sm-6 text-center">
									<a href="#imageBox" class="image-profile open-popup-link">
										<img src="https://dummyimage.com/150x150?text=Add%20Image" alt="">
										<input type="hidden" name="banner_image" id="banner_image" value="">
									</a>
									@if(isset($universityCourse->banner_image))
										<a href="javascript:void(0)" class="removeImage"
											style="color: #c90f0f;font-weight: 600;"> Remove Image </a>
									@endif
								</div>
							</div>

						</div>

					</div>
					<h4 class="card-title"> Search Engine Options </h4>
					<div class="row">
						<div class="col-md-8">
							<div class="form-group row mb-2">
								<label for="title" class="col-sm-3 text-right control-label col-form-label">Title</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="title" id="title"
										placeholder="Title Here">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="meta_description" class="col-sm-3 text-right control-label col-form-label">Meta
									Description</label>
								<div class="col-sm-9">
									<textarea class="form-control" name="meta_description" id="meta_description"
										placeholder="Enter Meta Description Here"></textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="schema" class="col-sm-3 text-right control-label col-form-label">Schema
									Code</label>
								<div class="col-sm-9">
									<textarea class="form-control" name="schema" id="schema"
										placeholder="Enter Schema Code"></textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="utm_campaign"
									class="col-sm-3 text-right control-label col-form-label">Campaign</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="utm_campaign" id="utm_campaign"
										placeholder="Enter Utm Campaign Here" value="Google-Organic">
								</div>
							</div>

							<div class="form-group row mb-2">
								<label for="utm_source"
									class="col-sm-3 text-right control-label col-form-label">Source</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="utm_source" id="utm_source"
										placeholder="Enter Utm Source Here" value="SEO">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="robots" class="col-sm-3 text-right control-label col-form-label">Robots
									Content</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="robots" id="robots"
										placeholder="Enter Center Pincode Here" value="index, follow">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="canonical" class="col-sm-3 text-right control-label col-form-label">Cronical
									Url</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="canonical" id="canonical"
										placeholder="Enter Canonical Url Here">
								</div>
							</div>
						</div>
						<div class="col-md-4">

						</div>
					</div>
					@include('administrator.custom-fields.form-fields', ['modelClass' => \App\Models\University::class])
				</div>
				<div class="border-top">
					<div class="card-body">
						<button type="submit" class="btn btn-primary">Submit</button>
					</div>
				</div>
			</form>
		</div>
	</div>
@endsection
@section('script')
@endsection