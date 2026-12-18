@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($faqs)
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($faqs) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
						<div class="position-relative">
							<a href="{{ route('admin-add-faq') }}" class="btn btn-secondary add-new btn-primary" tabindex="0">
								<span>
									<i class="bx bx-plus me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Add New Record</span>
								</span>
							</a>
							<a href="{{ route('admin-trash-faqs') }}" class="btn btn-secondary add-new btn-danger" tabindex="0">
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
					<div class="table-responsive">
						<table id="" class="table">
							<thead>
								<tr>
									<th>Question</th>
									<th>Status</th>
									<th>Options</th>
								</tr>
							</thead>

							<tbody>
								@foreach ($faqs as $value)
									<tr>
										<td>{{ $value->question }}</td>
										<td>{{ $value->status }}</td>
										<td>
											<div class="d-inline-block text-nowrap d-flex">
												@can('update')
													<a href="{{ route('admin-show-faq', $value->uuid) }}" class="btn btn-sm btn-icon"><i
															class="bx bx-edit"></i></a>
												@endcan
												@can('delete')
													<form action="{{ route('admin-delete-faq') }}" method="POST"
														onsubmit="return confirm('Are you sure you want to delete this subject?')">
														@csrf
														@method('DELETE')
														<input type="hidden" name="uuid" value="{{ $value->uuid }}">
														<button type="submit" class="btn btn-sm btn-icon">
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