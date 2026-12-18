@extends('administrator.layouts.admin')
@section('content')
    <div class="row">
        <div class="col-xl-4 col-lg-5 order-1 order-md-0">
            <!-- User Card -->
            <div class="card mb-6">
                <div class="card-body pt-12">
                    <div class="user-avatar-section">
                        <div class=" d-flex align-items-center flex-column">
                            <div class="user-info text-center">
                                <h5>{{ $user->name }}</h5>
                                <span
                                    class="badge bg-label-secondary">{{ $user->getRoleNames()->implode(', ') ?: 'No Role' }}</span>
                            </div>
                        </div>
                    </div>

                    <h5 class="pb-4 border-bottom mb-4">Details</h5>
                    <div class="info-container">
                        <ul class="list-unstyled mb-6">
                            <li class="mb-2">
                                <span class="h6">Email:</span>
                                <span>{{ $user->email }}</span>
                            </li>
                            <li class="mb-2">
                                <span class="h6">Mobile:</span>
                                <span>{{ $user->mobile }}</span>
                            </li>
                        </ul>
                        <div class="d-flex justify-content-center">
                            <a href="#" class="btn btn-primary me-4">Edit</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /User Card -->

        </div>
        <div class="col-xl-8 col-lg-7 order-0 order-md-1">
            <ul class="nav nav-pills flex-column flex-md-row mb-3" role="tablist">
                <li class="nav-item">
                    <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                        data-bs-target="#navs-pills-login" aria-controls="navs-pills-login" aria-selected="true">
                        <i class="tf-icons bx bx-home"></i> Login History
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                        data-bs-target="#navs-pills-activities" aria-controls="navs-pills-activities" aria-selected="false">
                        <i class="tf-icons bx bx-user"></i> Activities
                    </button>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="navs-pills-login" role="tabpanel">
                    <div class="card">
                        <div class="card-header d-flex flex-wrap justify-content-between gap-3">
                            <div class="card-title mb-0 me-1">
                                <h3>Login History</h3>
                            </div>
                            <div class="d-flex align-items-center">
                                <form action="{{ route('admin-view-user', base64_encode($user->email)) }}" method="GET"
                                    class="d-flex">
                                    <input type="date" name="date" class="form-control me-2" value="{{ request('date') }}">
                                    <button type="submit" class="btn btn-primary">Search</button>
                                    @if(request('date'))
                                        <a href="{{ route('admin-view-user', base64_encode($user->email)) }}"
                                            class="btn btn-secondary ms-2">Clear</a>
                                    @endif
                                </form>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive login-history">
                                <table id="" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Login Time</th>
                                            <th>Logout Time</th>
                                            <th>Duration</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($loginHistories as $key => $history)
                                            @php
                                                $durationStr = 'N/A';
                                                $diff = 0;
                                                if ($history->login_at && $history->logout_at) {
                                                    $diff = strtotime($history->logout_at) - strtotime($history->login_at);
                                                } elseif ($history->duration) {
                                                    $diff = (int) $history->duration;
                                                }

                                                if ($diff > 0) {
                                                    $hours = floor($diff / 3600);
                                                    $minutes = floor(($diff / 60) % 60);
                                                    $seconds = $diff % 60;
                                                    $durationParts = [];
                                                    if ($hours > 0)
                                                        $durationParts[] = $hours . ' hr';
                                                    if ($minutes > 0)
                                                        $durationParts[] = $minutes . ' min';
                                                    $durationParts[] = $seconds . ' sec';
                                                    $durationStr = implode(' ', $durationParts);
                                                }
                                            @endphp
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $history->login_at ? date('d M, Y h:i A', strtotime($history->login_at)) : 'N/A' }}
                                                </td>
                                                <td>{{ $history->logout_at ? date('d M, Y h:i A', strtotime($history->logout_at)) : 'N/A' }}
                                                </td>
                                                <td>{{ $durationStr }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">No login history found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show" id="navs-pills-activities" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h3>Activities</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive activity-history">
                                <table id="" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Model</th>
                                            <th>Row Id</th>
                                            <th>Action( Edit / Delete )</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($activities as $key => $activity)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $activity->model }}</td>
                                                <td>{{ $activity->row_id }}</td>
                                                <td>{{ ucfirst($activity->action) }}</td>
                                                <td>{{ date('d M, Y h:i A', strtotime($activity->created_at)) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">No activity history found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection