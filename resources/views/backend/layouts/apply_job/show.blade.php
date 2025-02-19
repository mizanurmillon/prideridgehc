@extends('backend.app')
@section('title', 'Apply Job')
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

                    <li class="breadcrumb-item text-muted">
                        Apply Job </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="bg-white p-5">
                        <h3>Apply Job Details</h3>
                        <hr>
                        <p class="fw-bold">{{ $job_apply->job->job_name }}</p>

                        <p class="fw-bold">Cover Letter:</p>
                        <p>{{ $job_apply->cover_letter }}</p>

                        <p class="fw-bold">Resume:</p>
                        {{-- Determine the file type and display accordingly --}}
                        @php
                            $fileExtension = pathinfo($job_apply->resume, PATHINFO_EXTENSION);
                        @endphp

                        @if(in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']))
                            {{-- Display image files --}}
                            <img src="{{ asset($job_apply->resume) }}" alt="Resume" class="img-fluid">
                        @elseif(strtolower($fileExtension) === 'pdf')
                            {{-- Embed PDF files --}}
                            <embed src="{{ asset($job_apply->resume) }}" type="application/pdf" width="100%" height="500px">
                        @else
                            <p>Resume preview is not available for this file type. Please download it below.</p>
                        @endif

                        <a href="{{ asset($job_apply->resume) }}" class="btn btn-primary mt-3" download>Download CV</a>
                        <a href="{{ route('admin.job.applied_jobs') }}" class="btn btn-danger mt-3">Back</a>
                    </div>
                </div>
            </div>
        </div>

    </section>


    @push('script')

    @endpush
@endsection
