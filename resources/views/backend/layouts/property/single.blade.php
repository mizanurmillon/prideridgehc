@extends('backend.app')
@section('title', 'Property')
@push('style')
    <style>
        .card {
            background-color: #f9f9f9;
            border-radius: 8px;
            border: none;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            padding: 2rem;
        }

        .card h1 {
            font-size: 2rem;
            color: #333;
        }

        .card h5 {
            font-weight: 600;
            color: #444;
        }

        .card p {
            font-size: 1rem;
            color: #666;
        }

        .row.mb-4 {
            margin-bottom: 1.5rem;
        }

        img.img-fluid {
            max-height: 200px;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        img.img-fluid:hover {
            transform: scale(1.05);
            transition: all 0.3s ease-in-out;
        }

        .mt-4 {
            margin-top: 2rem;
        }

        .btn {
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 1rem;
            }
            .row {
                margin-bottom: 1.2rem;
            }
        }
    </style>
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

                    <li class="breadcrumb-item text-muted">
                        Property </li>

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
                <div class="col-md-12">
                    <div class="card card-body shadow-lg p-4 rounded">

                        <h1 class="mb-4 text-center">Property Details</h1>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Title</h5>
                                <p>{{ $property->title }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold">Price</h5>
                                <p>{{ $property->price }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Bedrooms</h5>
                                <p>{{ $property->bedroom }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold">Bathrooms</h5>
                                <p>{{ $property->bathroom }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Area (sq ft)</h5>
                                <p>{{ $property->area }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold">Building Year</h5>
                                <p>{{ $property->building_year }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Acres</h5>
                                <p>{{ $property->acres }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold">Location</h5>
                                <p>{{ $property->location }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Cumulative Days</h5>
                                <p>{{ $property->cumulative_days }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold">Progress</h5>
                                <p>{{ $property->progress }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Property Type</h5>
                                <p>{{ $property->property_type->name }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold">Sub Property Type</h5>
                                <p>{{ $property->sub_propertie->name }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Progress Status</h5>
                                <p>{{ $property->progress_status }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold">Type</h5>
                                <p>{{ $property->type }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Estimated Completion Date</h5>
                                <p>{{ $property->estimated_complete_date }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold">Planning Date</h5>
                                <p>{{ $property->planing_date }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Construction Start Date</h5>
                                <p>{{ $property->construction_start_date }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold">Total Investment</h5>
                                <p>{{ $property->total_investment }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Target Returns</h5>
                                <p>{{ $property->target_returris }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold">Current Performance</h5>
                                <p>{{ $property->current_performance }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Job Creation</h5>
                                <p>{{ $property->job_creation }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold">Partnerships</h5>
                                <p>{{ $property->partnerships }}</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="fw-bold">Affordable Housing Units</h5>
                                <p>{{ $property->affordable_housing_units }}</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h5 class="fw-bold mb-3">Images</h5>
                            <div class="row">
                                <div class="col-md-3">
                                    <img src="{{ asset($property->thumbnail) }}" class="img-fluid rounded shadow" alt="Property Image">
                                </div>
                                @foreach($property->images as $image)
                                <div class="col-md-3">
                                    <img src="{{ asset($image->image_url) }}" class="img-fluid rounded shadow" alt="Gallery Image">
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-4">
                            <a href="{{ route('admin.property.index') }}" class="btn btn-danger btn-lg">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    @endsection
