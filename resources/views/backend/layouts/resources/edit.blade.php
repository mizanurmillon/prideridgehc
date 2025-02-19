@extends('backend.app')

@section('title', 'Edir Resources')
@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <!--begin::Title-->
                <h1 class="text-dark fw-bold my-1 fs-2">
                    Dashboard <small class="text-muted fs-6 fw-normal ms-1"></small>
                </h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">
                            Home </a>
                    </li>
                    <li class="breadcrumb-item text-muted"> Edit resources </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-body mb-4">
                    <form method="POST" action="{{ route('admin.resources.update', $resource->id) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="title">Title:</label>
                                <input type="text" placeholder="Enter Title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" name="title"
                                    value="{{ $resource->title ?? old('title') }}" />
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="date">Resources Category:</label>
                                <select name="resources_categories_id" class="form-control @error('resources_categories_id') is-invalid @enderror " id="resources_categories_id">
                                    <option value="">Select Resources Category</option>
                                    @foreach ($resources_categories as $resource_category)
                                        <option value="{{ $resource_category->id }}" @selected($resource->resources_categories_id == $resource_category->id) >{{ $resource_category->name }}</option>
                                    @endforeach

                                </select>
                                @error('resources_categories_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="url">File:</label>
                                <input type="file" id="url"
                                    class="form-control @error('url') is-invalid @enderror" name="url" accept=".pdf,.doc,.docx,.xls,.xlsx" />
                                    <a href="{{ asset($resource->url ?? old('url')) }}" download>{{ $resource->url ?? old('url') }}</a>
                                @error('url')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="input-style-1 mt-4">
                            <label for="description">Description:</label>
                            <textarea placeholder="Type here..." id="description" name="description"
                                class="form-control @error('description') is-invalid @enderror">
                            {{ $resource->description ?? old('description') }}
                            </textarea>
                            @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>


                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('admin.resources.index') }}" class="btn btn-danger me-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        ClassicEditor
            .create(document.querySelector('#description'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush

