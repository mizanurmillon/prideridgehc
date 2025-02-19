@extends('backend.app')

@section('title', 'Edit a new Voting')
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

                    <li class="breadcrumb-item text-muted"> Voting </li>
                    <li class="breadcrumb-item text-muted"> Edit New Voting </li>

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
                    <form method="POST" action="{{ route('admin.votings.update', $voting->id) }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="title">Title:</label>
                                <input type="text" placeholder="Enter title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" name="title"
                                    value="{{ $voting->title ?? old('title') }}" />
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="start_time">Start Date:</label>
                                <input type="text" id="start_time" placeholder="Enter start time"
                                    class="form-control @error('start_date') is-invalid @enderror" name="start_date"
                                    value="{{ $voting->start_date ?? old('start_date') }}" />
                                @error('start_date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-4 input-style-1 mt-4">
                                <label for="end_date">End Date:</label>
                                <input type="text" id="end_date" placeholder="Enter start time"
                                    class="form-control @error('end_date') is-invalid @enderror" name="end_date"
                                    value="{{ $voting->end_date ?? old('end_date') }}" />
                                @error('end_date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row document-add mt-4">
                            <div class="flex items-center justify-between gap-5 mb-2">
                                <button type="button" id="add-document" class="btn btn-danger btn-sm" style="float: right">
                                    Add More Document
                                </button>
                            </div>
                            <div class="row" id="document-section">
                                @forelse ($candidates as $candidate)
                                    <div class="col-md-4 document-card mb-2">
                                        <div class="card card-body" style="border: 1px solid #ccc">
                                            <button type="button" onclick="showDeleteConfirm({{ $candidate['id'] }},this)"
                                                class="p-1 bg-danger text-white position-absolute"
                                                style="top: 0; right: -2px; z-index: 999; border-radius: 50%; border: 0">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                    width="24" height="24" stroke-width="2">
                                                    <path d="M18 6l-12 12"></path>
                                                    <path d="M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                            <h3>Meeting Document</h3>
                                            <div class="input-style-1 mt-4">
                                                <label for="options_0">Options Name:</label>
                                                <input type="text" placeholder="Enter Options Name" id="options_0"
                                                    class="form-control @error('options.0.option') is-invalid @enderror"
                                                    name="options[0][option]"
                                                    value="{{ $candidate->name ?? old('options.0.options') }}"  />
                                                <!-- Show error message -->
                                                @error('options.0.option')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-md-4 document-card">
                                        <div class="card card-body" style="border: 1px solid #ccc">
                                            <h3>Options</h3>
                                            <div class="input-style-1 mt-4">
                                                <label for="options_0">Options Name:</label>
                                                <input type="text" placeholder="Enter Options Name" id="options_0"
                                                    class="form-control @error('options.0.option') is-invalid @enderror"
                                                    name="options[0][option]" value="{{ old('options.0.options') }}" />
                                                <!-- Show error message -->
                                                @error('options.0.option')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('admin.votings.index') }}" class="btn btn-danger me-2">Cancel</a>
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
        $("#start_time").flatpickr({
            enableTime: true,
            dateFormat: "Y-m-d H:i K",
        });
        $("#end_date").flatpickr({
            enableTime: true,
            dateFormat: "Y-m-d H:i K",
        });
        ClassicEditor
            .create(document.querySelector('#page_content'))
            .catch(error => {
                console.error(error);
            });

        let documentCount = 0;

        // Add more documents
        $('#add-document').click(function() {
            documentCount++;
            $('#document-section').append(`
                    <div class="col-md-4 document-card mb-4">
                        <div class="card card-body" style="border: 1px solid #ccc">
                            <button type="button" class="remove-document p-1 bg-danger text-white position-absolute" style="top: 0; right: -2px; z-index: 999; border-radius: 50%; border: 0">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" stroke-width="2"> <path d="M18 6l-12 12"></path> <path d="M6 6l12 12"></path> </svg>
                            </button>
                            <h3>Options</h3>
                            <div class="input-style-1 mt-4">
                                <label for="options_${documentCount}">Options Name:</label>
                                <input type="text" placeholder="Enter Options Name" id="options_${documentCount}"
                                    class="form-control @error('options.${documentCount}.option') is-invalid @enderror" name="options[${documentCount}][option]" />
                                    @error('options.${documentCount}.option')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                            </div>
                        </div>
                    </div>
                `);
        });
        // Remove document
        $(document).on('click', '.remove-document', function() {
            $(this).closest('.document-card').remove();
        });
        // Delete Confirm
        function showDeleteConfirm(id, element, type = 'option', path = null) {
            event.preventDefault();
            Swal.fire({
                title: 'Are you sure you want to delete this record?',
                text: 'If you delete this, it will be gone forever.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed && type === 'option') {
                    deleteOption(id, element);
                }
            });
        }

        function deleteOption(id, element) {
            $.ajax({
                url: "{{ route('admin.votings.option.delete', ':id') }}".replace(':id', id),
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                },
                success: function(data) {
                    if (data.success) {
                        toastr.success(data.message)
                        $(element).closest('.document-card').remove();
                    } else {
                        toastr.error(data.message)
                    }
                }.bind(this),
                error: function(xhr) {
                    if (xhr.responseJSON?.message) {
                        toastr.error(xhr.responseJSON?.message)
                    } else {
                        toastr.error('Something was wrong.')
                    }
                }
            });
        }
    </script>
@endpush
