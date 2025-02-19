@extends('backend.app')

@section('title', 'Share Holders')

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

                    <li class="breadcrumb-item text-muted"> <a href="{{ route('admin.users.index') }}" class="text-muted text-hover-primary">Share Holders</a> </li>
                    <li class="breadcrumb-item text-muted"> Edit User Beneficiary </li>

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
                    <form method="POST" action="{{ route('admin.share_holders.update', $data->id) }}">
                        @csrf
                        <div class="row">
                            <div class="input-style-1 mt-4">
                                <label for="primary_beneficiary"> Primary Beneficiary:</label>
                                <input type="text" placeholder="Enter Primary Beneficiary" id="primary_beneficiary"
                                    class="form-control @error('primary_beneficiary') is-invalid @enderror" name="primary_beneficiary"
                                    value="{{ $data->primary_beneficiary ?? old('primary_beneficiary') }}" />
                                @error('primary_beneficiary')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="input-style-1 mt-4">
                                <label for="secondary_beneficiary">Secondary Beneficiary:</label>
                                <input type="text" placeholder="Enter Secondary Beneficiary" id="secondary_beneficiary"
                                    class="form-control @error('secondary_beneficiary') is-invalid @enderror" name="secondary_beneficiary"
                                    value="{{ $data->secondary_beneficiary ?? old('secondary_beneficiary') }}"/>
                                @error('secondary_beneficiary')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('admin.shareholders.index') }}" class="btn btn-danger me-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    
@endpush

