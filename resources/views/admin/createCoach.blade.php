@extends('layouts.master')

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
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Add New Coach</h1>
                    <!--end::Title-->
                </div>
                <!--end::Page title--> 
            </div>
            <!--end::Container-->
        </div>
        <!--end::Toolbar-->
        
        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Basic info-->
                <div class="card mb-5 mb-xl-10">
                    <!--begin::Card header-->
                    <div class="card-header border-0">
                        <div class="card-title m-0">
                            <h3 class="fw-bolder m-0">Create a New Coach</h3>
                        </div>
                    </div>
                    <!--end::Card header-->

                    <!-- Display success and error messages -->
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
                    <div class="card-body border-top p-9">
                        <!--begin::Form-->
                        <form action="{{ route('admin.storecoach') }}" method="POST">
                            @csrf
                            
                            <!-- User ID -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">User ID</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="user_id" class="form-control form-control-lg form-control-solid" placeholder="Enter User ID" value="{{ old('user_id') }}" />
                                    @error('user_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- User Name -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">User Name</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="user_name" class="form-control form-control-lg form-control-solid" placeholder="Enter User Name" value="{{ old('user_name') }}" />
                                    @error('user_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Specialization -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Specialization</label>
                                <div class="col-lg-8 fv-row">
                                    <select name="specialization_id" class="form-select form-select-solid form-select-lg fw-bold">
                                        <option value="">Select Specialization</option>
                                        @foreach ($specializations as $specialization)
                                            <option value="{{ $specialization->id }}" {{ old('specialization_id') == $specialization->id ? 'selected' : '' }}>
                                                {{ $specialization->specialization }} <!-- Display the specialization name -->
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('specialization_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>



                            <!-- Address -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Address</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="address" class="form-control form-control-lg form-control-solid" placeholder="Enter Address" value="{{ old('address') }}" />
                                    @error('address')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Gender -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Gender</label>
                                <div class="col-lg-8 fv-row">
                                    <select name="gender" class="form-select form-select-solid form-select-lg fw-bold">
                                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                    @error('gender')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Phone Number -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Phone Number</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="phoneno" class="form-control form-control-lg form-control-solid" placeholder="Enter Phone Number" value="{{ old('phoneno') }}" />
                                    @error('phoneno')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Date of Birth -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Date of Birth</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="date" name="dob" class="form-control form-control-lg form-control-solid" value="{{ old('dob') }}" />
                                    @error('dob')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Password</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="password" name="password" class="form-control form-control-lg form-control-solid" placeholder="Enter Password" value="{{ old('password') }}" />
                                    @error('password')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Confirm Password</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="password" name="password_confirmation" class="form-control form-control-lg form-control-solid" placeholder="Confirm Password" value="{{ old('password_confirmation') }}" />
                                    @error('password_confirmation')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>


                            <!-- Submit Button -->
                            <div class="d-flex justify-content-end py-6 px-9">
                                <button type="reset" class="btn btn-light btn-active-light-primary me-2">Discard</button>
                                <button type="submit" class="btn btn-primary">Add Coach</button>
                            </div>
                        </form>
                    </div>
                    <!--end::Content-->
                </div>
            </div>
        </div>
    </div>
@endsection
