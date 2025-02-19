@extends('backend.app')

@section('title', 'Edit Communication Event')
@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush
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

                    <li class="breadcrumb-item text-muted"> <a href="{{ route('admin.communications.index') }}" class="text-muted text-hover-primary"> Communication Events </a></li>
                    <li class="breadcrumb-item text-muted"> Edit Communication Events </li>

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
                    <form method="POST" action="{{ route('admin.communications.update', $communication->id ?? '') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="title">Title:</label>
                                <input type="text" placeholder="Enter Title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" name="title"
                                    value="{{ $communication->title ?? old('title') }}" />
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="date">Date:</label>
                                <input type="text" placeholder="Enter Date" id="date"
                                    class="form-control @error('date') is-invalid @enderror" name="date"
                                    value="{{ $communication->date ?? old('date') }}" />
                                @error('date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="location">Location:</label>
                                <input type="text" placeholder="Enter location" id="location"
                                    class="form-control @error('location') is-invalid @enderror" name="location"
                                    value="{{ $communication->location ?? old('location') }}" />
                                @error('location')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="start_time">Start Time:</label>
                                <input type="text" placeholder="Enter Start Time" id="start_time"
                                    class="form-control @error('start_time') is-invalid @enderror" name="start_time"
                                    value="{{ $communication->start_time ?? old('start_time') }}" />
                                @error('start_time')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="end_time">End Time:</label>
                                <input type="text" placeholder="Enter End Time" id="end_time"
                                    class="form-control @error('end_time') is-invalid @enderror" name="end_time"
                                    value="{{ $communication->end_time ?? old('end_time') }}" />
                                @error('end_time')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="input-style-1 mt-4">
                            <label for="page_content">Description:</label>
                            <textarea placeholder="Type here..." id="page_content" name="description"
                                class="form-control @error('description') is-invalid @enderror">
                            {{ $communication->description ?? old('description') }}
                            </textarea>
                            @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>


                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('admin.communications.index') }}" class="btn btn-danger me-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        $("#date").flatpickr({
            dateFormat: "F j, Y",
        });
        $("#start_time").flatpickr({
            enableTime: true,
            noCalendar: true,
            dateFormat: "h:i K",
        })
        $("#end_time").flatpickr({
            enableTime: true,
            noCalendar: true,
            dateFormat: "h:i K",
        })
        ClassicEditor
            .create(document.querySelector('#page_content'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush

