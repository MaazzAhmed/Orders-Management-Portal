@extends('layouts.master_layout')
@section('title', 'Create User')

@section('content')

<style>
    .form-control::placeholder{
        color:#919aa3a6 !important;
    }

    /* Select2 Script  */
    .select2-container {
        display: block;
    }

    .select2-container--default .select2-selection--single {
        height: 52px !important;
        border: 1px solid #dbe2ea !important;
        border-radius: 12px !important;
        background: #ffffff !important;
        padding: 0 42px 0 15px !important;
        display: flex !important;
        align-items: center !important;
        box-shadow: none !important;
        transition: all .25s ease;
    }

    .select2-container--default .select2-selection--single:hover {
        border-color: #7c5cff !important;
    }

    .select2-container--default.select2-container--open .select2-selection--single,
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #7c5cff !important;
        box-shadow: 0 0 0 4px rgba(124, 92, 255, .12) !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #111827 !important;
        font-size: 15px;
        font-weight: 500;
        line-height: normal !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #9ca3af !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100% !important;
        width: 34px !important;
        right: 10px !important;
        top: 0 !important;
    }

    .select2-dropdown {
        border: 1px solid #eceff3 !important;
        border-radius: 12px !important;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        margin-top: 6px;
    }

    .select2-results__option {
        padding: 11px 14px !important;
        font-size: 14px;
        font-weight: 500;
    }

    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background: #7c5cff !important;
        color: #fff !important;
    }

    .avczzprofile-imgzx {
        width: 100px !important;
        height: 100px !important;
        border: 1px solid #444 !important;
    }

    .dscdproflie-upajaj {
        max-width: fit-content !important;
    }
</style>

