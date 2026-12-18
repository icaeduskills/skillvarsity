@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		<div class="nav-align-top mb-4">
			<ul class="nav nav-pills flex-column flex-md-row mb-3" role="tablist">
				<li class="nav-item">
					<button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
						data-bs-target="#navs-pills-general" aria-controls="navs-pills-general" aria-selected="true">
						<i class="tf-icons bx bx-home"></i> Course Details
					</button>
				</li>
				<li class="nav-item">
					<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
						data-bs-target="#navs-pills-addon" aria-controls="navs-pills-addon" aria-selected="false">
						<i class="tf-icons bx bx-book"></i> Semester
					</button>
				</li>
			</ul>
			<div class="tab-content">
				<div class="tab-pane fade show active" id="navs-pills-general" role="tabpanel">
					<!-- Course Details Form -->
					<div class="card">
						<form class="form-horizontal" method="post" action="{{ route('admin-update-course') }}">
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
											<label for="name"
												class="col-sm-3 text-right control-label col-form-label">Name</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="name" id="name"
													placeholder="Enter Name Here" value="{{ $course->name }}">
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="slug"
												class="col-sm-3 text-right control-label col-form-label">Slug</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="slug" id="slug"
													placeholder="Slug Here" value="{{ $course->slug }}">
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="description"
												class="col-sm-3 text-right control-label col-form-label">Description</label>
											<div class="col-sm-9">
												<textarea class="form-control editor" name="description" id="description"
													placeholder="Enter description Here">{{ $course->description }}</textarea>
											</div>
										</div>

										<div class="form-group row mb-2">
											<label for="excerpt"
												class="col-sm-3 text-right control-label col-form-label">Exerpt</label>
											<div class="col-sm-9">
												<textarea class="form-control editor" name="excerpt" id="excerpt"
													placeholder="Enter excerpt Here">{{ $course->excerpt }}</textarea>
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="summary"
												class="col-sm-3 text-right control-label col-form-label">Summary</label>
											<div class="col-sm-9">
												<textarea class="form-control editor" name="summary" id="summary"
													placeholder="Enter summary Here">{{ $course->summary }}</textarea>
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="course_video_title"
												class="col-sm-3 text-right control-label col-form-label">Video Title</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="course_video_title"
													id="course_video_title" placeholder="Enter Video Title Here"
													value="{{ $course->course_video_title }}">
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="course_video_link"
												class="col-sm-3 text-right control-label col-form-label">Video Link</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="course_video_link"
													id="course_video_link" placeholder="Enter Video Title Here"
													value="{{ $course->course_video_link }}">
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="duration"
												class="col-sm-3 text-right control-label col-form-label">Course
												Duration</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="duration" id="duration"
													placeholder="Enter Course Duration" value="{{ $course->duration }}">
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="number_of_enrolled"
												class="col-sm-3 text-right control-label col-form-label">No
												Of Enrolled</label>
											<div class="col-sm-9">
												<input type="number" class="form-control" name="number_of_enrolled"
													id="number_of_enrolled" placeholder="Enter No Of Module"
													value="{{ $course->number_of_enrolled }}">
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="number_of_rating"
												class="col-sm-3 text-right control-label col-form-label">No Of
												Rating</label>
											<div class="col-sm-9">
												<input type="number" class="form-control" name="number_of_rating"
													id="number_of_rating" placeholder="Enter No Of Module"
													value="{{ $course->number_of_rating }}">
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="no_of_module"
												class="col-sm-3 text-right control-label col-form-label">No Of
												Module</label>
											<div class="col-sm-9">
												<input type="number" class="form-control" name="no_of_module"
													id="no_of_module" placeholder="Enter No Of Module"
													value="{{ $course->no_of_module }}">
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="highlights"
												class="col-sm-3 text-right control-label col-form-label">Course
												highlights</label>
											<div class="col-sm-9">
												<textarea class="form-control editor" name="highlights" id="highlights"
													placeholder="Enter Highlights">{{ $course->highlights }}</textarea>
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="criteria"
												class="col-sm-3 text-right control-label col-form-label">Course
												criteria</label>
											<div class="col-sm-9">
												<textarea class="form-control editor" name="criteria" id="criteria"
													placeholder="Enter Course Criteria">{{ $course->criteria }}</textarea>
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
																@foreach ($course->faqs ?? [] as $faqCourse)
																	@if ($faq->id == $faqCourse)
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
											<label for="grp"
												class="col-sm-3 text-left control-label col-form-label">Group</label>
											<div class="col-sm-9">
												<select name="grp" id="grp" class="select2 form-control custom-select"
													style="width: 100%; height:36px;">
													<option value="">Select Group</option>
													<option value="UG" {{ $course->grp == 'UG' ? 'selected' : '' }}>UG</option>
													<option value="PG" {{ $course->grp == 'PG' ? 'selected' : '' }}>PG</option>
												<select>
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="state"
												class="col-sm-3 text-left control-label col-form-label">Status</label>
											<div class="col-sm-9">
												<select name="status" id="status" class="select2 form-control custom-select"
													style="width: 100%; height:36px;">
													<option value="">Update Status</option>
													<option value="1" selected> Publish</option>
													<option value="0"> Private </option>
													<select>
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="tags"
												class="col-md-6 text-left control-label col-form-label">Featured
												Image</label>
											<div class="col-sm-6 text-center">
												<a href="#imageBox" class="image-profile open-popup-link">
													<img src="https://dummyimage.com/150x150?text=Add%20Image" alt="">
													<input type="hidden" name="featured_image" id="featured_image" value="">
												</a>
												@if(isset($course->featured_image))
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
											<label for="title"
												class="col-sm-3 text-right control-label col-form-label">Title</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="title" id="title"
													placeholder="Title Here" value="{{ $course->title }}">
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="meta_description"
												class="col-sm-3 text-right control-label col-form-label">Meta
												Description</label>
											<div class="col-sm-9">
												<textarea class="form-control" name="meta_description" id="meta_description"
													placeholder="Enter Meta Description Here">{{ $course->meta_description }}</textarea>
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="schema"
												class="col-sm-3 text-right control-label col-form-label">Schema
												Code</label>
											<div class="col-sm-9">
												<textarea class="form-control" name="schema" id="schema"
													placeholder="Enter Schema Code">{{ $course->schema }}</textarea>
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="utm_campaign"
												class="col-sm-3 text-right control-label col-form-label">Campaign</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="utm_campaign"
													id="utm_campaign" placeholder="Enter Utm Campaign Here"
													value="{{ $course->utm_campaign }}">
											</div>
										</div>

										<div class="form-group row mb-2">
											<label for="utm_source"
												class="col-sm-3 text-right control-label col-form-label">Source</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="utm_source" id="utm_source"
													placeholder="Enter Utm Source Here" value="{{ $course->utm_source }}">
											</div>
										</div>

										<div class="form-group row mb-2">
											<label for="robots"
												class="col-sm-3 text-right control-label col-form-label">Robots
												Content</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="robots" id="robots"
													placeholder="Enter Center Pincode Here" value="{{ $course->robots }}">
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="canonical"
												class="col-sm-3 text-right control-label col-form-label">Cronical
												Url</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="canonical" id="canonical"
													placeholder="Enter Center Pincode Here"
													value="{{ $course->canonical }}">
											</div>
										</div>
									</div>

								</div>
								@include('administrator.custom-fields.form-fields', ['model' => $course])
							</div>
							<div class="border-top">
								<div class="card-body">
									<button type="submit" class="btn btn-primary">Submit</button>
									<input type="hidden" name="uuid" id="uuid" value="{{ $course->uuid }}">
								</div>
							</div>
						</form>
					</div>
				</div>
				<div class="tab-pane fade" id="navs-pills-addon" role="tabpanel">
					<div class="table-responsive">
						<table class="table">
							<thead>
								<tr>
									<th>Name</th>
									<th>Duration</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								@foreach(getSemesters($course->id) as $semester)
									<tr>
										<td>{{ $semester->name }}</td>
										<td>{{ $semester->duration }}</td>

										<td>
											<div class="d-inline-block text-nowrap d-flex">
												@can('update')
													<a href="?sem={{ $semester->uuid }}" class="btn btn-sm btn-icon edit-record">
														<i class="bx bx-edit"></i>
													</a>
												@endcan
												@can('delete')
												<form method="post" action="{{ route('admin-delete-semester') }}"
													onsubmit="return confirm('Are you sure you want to delete this semester?')">
													@csrf
													@method('delete')
													<input type="hidden" name="uuid" value="{{ $semester->uuid }}">
													<button type="submit" class="btn btn-sm btn-icon delete-record">
														<i class="bx bx-trash"></i>
													</button>
												</form>
											@endcan
											</div>
											
										</td>

									</tr>
								@endforeach
							</tbody>
						</table>
					</div>
					@if($semister == null)
						<form class="form-horizontal" method="post" action="{{ route('admin-create-semester') }}">
							@csrf
							<div class="form-group row mb-2">
								<label for="name" class="col-sm-3 text-right control-label col-form-label">Semester Name</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="name" id="name"
										placeholder="Enter Semester Name Here" value="">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="duration" class="col-sm-3 text-right control-label col-form-label">Duration</label>
								<div class="col-sm-9">
									<input type="number" class="form-control" name="duration" id="duration"
										placeholder="Enter Duration Here" value="">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="no_of_module"
								class="col-sm-3 text-right control-label col-form-label">Semesters</label>
								<div class="col-sm-9">
									<div class="course-content">
										@foreach($subjects as $subject)
											<p>
												<input type="checkbox" name="subjects[]" value="{{$subject->id}}"
													id="admin-subject_{{$subject->id}}" {{ (($course->subjects !== null) && in_array($subject->id, $course->subjects)) ? 'checked' : '' }}>
												<ladel for="admin-subject_{{$subject->id}}">{{$subject->name}}</label>
											</p>
										@endforeach
									</div>
								</div>
							</div>
							<div class="border-top">
								<div class="card-body">
									<button type="submit" class="btn btn-primary">Submit</button>
									<input type="hidden" name="course_id" id="course_id" value="{{ $course->id }}">

								</div>
							</div>
						</form>
					@else
						<form class="form-horizontal" method="post" action="{{ route('admin-update-semester') }}">
							@csrf
							@method('put')
							<div class="form-group row mb-2">
								<label for="name" class="col-sm-3 text-right control-label col-form-label">Semester Name</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="name" id="name"
										placeholder="Enter Semester Name Here" value="{{ $semister->name }}">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="duration" class="col-sm-3 text-right control-label col-form-label">Duration</label>
								<div class="col-sm-9">
									<input type="number" class="form-control" name="duration" id="duration"
										placeholder="Enter Duration Here" value="{{ $semister->duration }}">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="subjects"
								class="col-sm-3 text-right control-label col-form-label">Subjects</label>
								<div class="col-sm-9">
									<div class="course-content">
										@foreach($subjects as $subject)
											<p>
												<input type="checkbox" name="subjects[]" value="{{$subject->id}}"
													id="admin-subject_{{$subject->id}}" {{ (($semister->subjects !== null) && in_array($subject->id, json_decode($semister->subjects))) ? 'checked' : '' }}>
												<ladel for="admin-subject_{{$subject->id}}">{{$subject->name}}</ladel>
											</p>	
										@endforeach
									</div>
								</div>
							</div>
							<div class="border-top">
								<div class="card-body">
									<button type="submit" class="btn btn-primary">Submit</button>
									<input type="hidden" name="uuid" id="uuid" value="{{ $semister->uuid }}">
									<input type="hidden" name="course_id" id="course_id" value="{{ $course->id }}">

								</div>
							</div>
						</form>
					@endif
					
				</div>
			</div>
		</div>
	</div>
	</div>
@endsection
@section('script')
@endsection