@extends('backend.app')

@section('title', 'Teams Edit')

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

                    <li class="breadcrumb-item text-muted"> Teams </li>
                    <li class="breadcrumb-item text-muted"> Edit Team </li>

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
                    <form method="POST" action="{{ route('admin.teams.update', $team->id) }}') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="name"> Name:</label>
                                <input type="text" placeholder="Enter name" id="name"
                                    class="form-control @error('name') is-invalid @enderror" name="name"
                                    value="{{ $team->name ?? old('name') }}" />
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="designation">Designation:</label>
                                <input type="text" placeholder="Enter designation" id="designation"
                                    class="form-control @error('designation') is-invalid @enderror" name="designation"
                                    value="{{ $team->designation ?? old('designation') }}" />
                                @error('designation')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="phone">Phone:</label>
                                <input type="text" placeholder="Enter phone" id="phone"
                                    class="form-control @error('phone') is-invalid @enderror" name="phone"
                                    value="{{ $team->phone ?? old('phone') }}" />
                                @error('phone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="email">Email:</label>
                                <input type="text" placeholder="Enter email" id="email"
                                    class="form-control @error('email') is-invalid @enderror" name="email"
                                    value="{{ $team->email ?? old('email') }}" />
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="facebook">Facebook:</label>
                                <input type="text" placeholder="Enter facebook link" id="facebook"
                                    class="form-control @error('facebook') is-invalid @enderror" name="facebook"
                                    value="{{ $team->facebook ?? old('facebook') }}" />
                                @error('facebook')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="twitter">Twitter:</label>
                                <input type="text" placeholder="Enter twitter link" id="twitter"
                                    class="form-control @error('twitter') is-invalid @enderror" name="twitter"
                                    value="{{ $team->twitter ?? old('twitter') }}" />
                                @error('twitter')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="instagram">Instagram:</label>
                                <input type="text" placeholder="Enter instagram link" id="instagram"
                                    class="form-control @error('instagram') is-invalid @enderror" name="instagram"
                                    value="{{ $team->instagram ?? old('instagram') }}" />
                                @error('instagram')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="page_content">Description:</label>
                                <textarea placeholder="Type here..." id="page_content" name="description"
                                    class="form-control @error('description') is-invalid @enderror">
                                {{ $team->description ?? old('description') }}
                                </textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="image">Image:</label>
                                <input type="file" placeholder="Enter Image" id="image"
                                    class="form-control @error('image') is-invalid @enderror dropify"
                                    name="image"
                                    data-default-file="{{ asset($team->photo ?? 'backend/images/placeholder/Psychological_Wellbeing.png') }}" />
                                @error('image')
                                    <div class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('admin.teams.index') }}" class="btn btn-danger me-2">Cancel</a>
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
            .create(document.querySelector('#page_content'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush

