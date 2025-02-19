@extends('backend.app')
@section('title', 'Property')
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
                    <div class="card card-body">
                        <h1 class="mb-4">Edit Property</h1>
                        <form action="{{ route('admin.property.update', $property->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Title and Price -->
                            <div class="row">
                                <div class="mt-4 col-md-6">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" placeholder="Enter Title" value="{{ old('title', $property->title) }}">
                                    @error('title')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-6">
                                    <label for="price" class="form-label">Price</label>
                                    <input type="text" name="price" id="price" class="form-control @error('price') is-invalid @enderror" placeholder="Enter Price" value="{{ old('price', $property->price) }}">
                                    @error('price')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mt-4">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" placeholder="Enter Description" rows="7">{{ old('description', $property->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Bedrooms, Bathrooms, and Area -->
                            <div class="row">
                                <div class="mt-4 col-md-4">
                                    <label for="bedroom" class="form-label">Bedrooms</label>
                                    <input type="number" name="bedroom" id="bedroom" class="form-control @error('bedroom') is-invalid @enderror" placeholder="Enter Number of Bedrooms" value="{{ old('bedroom', $property->bedroom) }}">
                                    @error('bedroom')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-4">
                                    <label for="bathroom" class="form-label">Bathrooms</label>
                                    <input type="number" name="bathroom" id="bathroom" class="form-control @error('bathroom') is-invalid @enderror" placeholder="Enter Number of Bathrooms" value="{{ old('bathroom', $property->bathroom) }}">
                                    @error('bathroom')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-4">
                                    <label for="area" class="form-label">Area (in sq ft)</label>
                                    <input type="text" name="area" id="area" class="form-control @error('area') is-invalid @enderror" placeholder="Enter Area" value="{{ old('area', $property->area) }}">
                                    @error('area')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Building Year, Acres, Location -->
                            <div class="row">
                                <div class="mt-4 col-md-4">
                                    <label for="building_year" class="form-label">Building Year</label>
                                    <input type="text" name="building_year" id="building_year" class="form-control @error('building_year') is-invalid @enderror" placeholder="Enter Building Year" value="{{ old('building_year', $property->building_year) }}">
                                    @error('building_year')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-4">
                                    <label for="acres" class="form-label">Acres</label>
                                    <input type="text" name="acres" id="acres" class="form-control @error('acres') is-invalid @enderror" placeholder="Enter Acres" value="{{ old('acres', $property->acres) }}">
                                    @error('acres')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-4">
                                    <label for="location" class="form-label">Location</label>
                                    <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" placeholder="Enter Location" value="{{ old('location', $property->location) }}">
                                    @error('location')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Progress, Status, and Property Type -->
                            <div class="row">
                                <div class="mt-4 col-md-6">
                                    <label for="cumulative_days" class="form-label">Cumulative Days</label>
                                    <input type="text" name="cumulative_days" id="cumulative_days" class="form-control @error('cumulative_days') is-invalid @enderror" placeholder="Enter Cumulative Days" value="{{ old('cumulative_days', $property->cumulative_days) }}">
                                    @error('cumulative_days')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-6">
                                    <label for="progress" class="form-label">Progress</label>
                                    <input type="text" name="progress" id="progress" class="form-control @error('progress') is-invalid @enderror" placeholder="Enter Progress" value="{{ old('progress', $property->progress) }}">
                                    @error('progress')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12 mt-4">
                                <label for="image">Image</label>
                                <input type="file" id="image" class="dropify form-control @error('image') is-invalid @enderror" name="image" data-default-file="{{ asset($property->thumbnail ? $property->thumbnail :'backend/images/placeholder/image_placeholder.png') }}" />
                            </div>
                            <div>
                                @error('image')
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="mt-4 col-md-6">
                                    <label for="property_type_id" class="form-label">Property Type</label>
                                    <select name="property_type_id" id="property_type_id" class="form-control @error('property_type_id') is-invalid @enderror">
                                        <option value="">Select Property Type</option>
                                        @foreach ($propertyTypes as $item)
                                            <option value="{{ $item->id }}" @if($item->id == $property->property_type_id) selected @endif>{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('property_type_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-6">
                                    <label for="sub_property_id" class="form-label">Sub Property Type</label>
                                    <select name="sub_property_id" id="sub_property_id" class="form-control @error('sub_property_id') is-invalid @enderror">
                                        <option value="">Select Sub Property Type</option>
                                        @foreach ($subProperties as $item)
                                            <option value="{{ $item->id }}" @if($item->id == $property->sub_property_id) selected @endif>{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('sub_property_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Date Fields: Estimated Completion, Planning, Construction Start -->

                            <div class="row">
                                <div class="mt-4 col-md-6">
                                    <label for="progress_status" class="form-label">Progress Status</label>
                                    <select name="progress_status" id="progress_status" class="form-control @error('progress_status') is-invalid @enderror">
                                        <option value="In Progress" @if(old('progress_status', $property->progress_status) == 'In Progress') selected @endif>In Progress</option>
                                        <option value="Pending" @if(old('progress_status', $property->progress_status) == 'Pending') selected @endif>Pending</option>
                                        <option value="Complete" @if(old('progress_status', $property->progress_status) == 'Complete') selected @endif>Complete</option>
                                        <option value="Cancel" @if(old('progress_status', $property->progress_status) == 'Cancel') selected @endif>Cancel</option>
                                    </select>
                                    @error('progress_status')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-6">
                                    <label for="type" class="form-label">Type</label>
                                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror">
                                        <option value="buy" @if(old('type', $property->type) == 'buy') selected @endif>Buy</option>
                                        <option value="rent" @if(old('type', $property->type) == 'rent') selected @endif>Rent</option>
                                    </select>
                                    @error('type')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="mt-4 col-md-4">
                                    <label for="estimated_complete_date" class="form-label">Estimated Completion Date</label>
                                    <input type="date" name="estimated_complete_date" id="estimated_complete_date" class="form-control @error('estimated_complete_date') is-invalid @enderror" value="{{ old('estimated_complete_date', date('Y-m-d', strtotime($property->estimated_complete_date))) }}">
                                    @error('estimated_complete_date')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-4">
                                    <label for="planing_date" class="form-label">Planning Date</label>
                                    <input type="date" name="planing_date" id="planing_date" class="form-control @error('planing_date') is-invalid @enderror"
                                           value="{{ old('planing_date', date('Y-m-d', strtotime($property->planing_date))) }}">
                                    @error('planing_date')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-4">
                                    <label for="construction_start_date" class="form-label">Construction Start Date</label>
                                    <input type="date" name="construction_start_date" id="construction_start_date" class="form-control @error('construction_start_date') is-invalid @enderror" value="{{ old('construction_start_date', date('Y-m-d', strtotime($property->construction_start_date))) }}">
                                    @error('construction_start_date')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Financial Information: Total Investment, Target Returns, Current Performance -->
                            <div class="row">
                                <div class="mt-4 col-md-4">
                                    <label for="total_investment" class="form-label">Total Investment</label>
                                    <input type="text" name="total_investment" id="total_investment" class="form-control @error('total_investment') is-invalid @enderror" placeholder="Enter Total Investment" value="{{ old('total_investment', $property->total_investment) }}">
                                    @error('total_investment')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-4">
                                    <label for="target_returris" class="form-label">Target Returns</label>
                                    <input type="text" name="target_returris" id="target_returris" class="form-control @error('target_returris') is-invalid @enderror" placeholder="Enter Target Returns" value="{{ old('target_returris', $property->target_returris) }}">
                                    @error('target_returris')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-4">
                                    <label for="current_performance" class="form-label">Current Performance</label>
                                    <input type="text" name="current_performance" id="current_performance" class="form-control @error('current_performance') is-invalid @enderror" placeholder="Enter Current Performance" value="{{ old('current_performance', $property->current_performance) }}">
                                    @error('current_performance')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Job Creation, Partnerships, Affordable Housing -->
                            <div class="row">
                                <div class="mt-4 col-md-4">
                                    <label for="job_creation" class="form-label">Job Creation</label>
                                    <input type="text" name="job_creation" id="job_creation" class="form-control @error('job_creation') is-invalid @enderror" placeholder="Enter Job Creation" value="{{ old('job_creation', $property->job_creation) }}">
                                    @error('job_creation')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-4">
                                    <label for="partnerships" class="form-label">Partnerships</label>
                                    <input type="text" name="partnerships" id="partnerships" class="form-control @error('partnerships') is-invalid @enderror" placeholder="Enter Partnerships" value="{{ old('partnerships', $property->partnerships) }}">
                                    @error('partnerships')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-4 col-md-4">
                                    <label for="affordable_housing" class="form-label">Affordable Housing</label>
                                    <input type="text" name="affordable_housing" id="affordable_housing" class="form-control @error('affordable_housing') is-invalid @enderror" placeholder="Enter Affordable Housing" value="{{ old('affordable_housing', $property->affordable_housing_units) }}">
                                    @error('affordable_housing')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row gallery-images mt-4">
                                <div class="flex items-center justify-between gap-5">
                                    <label for="gallery_images" class="form-lable">More Images</label>
                                    <button type="button" id="add-gallery-image" class="btn btn-danger btn-sm"
                                        style="float: right">
                                        Add image
                                    </button>
                                </div>
                                <div class="row" id="gallery-images-section">
                                    @if (!empty($property->images) && count($property->images) > 0)
                                        @foreach ($property->images as $index => $image)
                                            <div class="col-lg-4 flex justify-center items-center border single-gallery-image position-relative mb-4 mr-2"
                                                style="height: 250px;" id="single-image">
                                                <!-- Delete Button -->
                                                <div class="position-absolute top-0 end-0 px-2 py-1 rounded-full">
                                                    <button type="button"
                                                        onclick="showDeleteConfirm({{ $image->id }}, this, 'image', '{{ $image->image_url }}')"
                                                        class="p-1 bg-danger text-white position-absolute"
                                                        style="top: 0; right: -2px; z-index: 999; border-radius: 50%; border: 0;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                            fill="none" stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" width="24" height="24"
                                                            stroke-width="2">
                                                            <path d="M18 6l-12 12"></path>
                                                            <path d="M6 6l12 12"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                                <!-- Gallery Image -->
                                                <img class="object-cover" style="width: 100%; height: 100%;"
                                                    src="{{ asset($image->image_url) }}" alt="gallery image">
                                            </div>
                                        @endforeach
                                    @endif

                                    <div class="col-lg-4 single-gallery-image mb-2">
                                        <input type="file" name="gallery_images[0]" id="gallery_0"
                                            class="dropify @error('gallery_images') is-invalid @enderror"
                                            data-default-file="{{ asset('backend/images/placeholder/image_placeholder.png') }}" />
                                        @error('gallery_images')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="lat" id="lat" value="{{ $property->latitude }}">
                            <input type="hidden" name="long" id="long" value="{{ $property->longitude }}">

                            <!-- Submit Button -->
                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.property.index') }}" class="btn btn-danger btn-lg">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    RKB
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
    </section>

    @endsection

    @push('script')
    <script>
        ClassicEditor
            .create(document.querySelector('#page_content'))
            .catch(error => {
                console.error(error);
            });

        //add gallery image
        let imageSectionCount = 0
        $('#add-gallery-image').click(function() {
            imageSectionCount++
            $('#gallery-images-section').append(`<div class="col-lg-4 position-relative single-gallery-image mb-2">
            <button type="button" class="remove-gallery-section p-1 bg-danger text-white position-absolute" style="top: 0; right: -2px; z-index: 999; border-radius: 50%; border: 0">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" stroke-width="2"> <path d="M18 6l-12 12"></path> <path d="M6 6l12 12"></path> </svg>
            </button>
            <input type="file" name="gallery_images[${imageSectionCount}]" id="gallery_${imageSectionCount}"
                    class="dropify form-control @error('gallery_images') is-invalid @enderror" data-default-file="{{ asset('backend/images/placeholder/image_placeholder.png') }}" />
                @error('gallery_images')
                    <div class="text-red-600 text-sm font-semibold">{{ $message }}</div>
                @enderror
            </div>`)
            $('.dropify').dropify();
        })
    </script>
    <script>
        function showDeleteConfirm(id, element, type = 'variant', path = null) {
            event.preventDefault(); // Prevent default event behavior

            Swal.fire({
                title: 'Are you sure you want to delete this record?',
                text: 'If you delete this, it will be gone forever.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    if (type === 'variant') {
                        deleteVariant(id, element);
                    } else if (type === 'image') {
                        deleteImage(id, element, path);
                    }
                }
            });
        }

        function deleteImage(id, element, path) {
            $.ajax({
                url: "{{ route('admin.property.image.delete', ':id') }}".replace(':id', id),
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                },
                data: {
                    path
                },
                success: function(response) {
                    if (response.success) {
                        $(element).closest('#single-image').remove();
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr) {
                    let errorMessage = xhr.responseJSON?.message || 'Something went wrong. Please try again.';
                    toastr.error(errorMessage);
                }
            });
        }

        // Event listener to remove a gallery image
        $(document).on('click', '.remove-gallery-section', function() {
            $(this).parent('.single-gallery-image').remove();
        });

        // Debounce function to limit the frequency of API calls
        function debounce(func, delay) {
            let timer;
            return function() {
                clearTimeout(timer);
                timer = setTimeout(func, delay);
            };
        }

        function GetLatutedLonatude() {
            const GOOGLE_API_KEY = 'AIzaSyDl7ias7CMBPanjqPisVXwhXXVth21Cl5Y';

            // Get the location input from the user
            let locationInput = document.getElementById('location').value;

            // Format the location by replacing spaces with '+'
            let formatted_location = locationInput.replace(' ', '+');

            // Make the API call using fetch
            fetch(`https://maps.googleapis.com/maps/api/geocode/json?address=${formatted_location}&key=${GOOGLE_API_KEY}`)
                .then(response => response.json())
                .then(data => {
                    // Check if there are results
                    if (data.results.length > 0) {
                        // Retrieve latitude and longitude
                        let latitude = data.results[0].geometry.location.lat;
                        let longitude = data.results[0].geometry.location.lng;

                        document.getElementById('lat').value = latitude;
                        document.getElementById('long') .value= longitude;

                        var myModal = document.getElementById('exampleModal');
                        // myModal.show()
                        console.log(myModal);


                        console.log(`Latitude: ${latitude}, Longitude: ${longitude}`);
                    } else {
                        console.log("No results found for the provided location.");
                    }
                })
                .catch(error => {
                    console.log("Error:", error);
                });
        }

        // Debounce the function call with a 1.5-second delay
        let locationInputElement = document.getElementById('location');
        locationInputElement.addEventListener('input', debounce(GetLatutedLonatude, 1000));

    </script>
    @endpush
