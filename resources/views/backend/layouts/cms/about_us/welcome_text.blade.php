@extends('backend.app')

@section('title', 'Create About Us Welcome Text')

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

                    <li class="breadcrumb-item text-muted"> CMS </li>
                    <li class="breadcrumb-item text-muted"> About Us Welcome Text </li>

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
                <div class="card-style mb-4">
                    <div class="card card-body">
                        <h3 class="card-title">About Us Welcome Text</h3>
                        <form method="POST" action="{{ route('admin.cms.about_us.welcome_text.update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-style-1 mt-4">
                                        <label for="page_title">Title:</label>
                                        <input type="text" placeholder="Enter Title" id="page_title"
                                            class="form-control @error('page_title') is-invalid @enderror" name="page_title"
                                            value="{{ $about_us_welcome_text->title ?? old('page_title') }}" />
                                        @error('page_title')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="input-style-1 mt-4">
                                        <label for="page_content">Content:</label>
                                        <textarea placeholder="Type here..." id="page_content" name="page_content"
                                            class="form-control @error('page_content') is-invalid @enderror">
                                        {{ $about_us_welcome_text->description ?? old('description') }}
                                    </textarea>
                                        @error('page_content')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-style-1 mt-4">
                                        <label for="image_url">Image:</label>
                                        <input type="file" placeholder="Enter Image" id="image_url"
                                            class="form-control @error('image_url') is-invalid @enderror dropify"
                                            name="image_url"
                                            data-default-file="{{ asset($about_us_welcome_text->image_url ?? '/backend/images/placeholder/Psychological_Wellbeing.png') }}" />
                                        @error('image_url')
                                            <div class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-danger me-2">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        ClassicEditor
            .create(document.querySelector('#page_content'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush
