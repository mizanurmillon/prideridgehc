@extends('backend.app')

@section('title', 'Voting Result')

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
                    <li class="breadcrumb-item text-muted"> Voting </li>
                    <li class="breadcrumb-item active text-muted">Voting Result</li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <div class="container-fluid">
        <h2 class="text-center mb-2" style="font-size: 3rem">Voting Result</h2>
        <br>
        <div class="row">
            @foreach ($votes as $data)
            <div class="col-lg-6 mb-4">
                <div class="card p-5">
                    <div class="card-style mb-30">
                        <div class="card-body">
                            <h2 class="card-title">{{ $data->title }}</h2>
                            <hr>
                            <div class="row">
                                @foreach ($data->voteCandidates as $candidate) 
                                <div class="col-md-6 mb-4">
                                    <span class="text-black text-bold" style="font-size: 1.2rem">Candidates Name:</span> <span class="text-muted">{{ $candidate->name }}</span><br>
                                    <span class="text-black text-bold" style="font-size: 1.2rem">Total vote:</span> <span class="text-muted">{{ $candidate->votes_count }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection
@push('script')
    
@endpush
