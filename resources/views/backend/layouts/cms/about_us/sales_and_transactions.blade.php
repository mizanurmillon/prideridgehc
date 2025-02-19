@extends('backend.app')

@section('title', 'Sales & Transactions')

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
                    <li class="breadcrumb-item text-muted"> Sales & Transactions Update </li>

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
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card card-body">
                                <h3 class="card-title">Total Property Sales</h3>
                                <form method="POST" action="{{ route('admin.cms.about_us.sales.update') }}">
                                    @csrf
                                    <div class="input-style-1 mt-4">
                                        <label for="total_amount">Total Amount:</label>
                                        <input type="text" placeholder="Enter Total Amount" id="total_amount"
                                            class="form-control @error('total_amount') is-invalid @enderror" name="total_amount"
                                            value="{{ $total_amount->title ?? old('total_amount') }}" />
                                        @error('total_amount')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-body">
                                <h3 class="card-title">Customer Satisfaction</h3>
                                <form method="POST" action="{{ route('admin.cms.about_us.satisfaction.update') }}">
                                    @csrf
                                    <div class="input-style-1 mt-4">
                                        <label for="total_satisfaction">Total Satisfaction:</label>
                                        <input type="text" placeholder="Enter Total Satisfaction" id="total_satisfaction"
                                            class="form-control @error('total_satisfaction') is-invalid @enderror" name="total_satisfaction"
                                            value="{{ $total_satisfaction->title ?? old('total_satisfaction') }}" />
                                        @error('total_satisfaction')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-secondary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-body">
                                <h3 class="card-title">Total Property Transaction</h3>
                                <form method="POST" action="{{ route('admin.cms.about_us.total_transaction.update') }}">
                                    @csrf
                                    <div class="input-style-1 mt-4">
                                        <label for="total_transaction">Total Transaction:</label>
                                        <input type="text" placeholder="Enter Total Transaction" id="total_transaction"
                                            class="form-control @error('total_transaction') is-invalid @enderror" name="total_transaction"
                                            value="{{ $total_transaction->title ?? old('total_transaction') }}" />
                                        @error('total_transaction')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-info">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-body">
                                <h3 class="card-title">Total Price Reduce</h3>
                                <form method="POST" action="{{ route('admin.cms.about_us.total_revenue.update') }}">
                                    @csrf
                                    <div class="input-style-1 mt-4">
                                        <label for="total_revenue">Total Revenue:</label>
                                        <input type="text" placeholder="Enter Total Price" id="total_revenue"
                                            class="form-control @error('total_revenue') is-invalid @enderror" name="total_revenue"
                                            value="{{ $total_revenue->title ?? old('total_revenue') }}" />
                                        @error('total_revenue')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-warning">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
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
