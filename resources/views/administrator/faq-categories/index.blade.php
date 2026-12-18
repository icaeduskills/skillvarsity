@extends('administrator.layouts.admin')
@section('content')
    @if($faqCategory)
        <div class="card">
            <div class="card-body">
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
                            <form class="form-horizontal" method="post" action="{{ route('admin-create-faq-category') }}">
                                @csrf
                                <div class="mb-3 row">
                                    <label for="name" class="col-sm-3 text-right control-label col-form-label">Name</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="name" id="name" placeholder="Title Here">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="slug" class="col-sm-3 text-right control-label col-form-label">Slug</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="slug" id="slug" placeholder="Slug Here">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="excerpt"
                                        class="col-sm-3 text-right control-label col-form-label">Excerpt</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" name="excerpt" id="excerpt"
                                            placeholder="Enter Excerpt Here"></textarea>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="description"
                                        class="col-sm-3 text-right control-label col-form-label">Description</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control editor" name="description" id="description"
                                            placeholder="Enter description Here"></textarea>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="state" class="col-sm-3 text-right control-label col-form-label">Status</label>
                                    <div class="col-sm-9">
                                        <select name="status" id="status" class="select2 form-control custom-select"
                                            style="width: 100%; height:36px;">
                                            <option value="">Update Status</option>
                                            <option value="1"> Publish</option>
                                            <option value="0"> Private </option>
                                            <select>
                                    </div>
                                </div>
                                <h4 class="card-title"> Search Engine Options </h4>
                                <div class="mb-3 row">
                                    <label for="title" class="col-sm-3 text-right control-label col-form-label">Title</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="title" id="title"
                                            placeholder="Title Here">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="meta_description" class="col-sm-3 text-right control-label col-form-label">Meta
                                        Description</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" name="meta_description" id="meta_description"
                                            placeholder="Enter Meta Description Here"></textarea>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="schema" class="col-sm-3 text-right control-label col-form-label">Schema
                                        Code</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" name="schema" id="schema"
                                            placeholder="Enter Schema Code"></textarea>
                                    </div>

                                </div>
                                <div class="mb-3 row">
                                    <label for="utm_campaign"
                                        class="col-sm-3 text-right control-label col-form-label">Campaign</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="utm_campaign" id="utm_campaign"
                                            placeholder="Enter Utm Campaign Here">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="utm_source"
                                        class="col-sm-3 text-right control-label col-form-label">Source</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="utm_source" id="utm_source"
                                            placeholder="Enter Utm Source Here">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="robots" class="col-sm-3 text-right control-label col-form-label">Robots
                                        Content</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="robots" id="robots" value="index, follow"
                                            placeholder="Enter Center Pincode Here">
                                    </div>
                                </div>
                                <div class="border-top">
                                    <div class="card-body">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                        <input type="hidden" name="course_type_id" id="course_type_id" value="">
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-5">
                            <div class="table-responsive">
                                <table id="" class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Slug</th>
                                            <th>Option</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($faqCategory as $value)
                                            <tr>
                                                <td>{{ $value->name }}</td>
                                                <td>{{ $value->slug }}</td>
                                                <td>
                                                    <div class="d-inline-block text-nowrap d-flex">
                                                        @can('update')
                                                            <a href="{{ route('admin-show-faq-category', $value->uuid) }}"
                                                                class="btn btn-sm btn-icon">
                                                                <i class="bx bx-edit"></i>
                                                            </a>
                                                        @endcan
                                                        @can('delete')
                                                            <form method="post" action="{{ route('admin-delete-faq-category') }}"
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
                </div>
            </div>
        </div>
    @endif
@endsection
@section('script')
    <!-- ============================================================== -->
    <!-- CHARTS -->
@endsection