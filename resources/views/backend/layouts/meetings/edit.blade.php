@extends('backend.app')

@section('title', 'Edit a new Meeting')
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

                    <li class="breadcrumb-item text-muted"> Meeting </li>
                    <li class="breadcrumb-item text-muted"> Edit New Meeting </li>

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
                    <form method="POST" action="{{ route('admin.meetings.update',$meeting->id) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="title">Meeting Name:</label>
                                <input type="text" placeholder="Enter job name" id="title"
                                    class="form-control @error('title') is-invalid @enderror" name="title"
                                    value="{{ $meeting->title ?? old('title') }}" />
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6 input-style-1 mt-4">
                                <label for="start_time">Start Time:</label>
                                <input type="text" id="start_time" placeholder="Enter start time"
                                    class="form-control @error('start_time') is-invalid @enderror" name="start_time"
                                    value="{{ $meeting->start_time ?? old('start_time') }}" />
                                @error('start_time')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="input-style-1 mt-4">
                            <label for="meeting_link">Meeting Link:</label>
                            <input type="text" placeholder="Enter Meeting Link" id="meeting_link"
                                class="form-control @error('meeting_link') is-invalid @enderror" name="meeting_link"
                                value="{{ $meeting->meeting_link ?? old('meeting_link') }}" />
                            @error('meeting_link')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="input-style-1 mt-4">
                            <label for="page_content">Meeting Description:</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" cols="30" rows="7">{{ $meeting->description ?? old('description') }}</textarea>
                            @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="row document-add mt-4">
                            <div class="flex items-center justify-between gap-5 mb-2">
                                <button type="button" id="add-document" class="btn btn-danger btn-sm" style="float: right">
                                    Add More Document
                                </button>
                            </div>
                            <div class="row" id="document-section">
                                @forelse($meeting_documents as $item)
                                <div class="col-md-4 document-card mb-2">
                                    <div class="card card-body" style="border: 1px solid #ccc">
                                        <button type="button" onclick="showDeleteConfirm({{$item['id']}},this)" class="p-1 bg-danger text-white position-absolute" style="top: 0; right: -2px; z-index: 999; border-radius: 50%; border: 0">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" stroke-width="2"> <path d="M18 6l-12 12"></path> <path d="M6 6l12 12"></path> </svg>
                                        </button>
                                        <h3>Meeting Document</h3>
                                        <div class="input-style-1 mt-4">
                                            <label for="document_name_0">Document Name:</label>
                                            <input type="text" placeholder="Enter Document Name" id="document_name_0"
                                                class="form-control @error('documents.0.document_name') is-invalid @enderror"
                                                name="documents[{{ $item->id }}][document_name]"
                                                value="{{ $item->document_name ?? old('documents.0.document_name') }}" />
                                            <!-- Show error message -->
                                            @error('documents.0.document_name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="input-style-1 mt-4">
                                            <label for="document_url_0">Document File:</label>
                                            <input type="file" id="document_url_0"
                                                class="form-control @error('documents.0.document_url') is-invalid @enderror"
                                                name="documents[{{ $item->id }}][document_url]" accept=".pdf,.doc,.docx,.xls,.xlsx" />
                                                <a href="{{ asset($item->document_url) }}" class="text-primary" download>{{ $item->document_url }}</a>
                                            <!-- Show error message -->
                                            @error('documents.0.document_url')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-md-4 document-card">
                                    <div class="card card-body" style="border: 1px solid #ccc">
                                        <h3>Meeting Document</h3>
                                        <div class="input-style-1 mt-4">
                                            <label for="document_name_0">Document Name:</label>
                                            <input type="text" placeholder="Enter Document Name" id="document_name_0"
                                                class="form-control @error('documents.0.document_name') is-invalid @enderror"
                                                name="documents[0][document_name]"
                                                value="{{ old('documents.0.document_name') }}" />
                                            <!-- Show error message -->
                                            @error('documents.0.document_name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="input-style-1 mt-4">
                                            <label for="document_url_0">Document File:</label>
                                            <input type="file" id="document_url_0"
                                                class="form-control @error('documents.0.document_url') is-invalid @enderror"
                                                name="documents[0][document_url]" accept=".pdf,.doc,.docx,.xls,.xlsx" />
                                            <!-- Show error message -->
                                            @error('documents.0.document_url')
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
                            <a href="{{ route('admin.meetings.index') }}" class="btn btn-danger me-2">Cancel</a>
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
                            <h3>Meeting Document</h3>
                            <div class="input-style-1 mt-4">
                                <label for="document_name_${documentCount}">Document Name:</label>
                                <input type="text" placeholder="Enter Document Name" id="document_name_${documentCount}"
                                    class="form-control @error('documents.${documentCount}.document_name') is-invalid @enderror" name="documents[${documentCount}][document_name]" />
                                    @error('documents.${documentCount}.document_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                            </div>
                            <div class="input-style-1 mt-4">
                                <label for="document_url_${documentCount}">Document File:</label>
                                <input type="file" id="document_url_${documentCount}" class="form-control @error('documents.${documentCount}.document_url') is-invalid @enderror" name="documents[${documentCount}][document_url]" accept=".pdf,.doc,.docx,.xls,.xlsx"/>
                                 @error('documents.${documentCount}.document_url')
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
           function showDeleteConfirm(id,element,type = 'item',path = null) {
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
                if (result.isConfirmed && type === 'item') {
                    deleteItem(id,element);
                }else if(result.isConfirmed) {
                    deleteImage(id,element,path)
                }
            });
        }
        function deleteItem(id,element){
            $.ajax({
                url: "{{route('admin.meetings.document.delete',':id')}}".replace(':id',id),
                method: 'DELETE',
                headers:{
                    'X-CSRF-TOKEN':"{{csrf_token()}}",
                },
                success: function(data) {
                    if(data.success){
                        toastr.success(data.message)
                        $(element).closest('.document-card').remove();
                    }else {
                        toastr.error(data.message)
                    }
                }.bind(this),
                error: function(xhr) {
                    if(xhr.responseJSON?.message){
                        toastr.error(xhr.responseJSON?.message)
                    }else {
                        toastr.error('Something was wrong.')
                    }
                }
            });
        }
    </script>
@endpush
