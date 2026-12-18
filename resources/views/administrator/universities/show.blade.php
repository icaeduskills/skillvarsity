@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		<div class="card">
			<form class="form-horizontal" method="post" action="{{ route('admin-update-university') }}">
				@csrf
				@method('put')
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
										placeholder="Enter Name Here" value="{{ $university->name }}">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="slug" class="col-sm-3 text-right control-label col-form-label">Slug</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="slug" id="slug" placeholder="Slug Here"
										value="{{ $university->slug }}">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="description"
									class="col-sm-3 text-right control-label col-form-label">Description</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="description" id="description"
										placeholder="Enter description Here">{{ $university->description }}</textarea>
								</div>
							</div>

							<div class="form-group row mb-2">
								<label for="excerpt" class="col-sm-3 text-right control-label col-form-label">Exerpt</label>
								<div class="col-sm-9">
									<textarea class="form-control" name="excerpt" id="excerpt"
										placeholder="Enter excerpt Here">{{ $university->excerpt }}</textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="facilities"
									class="col-sm-3 text-right control-label col-form-label">Facilities</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="facilities" id="facilities"
										placeholder="Enter facilities Here">{{ $university->facilities }}</textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="highlights"
									class="col-sm-3 text-right control-label col-form-label">Highlights</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="highlights" id="highlights"
										placeholder="Enter Highlights Here">{{ $university->highlights }}</textarea>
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
													id="admin-course_{{$course->id}}" {{ (($university->courses != null) && in_array($course->id, $university->courses)) ? 'checked' : '' }}>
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
										placeholder="Enter location Here">{{ $university->location }}</textarea>
								</div>
							</div>
							
							<div class="form-group row mb-2">
								<label for="faq_id"
									class="col-sm-3 text-right control-label col-form-label">Faqs</label>
								<div class="col-sm-9">
									<div class="multiselect-checkbox">
										@foreach ($faqs as $faq)
											<div class="checkbox">
												<input type="checkbox" name="faqs[]" value="{{ $faq->id }}"
													@foreach ((isset($university->faqs)) ? json_decode($university->faqs) : [] as $faqValue)
														@if ($faq->id == $faqValue)
															checked="checked"
														@endif
													@endforeach>
												<label for="faqs[]">{{ $faq->name }}</label>
											</div>
										@endforeach
									</div>
								</div>
							</div>
						</div>

						<div class="col-md-4">
							<div class="form-group row mb-2">
								<label for="zone" class="col-sm-3 text-left control-label col-form-label">Select
									Zone</label>
								<div class="col-sm-9">
									<select name="zone" id="zone" class="select2 form-control custom-select"
										style="width: 100%; height:36px;" >
										<option value="">Select Zone</option>
										<option value="east" {{ ($university->zone == 'east') ? 'selected' : '' }}>East</option>
										<option value="west" {{ ($university->zone == 'west') ? 'selected' : '' }}>West</option>
										<option value="north" {{ ($university->zone == 'north') ? 'selected' : '' }}>North</option>
										<option value="south" {{ ($university->zone == 'south') ? 'selected' : '' }}>South</option>
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="state" class="col-sm-3 text-left control-label col-form-label">Select
									State</label>
								<div class="col-sm-9">
									<select name="state" id="state_id" class="select2 form-control custom-select"
										style="width: 100%; height:36px;" onChange="getCitiesByStateId(this);">
										<option value="">Select State</option>
										@foreach ($states as $value)
											<option value="{{ $value->id }}" {{ ($university->state == $value->id) ? 'selected' : '' }}> {{ $value->name }} </option>
										@endforeach
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="city" class="col-sm-3 text-left control-label col-form-label">Select
									City</label>
								<div class="col-sm-9">
									<select name="city" id="city_id" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Select City</option>
										@foreach ($cities as $value)
											<option value="{{ $value->id }}" {{ ($university->city == $value->id) ? 'selected' : '' }}> {{ $value->name }} </option>
										@endforeach
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="state" class="col-sm-3 text-left control-label col-form-label">Status</label>
								<div class="col-sm-9">
									<select name="status" id="status" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Update Status</option>
										<option value="1" {{ ($university->status == '1') ? 'selected' : '' }}> Publish</option>
										<option value="0" {{ ($university->status == '0') ? 'selected' : '' }}> Private </option>
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="state" class="col-sm-3 text-left control-label col-form-label">Visibility</label>
								<div class="col-sm-9">
									<select name="visibility" id="visibility" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Update Visibility</option>
										<option value="1" {{ ($university->visibility == '1') ? 'selected' : '' }}> Visible</option>
										<option value="0" {{ ($university->visibility == '0') ? 'selected' : '' }}> Invisible </option>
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
										<option value="meritto" {{ ($university->crm == 'meritto') ? 'selected' : '' }}>Meritto</option>
										<option value="icaunipro" {{ ($university->crm == 'icaunipro') ? 'selected' : '' }}>IcaUniPro</option>
										<option value="skillvarsityonline" {{ ($university->crm == 'skillvarsityonline') ? 'selected' : '' }}>SkillVarsityOnline</option>
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="tags" class="col-md-12 text-left control-label col-form-label">Featured
									Image</label>
								<div class="col-sm-12 text-right">
									<a href="#imageBox" class="image-profile open-popup-link" style="display:block">
										<img src="{{ (($university->featured_image !== null)) ? getSizedImage($university->featured_image) : 'https://dummyimage.com/250x250?text=Add%20Image' }}"
											alt="" style="width:50%">
										<input type="hidden" name="featured_image" id="featured_image"
											value="{{ $university->featured_image }}">
									</a>
									@if(isset($university->featured_image))
										<a href="javascript:void(0)" class="removeImage"
											style="color: #c90f0f;font-weight: 600;"> Remove Image </a>
									@endif
								</div>
							</div>
						</div>
					</div>

					<h4 class="card-title"> Search Engine Options </h4>
					<div class="row">
						<div class="col-md-7">
							<div class="form-group row mb-2">
								<label for="title" class="col-sm-3 text-right control-label col-form-label">Title</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="title" id="title" placeholder="Title Here"
										value="{{ $university->title }}">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="meta_description" class="col-sm-3 text-right control-label col-form-label">Meta
									Description</label>
								<div class="col-sm-9">
									<textarea class="form-control" name="meta_description" id="meta_description"
										placeholder="Enter Meta Description Here">{{ $university->meta_description }}</textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="schema" class="col-sm-3 text-right control-label col-form-label">Schema
									Code</label>
								<div class="col-sm-9">
									<textarea class="form-control" name="schema" id="schema"
										placeholder="Enter Schema Code">{{ $university->schema }}</textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="utm_campaign"
									class="col-sm-3 text-right control-label col-form-label">Campaign</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="utm_campaign" id="utm_campaign"
										placeholder="Enter Utm Campaign Here" value="{{ $university->utm_campaign }}">
								</div>
							</div>

							<div class="form-group row mb-2">
								<label for="utm_source"
									class="col-sm-3 text-right control-label col-form-label">Source</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="utm_source" id="utm_source"
										placeholder="Enter Utm Source Here" value="{{ $university->utm_source }}">
								</div>
							</div>

							<div class="form-group row mb-2">
								<label for="robots" class="col-sm-3 text-right control-label col-form-label">Robots
									Content</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="robots" id="robots"
										placeholder="Enter Center Pincode Here" value="{{ $university->robots }}">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="canonical" class="col-sm-3 text-right control-label col-form-label">Cronical
									Url</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="canonical" id="canonical"
										placeholder="Enter Center Pincode Here" value="{{ $university->canonical }}">
								</div>
							</div>
						</div>

					</div>
					@include('administrator.custom-fields.form-fields', ['model' => $university])
				</div>
				<div class="border-top">
					<div class="card-body">
						<button type="submit" class="btn btn-primary">Submit</button>
						<input type="hidden" name="uuid" id="uuid" value="{{ $university->uuid }}">
					</div>
				</div>
			</form>
		</div>
	</div>
@endsection
@section('script')
@endsection