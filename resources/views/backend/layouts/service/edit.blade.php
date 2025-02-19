@extends('backend.app')

@section('title', 'Services Edit')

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

                    <li class="breadcrumb-item text-muted"> Services </li>
                    <li class="breadcrumb-item text-muted"> Edit Service </li>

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
                    <form method="POST" action="{{ route('admin.services.update', $service->id) }}') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-style-1 mt-4">
                                    <label for="title">Service Name:</label>
                                    <input type="text" placeholder="Enter Title" id="title"
                                        class="form-control @error('title') is-invalid @enderror" name="title"
                                        value="{{ $service->title ?? old('title') }}" />
                                    @error('title')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="input-style-1 mt-4">
                                    <label for="short_description">Short Description:</label>
                                    <textarea placeholder="Type here..." id="short_description" name="short_description"
                                        class="form-control @error('short_description') is-invalid @enderror" rows="4">
                                    {{ $service->short_description ?? old('short_description') }}
                                    </textarea>
                                    @error('short_description')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="page_content">Description:</label>
                                <textarea placeholder="Type here..." id="page_content" name="description"
                                    class="form-control @error('description') is-invalid @enderror">
                                {{ $service->description ?? old('description') }}
                                </textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="input-style-1 mt-4">
                            <label for="image">Image:</label>
                            <input type="file" placeholder="Enter Image" id="image"
                                class="form-control @error('image') is-invalid @enderror dropify" name="image"
                                data-default-file="{{ asset($service->image ?? 'backend/images/placeholder/image_placeholder.png') }}" />
                            @error('image')
                                <div class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                                </div>
                            @enderror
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
                                @if (!empty($service->service_images) && count($service->service_images) > 0)
                                    @foreach ($service->service_images as $index => $image)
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

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('admin.services.index') }}" class="btn btn-danger me-2">Cancel</a>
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
                url: "{{ route('admin.service.image.delete', ':id') }}".replace(':id', id),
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
    </script>
@endpush
