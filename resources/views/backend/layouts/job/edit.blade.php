@extends('backend.app')

@section('title', 'Job Post')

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

                    <li class="breadcrumb-item text-muted"> Job Post </li>
                    <li class="breadcrumb-item text-muted"> Edit Job Post </li>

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
                    <form method="POST" action="{{ route('admin.jobs.update', $data->id) }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="job_name">Job Name:</label>
                                <input type="text" placeholder="Enter job name" id="job_name"
                                    class="form-control @error('job_name') is-invalid @enderror" name="job_name"
                                    value="{{ $data->job_name ?? old('job_name') }}" />
                                @error('job_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="job_type">Job Type:</label>
                                <select name="job_type" class="form-control @error ('job_type') is-invalid @enderror" id="job_type">
                                    <option value="">Select Job Type</option>
                                    <option value="Full Time" @selected($data->work_type == 'Full Time') >Full Time</option>
                                    <option value="Part Time" @selected($data->work_type == 'Part Time') >Part Time</option>
                                    <option value="Permanent" @selected($data->work_type == 'Permanent')>Permanent</option>
                                    <option value="Internship" @selected($data->work_type == 'Internship')>Internship</option>
                                    <option value="Remote" @selected($data->work_type == 'Remote')>Remote</option>
                                    <option value="Contract" @selected($data->work_type == 'Contract')>Contract</option>
                                    <option value="Temporary" @selected($data->work_type == 'Temporary') >Temporary</option>
                                    <option value="Volunteer" @selected($data->work_type == 'Volunteer') >Volunteer</option>
                                    <option value="Freelance" @selected($data->work_type == 'Freelance') >Freelance</option>
                                    <option value="Other" @selected($data->work_type == 'Other') >Other</option>
                                </select>
                                @error('job_type')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="work_hour">Working Hours:</label>
                                <input type="text" placeholder="Enter work hour" id="work_hour"
                                    class="form-control @error('work_hour') is-invalid @enderror" name="work_hour"
                                    value="{{ $data->work_hour ?? old('work_hour') }}" />
                                @error('work_hour')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="location">Location:</label>
                                <input type="text" placeholder="Enter location" id="location"
                                    class="form-control @error('location') is-invalid @enderror" name="location"
                                    value="{{ $data->location ?? old('location') }}" />
                                @error('location')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="input-style-1 mt-4">
                            <label for="page_content">Job Description & Details:</label>
                            <textarea placeholder="Type here..." id="page_content" name="description"
                                class="form-control @error('description') is-invalid @enderror">
                            {{ $data->description ?? old('description') }}
                            </textarea>
                            @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>


                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('admin.jobs.index') }}" class="btn btn-danger me-2">Cancel</a>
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

