@extends('backend.app')

@section('title', 'Edit Market Analysis')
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

                    <li class="breadcrumb-item text-muted"> Edit Market Analysis </li>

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
                    <h3 class="card-title">Edit Market Analysis</h3>
                    <form method="POST" action="{{ route('market.analysis.update', $marketAnalysis->id) }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="month">Date of Month:</label>
                                <select name="month" class="form-control @error('month') is-invalid @enderror" id="month">
                                    <option value="">Select Month</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ date('F', mktime(0, 0, 0, $i, 10)) }}" @if ($marketAnalysis->month == date('F', mktime(0, 0, 0, $i, 10))) selected @endif>{{ date('F', mktime(0, 0, 0, $i, 10)) }}</option>
                                    @endfor
                                </select>
                                @error('month')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="average_property_value">Average Property Value:</label>
                                <input type="text" id="average_property_value" placeholder="Enter average property value"
                                    class="form-control @error('average_property_value') is-invalid @enderror" name="average_property_value"
                                    value="{{ $marketAnalysis->average_property_value ?? old('average_property_value') }}" />
                                @error('average_property_value')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="profit">Profit:</label>
                                <input type="text" id="profit" placeholder="Enter profit"
                                    class="form-control @error('profit') is-invalid @enderror" name="profit"
                                    value="{{ $marketAnalysis->profit ?? old('profit') }}" />
                                @error('profit')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('market.analysis.index') }}" class="btn btn-danger me-2">Cancel</a>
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
        $("#month").flatpickr({
            enableTime: true,
            dateFormat: "Y-m-d",
        });
    </script>
@endpush
