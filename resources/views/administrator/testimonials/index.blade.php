@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($testimonials)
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
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($testimonials) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
						<div class="position-relative">
							<a href="{{ route('admin-add-testimonial') }}" class="btn btn-secondary add-new btn-primary"
								tabindex="0">
								<span>
									<i class="bx bx-plus me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Add New Testimonial</span>
								</span>
							</a>
							<a class="btn create-new btn-danger" href="{{ route('admin-trash-testimonials') }} ">
								<span>
									<span class="d-flex align-items-center gap-2">
										<i class="icon-base bx bx-trash icon-sm"></i>
										<span class="d-none d-sm-inline-block">Trash</span>
									</span>
								</span>
							</a>
						</div>
					</div>
				</div>
				<div class="card-body">
					<h5 class="card-title"> Datatable</h5>
					<div class="table-responsive">
						<table id="" class="table table-striped">
							<thead>
								<tr>
									<th>Name</th>
									<th>Comment</th>
									<th>Dasignation</th>
									<th>Status</th>
									<th>Options</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($testimonials as $value)
									<tr>
										<td>{{ $value->name }}</td>
										<td>{!! $value->comment !!}</td>
										<td>{{ $value->dasignation }}</td>
										<td>{{ ($value->status == 1) ? "Active" : "Deactivate" }}</td>
										<td>
											<div class="d-inline-block text-nowrap d-flex">
												@can('update')
													<a href="{{ route('admin-show-testimonial', $value->uuid) }}"
														class="btn btn-sm btn-icon">
														<i class="bx bx-edit"></i>
													</a>
												@endcan
												@can('delete')
													<form method="post" action="{{ route('admin-delete-testimonial') }}"
														onsubmit="return confirm('Do you really want to delete this record?')">
														@csrf
														@method('DELETE')
														<input type="hidden" name="uuid" value="{{ $value->uuid }}">
														<button class="btn btn-sm btn-icon">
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
				</div>

			</div>

		@endif

	</div>

@endsection

@section('script')

	<!-- ============================================================== -->

	<!-- CHARTS -->

@endsection