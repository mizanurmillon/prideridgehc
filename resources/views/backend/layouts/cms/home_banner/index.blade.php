@extends('backend.app')

@section('title', 'Create Home Banner')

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
                    <li class="breadcrumb-item text-muted"> Home Banner </li>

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
                        <form method="POST" action="{{ route('admin.cms.home_banner.store') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-style-1 mt-4">
                                        <label for="page_title">Title:</label>
                                        <input type="text" placeholder="Enter Title" id="page_title"
                                            class="form-control @error('page_title') is-invalid @enderror" name="page_title"
                                            value="{{ $home_banner->title ?? old('page_title') }}" />
                                        @error('page_title')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="input-style-1 mt-4">
                                        <label for="page_content">Content:</label>
                                        <textarea name="page_content" class="form-control @error('page_content') is-invalid @enderror" placeholder="Type here..." id="page_content" cols="30" rows="8">{{ $home_banner->description ?? old('description') }}</textarea>
                                        @error('page_content')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-style-1 mt-4">
                                        <label for="button_text">Button Text:</label>
                                        <input type="text" placeholder="Enter button text" id="button_text"
                                            class="form-control @error('button_text') is-invalid @enderror"
                                            name="button_text"
                                            value="{{ $home_banner->button_text ?? old('button_text') }}" />
                                        @error('button_text')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="input-style-1 mt-4">
                                        <label for="button_link">Button Link:</label>
                                        <input type="text" placeholder="Enter button link" id="button_link"
                                            class="form-control @error('button_link') is-invalid @enderror"
                                            name="button_link"
                                            value="{{ $home_banner->button_link ?? old('button_link') }}" />
                                        @error('button_link')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="input-style-1 mt-4">
                                        <label for="button_text_one">Secend Button Text:</label>
                                        <input type="text" placeholder="Enter Secend Button Text" id="button_text_one"
                                            class="form-control @error('button_text_one') is-invalid @enderror"
                                            name="button_text_one"
                                            value="{{ $home_banner->button_text_one ?? old('button_text_one') }}" />
                                        @error('button_text_one')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="input-style-1 mt-4">
                                        <label for="button_link_one">Secend Button Link:</label>
                                        <input type="text" placeholder="Enter Secend Button Link" id="button_link_one"
                                            class="form-control @error('button_link_one') is-invalid @enderror"
                                            name="button_link_one"
                                            value="{{ $home_banner->button_link_one ?? old('button_link_one') }}" />
                                        @error('button_link_one')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="input-style-1 mt-4">
                                <label for="background_image">Background Image:</label>
                                <input type="file" placeholder="Enter Image" id="background_image"
                                    class="form-control @error('background_image') is-invalid @enderror dropify"
                                    name="background_image"
                                    data-default-file="{{ asset($home_banner->background_image ?? 'backend/images/placeholder/Psychological_Wellbeing.png') }}" />
                                @error('background_image')
                                    <div class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @enderror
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
    
@endpush
