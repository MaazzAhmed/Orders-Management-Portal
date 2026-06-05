@extends('layouts.master_layout')
@section('title', 'Edit User')

@section('content')

    <style>
        .form-control::placeholder {
            color: #919aa3a6 !important;
        }

        /* Select2 Styling (same as your UI) */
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
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 15px;
            font-weight: 500;
        }

        .select2-dropdown {
            border-radius: 12px !important;
            overflow: hidden;
        }

        /* Avatar */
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

        <div class="d-flex justify-content-between align-items-center mb-4 mt-1">
            @include('layouts.breadcrumbs')
        </div>

        <div class="row">
            <div class="col-lg-12">

                <div class="card bg-white p-20 rounded-10 border border-white mb-4">
                    <h3 class="mb-20">Edit User - {{ $user->name }}</h3>

                    <form method="POST" action="{{ route('users.update', $user->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            {{-- Profile Image --}}
                            <div class="col-lg-12 mb-3">
                                <label class="label fs-16">Profile Image</label>

                                <div class="avatar-upload dscdproflie-upajaj">
                                    <div class="avatar-edit">
                                        <input type="file" name="profile_image" id="imageUpload"
                                            accept=".png,.jpg,.jpeg">
                                        <label for="imageUpload"></label>
                                    </div>

                                    <div class="avatar-preview avczzprofile-imgzx">
                                        <div id="imagePreview"
                                            style="background-image:url('{{ $user->profile_image ? asset('storage/' . $user->profile_image) : 'https://uxwing.com/wp-content/themes/uxwing/download/peoples-avatars/default-avatar-profile-picture-male-icon.png' }}')">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Name --}}
                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Full Name</label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                        class="form-control">
                                </div>
                            </div>

                            {{-- Username --}}
                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Username</label>
                                    <input type="text" name="username" value="{{ old('username', $user->username) }}"
                                        class="form-control">
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Email</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                        class="form-control">
                                </div>
                            </div>

                            {{-- Phone --}}
                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Phone Number</label>
                                    <input type="text" name="phone_number"
                                        value="{{ old('phone_number', $user->phone_number) }}" class="form-control">
                                </div>
                            </div>

                            {{-- Gender --}}
                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Gender</label>
                                    <select class="select2 form-control" name="gender">
                                        <option value="">Select Gender</option>
                                        <option value="Male" {{ $user->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ $user->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Department --}}
                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Department</label>
                                    <select class="select2 form-control" name="department_id">
                                        <option value="">Select Department</option>
                                        @foreach ($departments as $dept)
                                            <option value="{{ $dept->id }}"
                                                {{ $user->department_id == $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Role --}}
                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Role</label>
                                    <select class="select2 form-control" name="role_id">
                                        <option value="">Select Role</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}"
                                                {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            {{-- Level --}}
                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Level</label>
                                    <input type="text" name="level" value="{{ old('level', $user->level) }}"
                                        class="form-control">
                                </div>
                            </div>

                            {{-- Client Company --}}
                            {{-- <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Client Company</label>
                                    <input type="text" name="client_company"
                                        value="{{ old('client_company', $user->client_company) }}" class="form-control">
                                </div>
                            </div> --}}

                            {{-- Status --}}
                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Status</label>
                                    <select class="select2 form-control" name="status">
                                        <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="suspend" {{ $user->status == 'suspend' ? 'selected' : '' }}>Suspend
                                        </option>
                                    </select>
                                </div>
                            </div>
                            {{-- Suspend Reason --}}
                            <div class="col-lg-12" id="suspendReasonBox" style="display: none;">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Suspend Reason</label>
                                    <textarea name="suspend_reason" class="form-control" style="height:90px" placeholder="Enter suspend reason...">{{ old('suspend_reason', $user->suspend_reason) }}</textarea>

                                    @error('suspend_reason')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            {{-- Bio --}}
                            <div class="col-lg-12">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Bio</label>
                                    <textarea name="bio" class="form-control" style="height:80px">{{ old('bio', $user->bio) }}</textarea>
                                </div>
                            </div>

                            {{-- Password --}}
                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Password</label>
                                    <input type="password" name="password" class="form-control">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="fs-16 mb-2">Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="form-control">
                                </div>
                            </div>

                            {{-- Buttons --}}
                            <div class="col-lg-12">
                                <div class="d-flex gap-3">
                                    <a href="{{ route('users.index') }}" class="btn btn-danger text-white">
                                        Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary text-white">
                                        Update User
                                    </button>
                                </div>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- Select2 --}}
    <script>
$(document).ready(function () {
    $('.select2').select2({
        width: '100%',
        placeholder: 'Select Option'
    });

    function toggleSuspendReason() {
        let status = $('select[name="status"]').val();

        if (status === 'suspend') {
            $('#suspendReasonBox').slideDown(200);
        } else {
            $('#suspendReasonBox').slideUp(200);
            $('textarea[name="suspend_reason"]').val('');
        }
    }

    toggleSuspendReason();

    $('select[name="status"]').on('change', function () {
        toggleSuspendReason();
    });
});
</script>

@endsection
