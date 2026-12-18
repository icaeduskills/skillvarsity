@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		<div class="card">
			<form class="form-horizontal" method="post" action="{{ route('admin-update-consultant') }}">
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
						<div class="col-md-7">
							<div class="form-group row mb-2">
								<label for="code" class="col-sm-3 text-right control-label col-form-label">Code</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="code" id="code"
										placeholder="Enter Code Here" value="{{ old('code', $consultant->code) }}" required>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="name" class="col-sm-3 text-right control-label col-form-label">Name</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="name" id="name"
										placeholder="Enter Name Here" value="{{ old('name', $consultant->name) }}" required>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="email" class="col-sm-3 text-right control-label col-form-label">Email</label>
								<div class="col-sm-9">
									<input type="email" class="form-control" name="email" id="email"
										placeholder="Enter Email Here" value="{{ old('email', $consultant->email) }}"
										required>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="phone" class="col-sm-3 text-right control-label col-form-label">Phone</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="phone" id="phone"
										placeholder="Enter Phone Number Here" value="{{ old('phone', $consultant->phone) }}"
										required>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="designation"
									class="col-sm-3 text-right control-label col-form-label">Designation</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="designation" id="designation"
										placeholder="Enter Designation Here"
										value="{{ old('designation', $consultant->designation) }}" required>
								</div>
							</div>
						</div>

						<div class="col-md-5">
							<div class="form-group row mb-2">
								<label for="state" class="col-sm-3 text-right control-label col-form-label">Status</label>
								<div class="col-sm-9">
									<select name="status" id="status" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="" {{ old('status', $consultant->status) == '' ? 'selected' : '' }}>
											Update Status</option>
										<option value="1" {{ old('status', $consultant->status) == '1' ? 'selected' : '' }}>
											Publish</option>
										<option value="0" {{ old('status', $consultant->status) == '0' ? 'selected' : '' }}>
											Private </option>
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="universities" class="col-sm-3 text-right control-label col-form-label">Select
									University</label>
								<div class="col-sm-9">
									<div class="course-content">
										@foreach($allUniversity as $university)
											<p>
												<input type="checkbox" name="universities[]" value="{{$university->id}}"
													id="admin-course_{{$university->id}}" {{ (($consultant->universities != null) && in_array($university->id, json_decode($consultant->universities))) ? 'checked' : '' }}>
												<ladel for="admin-course_{{$university->id}}">{{$university->name}} </ladel>
											</p>
										@endforeach
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="border-top">
					<div class="card-body">
						<button type="submit" class="btn btn-primary">Submit</button>
						<input type="hidden" name="uuid" id="uuid" value="{{ $consultant->uuid }}">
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