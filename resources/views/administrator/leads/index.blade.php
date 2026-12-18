@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($leads)
			<div class="card">
				<form id="filterForm" method="GET" action="">
					<div
						class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom pb-2 mb-2">
						<div class="card-title mb-0 me-1">
							<h5 class="mb-0 text-primary fw-bold"><i class="bx bx-group me-1"></i> {{ $leads->total() }} Records
								found</h5>
						</div>
						<div class="search-filter d-flex flex-wrap gap-2 align-items-center">
							<div class="input-group input-group-merge" style="min-width: 250px; max-width: 350px;">
								<span class="input-group-text"><i class="bx bx-search"></i></span>
								<input type="text" name="search" class="form-control" placeholder="Quick search..."
									value="{{ request('search') }}">
							</div>
							<button type="submit" class="btn btn-primary btn-sm">
								<i class="bx bx-filter-alt me-1"></i> Apply
							</button>
							<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse"
								data-bs-target="#advancedFilters" aria-expanded="false" aria-controls="advancedFilters">
								<i class="bx bx-cog me-1"></i> Advanced
							</button>
							<a href="{{ request()->url() }}" class="btn btn-outline-danger btn-sm">
								<i class="bx bx-reset me-1"></i> Reset
							</a>
							<button type="button" onclick="exportCsv()" class="btn btn-success btn-sm">
								<i class="bx bx-download me-1"></i> Export CSV
							</button>
						</div>
					</div>
					<div class="card-body pt-2">
						@php
							$hasFilters = request()->filled('first_name') ||
								request()->filled('last_name') ||
								request()->filled('email') ||
								request()->filled('mobile') ||
								request()->filled('city') ||
								request()->filled('pincode') ||
								request()->filled('utm_source') ||
								request()->filled('utm_campaign') ||
								request()->filled('source_url') ||
								request()->filled('otp_status') ||
								request()->filled('crm_status') ||
								request()->filled('whatsapp_status') ||
								request()->filled('store_area') ||
								request()->filled('created_from') ||
								request()->filled('created_to');
						@endphp
						<div class="collapse {{ $hasFilters ? 'show' : '' }}" id="advancedFilters">
							<div class="p-3 rounded border mb-3 shadow-sm">
								<h6 class="mb-3 fw-semibold text-secondary"><i class="bx bx-slider-alt me-1"></i> Search by
									Specific Columns</h6>
								<div class="row g-3">
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">First Name</label>
										<input type="text" name="first_name" value="{{ request('first_name') }}"
											class="form-control form-control-sm" placeholder="First Name">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Last Name</label>
										<input type="text" name="last_name" value="{{ request('last_name') }}"
											class="form-control form-control-sm" placeholder="Last Name">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Email</label>
										<input type="text" name="email" value="{{ request('email') }}"
											class="form-control form-control-sm" placeholder="Email Address">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Mobile</label>
										<input type="text" name="mobile" value="{{ request('mobile') }}"
											class="form-control form-control-sm" placeholder="Mobile Number">
									</div>

									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">City</label>
										<input type="text" name="city" value="{{ request('city') }}"
											class="form-control form-control-sm" placeholder="City">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">University</label>
										<select name="university" class="form-select form-select-sm">
											<option value="">All University</option>
											@foreach ($universities as $university)
												<option value="{{ $university->name }}" {{ request('university') === $university->name ? 'selected' : '' }}>
													{{ $university->name }}
												</option>
											@endforeach
										</select>
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Source URL</label>
										<input type="text" name="source_url" value="{{ request('source_url') }}"
											class="form-control form-control-sm" placeholder="Source URL">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">UTM Source</label>
										<input type="text" name="utm_source" value="{{ request('utm_source') }}"
											class="form-control form-control-sm" placeholder="UTM Source">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">UTM Campaign</label>
										<input type="text" name="utm_campaign" value="{{ request('utm_campaign') }}"
											class="form-control form-control-sm" placeholder="UTM Campaign">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Created From</label>
										<input type="date" name="created_from" value="{{ request('created_from') }}"
											class="form-control form-control-sm">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Created To</label>
										<input type="date" name="created_to" value="{{ request('created_to') }}"
											class="form-control form-control-sm">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">CRM Status</label>
										<select name="crm_status" class="form-select form-select-sm">
											<option value="">All CRM Status</option>
											<option value="1" {{ request('crm_status') === '1' ? 'selected' : '' }}>1
												(Active/Uploaded)</option>
											<option value="0" {{ request('crm_status') === '0' ? 'selected' : '' }}>0
												(Pending/Failed)</option>
										</select>
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">OTP Status</label>
										<select name="otp_status" class="form-select form-select-sm">
											<option value="">All OTP Status</option>
											<option value="1" {{ request('otp_status') === '1' ? 'selected' : '' }}>1 (Verified)
											</option>
											<option value="0" {{ request('otp_status') === '0' ? 'selected' : '' }}>0 (Unverified)
											</option>
										</select>
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Whatsapp Status</label>
										<select name="whatsapp_status" class="form-select form-select-sm">
											<option value="">All Whatsapp Status</option>
											<option value="1" {{ request('whatsapp_status') === '1' ? 'selected' : '' }}>1 (Sent)
											</option>
											<option value="0" {{ request('whatsapp_status') === '0' ? 'selected' : '' }}>0 (Not
												Sent)</option>
										</select>
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Store Area</label>
										<select name="store_area" class="form-select form-select-sm">
											<option value="">All Store Area</option>
											<option value="1" {{ request('store_area') === '1' ? 'selected' : '' }}>1</option>
											<option value="0" {{ request('store_area') === '0' ? 'selected' : '' }}>0</option>
										</select>
									</div>
								</div>
							</div>
						</div>
						<div class="table-responsive mb-5">
							<table id="" class="table">
								<thead>
									<tr>
										<th>Name</th>
										<th>Mobile</th>
										<th>State</th>
										<th>City</th>
										<th>University</th>
										<th>Url</th>
										<th>OTP Status</th>
										<th>Crm Status</th>
										<th>Whatsapp Status</th>
										<th>Store Area</th>
										<th>Created At</th>
									</tr>
								</thead>
								<tbody>
									@foreach ($leads as $value)
										<tr>
											<td>
												<div class="d-flex justify-content-start align-items-center user-name">
													<div class="avatar-wrapper">
														<div class="avatar avatar-sm me-4">
															<span class="avatar-initial rounded-circle bg-label-primary">
																{{ strtoupper(mb_substr($value->first_name ?? '', 0, 1) . mb_substr($value->last_name ?? '', 0, 1)) }}
															</span>
														</div>
													</div>
													<div class="d-flex flex-column">
														<a href="javascript:void(0)" class="text-heading text-truncate">
															<span class="fw-medium"> {{ $value->first_name }}
																{{ $value->last_name }}</span>
														</a>
														<small>{{ $value->email }}</small>
													</div>
												</div>
											</td>
											<td>{{ $value->mobile }}</td>
											<td>{{ $value->state }}</td>
											<td>{{ $value->city }}</td>
											<td>{{ $value->university }}</td>
											<td><a href="{{ $value->source_url }}" target="_blank"
													class="text-truncate d-inline-block" style="max-width: 150px;"
													title="{{ $value->source_url }}">{{ $value->source_url }}</a></td>
											<td>{{ $value->otp_status == 1 ? 'Verified' : 'Unverified' }}</td>
											<td>{{ $value->crm_status == 1 ? 'Active' : 'Pending' }}</td>
											<td>{{ $value->whatsapp_status == 1 ? 'Sent' : 'Not Sent' }}</td>
											<td>{{ $value->store_area == 1 ? 'CRM' : 'Local' }}</td>
											<td>{{ date('Y-m-d', strtotime($value->created_at)) }}</td>
										</tr>
									@endforeach
								</tbody>
							</table>
						</div>
						<div class="pagination">
							{{ $leads->links() }}
						</div>
					</div>
				</form>
			</div>
		@endif
	</div>
@endsection
@section('script')
	<script>
		function exportCsv() {
			var form = document.getElementById('filterForm');

			var input = document.createElement('input');
			input.type = 'hidden';
			input.name = 'export';
			input.value = 'csv';
			input.id = 'export_field';
			form.appendChild(input);
			form.submit();
			setTimeout(function () {
				var el = document.getElementById('export_field');
				if (el) el.remove();
			}, 1000);
		}
	</script>
@endsection