<div class="main-content-container overflow-hidden">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        @include('layouts.breadcrumbs')
    </div>

    <div class="row">
        <div class="col-lg-12">

            <div class="card bg-white p-20 rounded-10 border border-white mb-4">

                <h3 class="mb-20">Add User</h3>

                <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        {{-- Profile Image --}}
                        <div class="col-lg-12">
                            <div class="mb-20">
                                <label class="label fs-16">Profile Image</label>

                                <div class="flex-shrink-0 position-relative">
                                    <div class="avatar-upload dscdproflie-upajaj">

                                        <div class="avatar-edit"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            data-bs-title="Image Size (190x190)">

                                            <input
    type="file"
    id="profile_image"
    name="profile_image"
    accept=".png, .jpg, .jpeg"
    onchange="readURL(this);">

                                            <label for="profile_image"></label>
                                        </div>

                                        <div class="avatar-preview avczzprofile-imgzx">
                                            <div id="imagePreview"
                                                style="background-image: url(https://uxwing.com/wp-content/themes/uxwing/download/peoples-avatars/default-avatar-profile-picture-male-icon.png);">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @error('profile_image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Full Name --}}
                        <div class="col-lg-6">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Full Name</label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="John Doe"
                                    value="{{ old('name') }}"
                                    required>

                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Username --}}
                        <div class="col-lg-6">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Username</label>

                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    placeholder="john_doe"
                                    value="{{ old('username') }}"
                                    required>

                                @error('username')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-lg-6">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Email</label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="johndoe@gmail.com"
                                    value="{{ old('email') }}"
                                    required>

                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Gender --}}
                        <div class="col-lg-6">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Gender</label>

                                <select class="select2 form-control form-select" name="gender">
                                    <option value="">Select Gender</option>

                                    <option value="Male"
                                        {{ old('gender') == 'Male' ? 'selected' : '' }}>
                                        Male
                                    </option>

                                    <option value="Female"
                                        {{ old('gender') == 'Female' ? 'selected' : '' }}>
                                        Female
                                    </option>
                                </select>

                                @error('gender')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Phone Number --}}
                        <div class="col-lg-6">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Phone Number</label>

                                <input
                                    type="text"
                                    name="phone_number"
                                    class="form-control"
                                    placeholder="+92 300 0000000"
                                    value="{{ old('phone_number') }}">

                                @error('phone_number')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Department --}}
                        <div class="col-lg-6">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Department</label>

                                <select class="select2 form-control form-select" name="department_id">
                                    <option value="">Select Department</option>

                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}"
                                            {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('department_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Bio --}}
                        <div class="col-lg-12">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Bio</label>

                                <textarea
                                    name="bio"
                                    class="form-control"
                                    placeholder="Short description about the user..."
                                    style="height: 80px">{{ old('bio') }}</textarea>

                                @error('bio')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Role --}}
                        <div class="col-lg-6">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Role</label>

                                <select class="select2 form-control form-select" name="role_id" required>
                                    <option value="">Select Role</option>

                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}"
                                            {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('role_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Level --}}
                        <div class="col-lg-6">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Level</label>

                                <input
                                    type="text"
                                    name="level"
                                    class="form-control"
                                    placeholder="e.g. Junior, Senior, Lead"
                                    value="{{ old('level') }}">

                                @error('level')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Client Company --}}
                        <div class="col-lg-12">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Client Company</label>

                                <input
                                    type="text"
                                    name="client_company"
                                    class="form-control"
                                    placeholder="Company name (if applicable)"
                                    value="{{ old('client_company') }}">

                                @error('client_company')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Password --}}
                        <div class="col-lg-6">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Password</label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    required>

                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Confirm Password --}}
                        <div class="col-lg-6">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Confirm Password</label>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    class="form-control"
                                    required>

                                @error('password_confirmation')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Order Management Permissions --}}
                        <div class="col-lg-6">
                            <div class="mb-20">

                                <label class="label fs-16 mb-2">
                                    Order Management
                                </label>

                                @foreach([
                                    'create_order'                  => 'Create Order',
                                    'view_order'                    => 'View Order',
                                    'edit_order'                    => 'Edit Order',
                                    'send_order_chat_message'       => 'Send Chat Message',
                                    'view_order_chat'               => 'View Order Chat',
                                    'upload_order_files'            => 'Upload Files',
                                    'view_download_order_files'     => 'View & Download Files',
                                    'create_order_task'             => 'Create Task',
                                    'edit_order_task'               => 'Edit Task',
                                    'add_team_member_to_order'      => 'Add Team Member',
                                    'view_team_members_in_order'    => 'View Team Members',
                                    'remove_team_member_from_order' => 'Remove Team Member',
                                    'change_order_status'           => 'Change Order Status',
                                ] as $perm => $label)

                                    <div class="form-check">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="permissions[]"
                                            value="{{ $perm }}"
                                            id="{{ $perm }}"
                                            {{ in_array($perm, old('permissions', [])) ? 'checked' : '' }}>

                                        <label class="form-check-label fs-16" for="{{ $perm }}">
                                            {{ $label }}
                                        </label>
                                    </div>

                                @endforeach
                            </div>
                        </div>

                        {{-- User Management Permissions --}}
                        <div class="col-lg-6">
                            <div class="mb-20">

                                <label class="label fs-16 mb-2">
                                    User Management
                                </label>

                                @foreach([
                                    'view_users'               => 'View Users',
                                    'view_user_details'        => 'View User Details',
                                    'create_user'              => 'Create User',
                                    'edit_user'                => 'Edit User',
                                    'activate_deactivate_user' => 'Activate / Deactivate User',
                                    'delete_user'              => 'Delete User',
                                ] as $perm => $label)

                                    <div class="form-check">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="permissions[]"
                                            value="{{ $perm }}"
                                            id="{{ $perm }}"
                                            {{ in_array($perm, old('permissions', [])) ? 'checked' : '' }}>

                                        <label class="form-check-label fs-16" for="{{ $perm }}">
                                            {{ $label }}
                                        </label>
                                    </div>

                                @endforeach
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="col-lg-12">
                            <button type="submit"
                                class="btn btn-primary fw-normal text-white">
                                Register
                            </button>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

{{-- Select2 Script --}}
<script>
    $(document).ready(function() {

        $('.select2').each(function() {

            const isMultiple = $(this).prop('multiple');

            $(this).select2({
                width: '100%',
                placeholder: $(this).data('placeholder') || 'Select Option',
                allowClear: true,
                closeOnSelect: isMultiple ? false : true
            });

            if (!isMultiple) {
                $(this).on('select2:select', function() {
                    $(this).select2('close');
                });
            }
        });

    });
</script>
<script>
    function readURL(input) {

        if (input.files && input.files[0]) {

            var reader = new FileReader();

            reader.onload = function(e) {
                $('#imagePreview').css(
                    'background-image',
                    'url(' + e.target.result + ')'
                );

                $('#imagePreview').hide();
                $('#imagePreview').fadeIn(650);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection