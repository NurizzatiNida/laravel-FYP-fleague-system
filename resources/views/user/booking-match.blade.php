@extends('layouts.master')
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Match Schedule Form
                        <!--begin::Separator-->
                        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                        <!--end::Separator-->
                        <!--begin::Description-->
                        <small class="text-muted fs-7 fw-bold my-1 ms-1">Schedule</small>
                        <!--end::Description-->
                        <!--begin::Separator-->
                        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                        <!--end::Separator-->
                        <!--begin::Description-->
                        <small class="text-muted fs-7 fw-bold my-1 ms-1">Schedule-Form</small>
                        <!--end::Description-->
                    </h1>
                    <!--end::Title-->
                </div>
                <!--end::Page title--> 
                <!--begin::Actions-->
                <div class="d-flex align-items-center py-1">
                    <!--begin::Button
                    <a href="/booking-match" class="btn btn-sm btn-primary">Create</a>
                    end::Button-->
                </div>
                <!--end::Actions-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Toolbar-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Basic info-->
                <div class="card mb-5 mb-xl-10">
                    <!--begin::Card header-->
                    <div class="card-header border-0" data-bs-target="#kt_account_profile_details"
                        aria-controls="kt_account_profile_details">
                        <!--begin::Card title-->
                        <div class="card-title m-0">
                            <h3 class="fw-bolder m-0">Match Schedule Form</h3>
                        </div>
                        <!--end::Card title-->
                    </div>
                    <!--begin::Card header-->

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                    <!--begin::Content-->
                    <div id="kt_account_profile_details" class="collapse show">
                        <!--begin::Form-->
                        <form action="{{ route('matches.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!--begin::Card body-->
                            <div class="card-body border-top p-9">
                                <!--begin::Name Input group-->
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    <label class="col-lg-4 col-form-label required fw-bold fs-6">Match Name</label>
                                    <!--end::Label-->
                                    <!--begin::Col-->
                                    <div class="col-lg-8 fv-row">
                                    <input type="text" name="name" class="form-control form-control-lg form-control-solid" placeholder="Enter Match name" value="{{ old('name') }}" />
                                        @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!--end::Col-->
                                </div>
                                <!--end::Input group-->

                                <!-- Training Date -->
                                <div class="row mb-6">
                                    <label class="col-lg-4 col-form-label required fw-bold fs-6">Match Date</label>
                                    <div class="col-lg-8 fv-row">
                                        <input type="date" name="date" id="date" class="form-control form-control-lg form-control-solid" value="{{ old('date') }}" />
                                        @error('date')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Training Time -->
                                <div class="row mb-6">
                                    <label class="col-lg-4 col-form-label fw-bold fs-6"><span class="required">Match Time</span></label>
                                    <div class="col-lg-8 fv-row">
                                        <select name="time_id" id="time_id" class="form-select form-select-solid form-select-lg fw-bold">
                                            <option value="">Select Match Time</option>
                                            @foreach ($times as $time)
                                                <option value="{{ $time->id }}">{{ $time->time }}</option>
                                            @endforeach
                                        </select>
                                        @error('time')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>


                                <!-- Group Name -->
                                <!-- Group Dropdown -->
                                <div class="row mb-6">
                                    <label class="col-lg-4 col-form-label required fw-bold fs-6">Group</label>
                                    <div class="col-lg-8 fv-row">
                                        <select name="group_id" id="group_id" class="form-select form-select-solid form-select-lg fw-bold">
                                            <option value="">Select Group</option>
                                            @foreach ($groups as $group)
                                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('Group')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                  <!-- Match Description -->
                                  <div class="row mb-6">
                                    <label class="col-lg-4 col-form-label required fw-bold fs-6">Match Description</label>
                                    <div class="col-lg-8 fv-row">
                                        <input type="text" name="description" id="description" class="form-control form-control-lg form-control-solid" placeholder="Match Type or Description" value="{{ old('description', $match->description ?? '') }}" />
                                        @error('description')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                               

                                <!-- Venue -->
                                <div class="row mb-6">
                                    <label class="col-lg-4 col-form-label required fw-bold fs-6">Venue</label>
                                    <div class="col-lg-8 fv-row">
                                    <input type="text" name="venue" id="venue" class="form-control form-control-lg form-control-solid" placeholder="Enter Venue" value="{{ old('venue') }}" />
                                        @error('Venue')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Multiple Image Upload -->
                                <div class="row mb-6">
                                    <label class="col-lg-4 col-form-label fw-bold fs-6">Upload Images</label>
                                    <div class="col-lg-8 fv-row">
                                        <input type="file" name="images[]" class="form-control form-control-lg form-control-solid" accept="image/*" multiple>
                                        @error('images.*')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                            </div>

        

                             
                            <!-- Form Actions -->
                            <div class="card-footer d-flex justify-content-end py-6 px-9">
                            <button type="reset" class="btn btn-light btn-active-light-primary me-2" onclick="confirmDiscard()">Discard</button>
                                <button type="submit" class="btn btn-primary">Create Match Schedule</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>


                function confirmDiscard() {
                    if (confirm("Are you sure you want to discard changes?")) {
                        document.getElementById('training-form').reset(); // Reset the form if confirmed
                    }
                }

        $(document).ready(function() {
            $("#Specialization").on('change', function() {
                let id_specialization = $('#Specialization').val();

                $.ajax({
                    type: "POST",
                    url: "{{ route('schedule.getPlayer') }}",
                    data: {
                        "id_special": id_specialization,
                        '_token': '{{ csrf_token() }}'
                    },
                    cache: false,

                    success: function(msg) {
                        $('#Player').html(msg); 
                    },

                    error: function(data) {
                        console.log('error', data);
                    },
                })
            });
        });
    </script>
@endsection
