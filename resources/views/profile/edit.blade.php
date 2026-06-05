@extends('layouts.master_layout')
@section('title', 'Profile Settings')

@section('content')

<style>
    .form-control::placeholder {
        color: #919aa3a6 !important;
    }

    .profile-avatar-box {
        width: 105px;
        height: 105px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #e5e7eb;
        background: #f8f9fa;
    }

    .profile-avatar-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-avatar-placeholder {
        width: 105px;
        height: 105px;
        border-radius: 50%;
        background: rgba(13, 110, 253, .1);
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        font-weight: 700;
        border: 2px solid #e5e7eb;
    }

    .locked-email-box {
        background: #f8f9fa;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 16px;
        color: #6c757d;
        min-height: 52px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>

<div class="main-content-container overflow-hidden">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        @include('layouts.breadcrumbs')
    </div>

    {{-- Success Message --}}
    @if (session('status') === 'profile-updated')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    position: "top-end",
                    icon: "success",
                    title: "Profile updated successfully.",
                    showConfirmButton: false,
                    timer: 2000,
                    toast: true
                });
            });
        </script>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Profile Information --}}
    <div class="card bg-white rounded-10 border border-white mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20"
             style="border-bottom:2px solid #E0E0E0;">
            <div>
                <h3 class="mb-1">Profile Information</h3>
                <p class="mb-0 text-muted fs-15">Update your profile details. Email address cannot be changed.</p>
            </div>
        </div>

        <div class="p-20">
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="row">

                    {{-- Profile Image --}}
                    <div class="col-lg-12 mb-4">
                        <label class="fs-16 mb-2 d-block">Profile Image</label>

                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            @if ($user->profile_image)
                                <div class="profile-avatar-box">
                                    <img id="profilePreview"
                                         src="{{ asset('storage/' . $user->profile_image) }}"
                                         alt="{{ $user->name }}">
                                </div>
                            @else
                                <div class="profile-avatar-placeholder" id="profilePlaceholder">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <div class="profile-avatar-box d-none" id="profileImageBox">
                                    <img id="profilePreview" src="" alt="Profile Preview">
                                </div>
                            @endif

                            <div>
                                <input type="file"
                                       name="profile_image"
                                       id="profile_image"
                                       class="form-control"
                                       accept=".jpg,.jpeg,.png">

                                <small class="text-muted d-block mt-1">
                                    Allowed: JPG, JPEG, PNG. Max size: 2MB.
                                </small>

                                @error('profile_image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Name --}}
                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="fs-16 mb-2">Full Name</label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="form-control"
                                   placeholder="Enter full name">

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Username --}}
                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="fs-16 mb-2">Username</label>
                            <input type="text"
                                   name="username"
                                   value="{{ old('username', $user->username) }}"
                                   class="form-control"
                                   placeholder="Enter username">

                            @error('username')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Email Locked --}}
                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="fs-16 mb-2">Email Address</label>

                            <div class="locked-email-box">
                                <span>{{ $user->email }}</span>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                    Locked
                                </span>
                            </div>

                            <small class="text-muted">
                                Email cannot be changed from profile settings.
                            </small>
                        </div>
                    </div>

                    {{-- Phone --}}
                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="fs-16 mb-2">Phone Number</label>
                            <input type="text"
                                   name="phone_number"
                                   value="{{ old('phone_number', $user->phone_number) }}"
                                   class="form-control"
                                   placeholder="Enter phone number">

                            @error('phone_number')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Gender --}}
                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="fs-16 mb-2">Gender</label>
                            <select name="gender" class="form-control">
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender', $user->gender) === 'Male' ? 'selected' : '' }}>
                                    Male
                                </option>
                                <option value="Female" {{ old('gender', $user->gender) === 'Female' ? 'selected' : '' }}>
                                    Female
                                </option>
                            </select>

                            @error('gender')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Level --}}
                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="fs-16 mb-2">Level</label>
                            <input type="text"
                                   name="level"
                                   value="{{ old('level', $user->level) }}"
                                   class="form-control"
                                   placeholder="Enter level">

                            @error('level')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Client Company --}}
                    {{-- <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="fs-16 mb-2">Client Company</label>
                            <input type="text"
                                   name="client_company"
                                   value="{{ old('client_company', $user->client_company) }}"
                                   class="form-control"
                                   placeholder="Enter client company">

                            @error('client_company')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div> --}}

                    {{-- Bio --}}
                    <div class="col-lg-12">
                        <div class="mb-20">
                            <label class="fs-16 mb-2">Bio</label>
                            <textarea name="bio"
                                      class="form-control"
                                      style="height: 100px;"
                                      placeholder="Write short bio...">{{ old('bio', $user->bio) }}</textarea>

                            @error('bio')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Button --}}
                    <div class="col-lg-12">
                        <button type="submit" class="btn btn-primary text-white">
                            Update Profile
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Update Password --}}
    <div class="card bg-white rounded-10 border border-white mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20"
             style="border-bottom:2px solid #E0E0E0;">
            <div>
                <h3 class="mb-1">Update Password</h3>
                <p class="mb-0 text-muted fs-15">Use a strong password to keep your account secure.</p>
            </div>
        </div>

        <div class="p-20">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-lg-4">
                        <div class="mb-20">
                            <label class="fs-16 mb-2">Current Password</label>
                            <input type="password"
                                   name="current_password"
                                   class="form-control"
                                   autocomplete="current-password"
                                   placeholder="Current password">

                            @if ($errors->updatePassword->has('current_password'))
                                <small class="text-danger">
                                    {{ $errors->updatePassword->first('current_password') }}
                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="mb-20">
                            <label class="fs-16 mb-2">New Password</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   autocomplete="new-password"
                                   placeholder="New password">

                            @if ($errors->updatePassword->has('password'))
                                <small class="text-danger">
                                    {{ $errors->updatePassword->first('password') }}
                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="mb-20">
                            <label class="fs-16 mb-2">Confirm Password</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   autocomplete="new-password"
                                   placeholder="Confirm password">

                            @if ($errors->updatePassword->has('password_confirmation'))
                                <small class="text-danger">
                                    {{ $errors->updatePassword->first('password_confirmation') }}
                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <button type="submit" class="btn btn-primary text-white">
                            Update Password
                        </button>

                        @if (session('status') === 'password-updated')
                            <span class="text-success ms-2">Password updated successfully.</span>
                        @endif
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Google Authenticator --}}
    @include('profile.partials.google-authenticator-form')

    {{-- Delete Account --}}
    {{-- <div class="card bg-white rounded-10 border border-white mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20"
             style="border-bottom:2px solid #E0E0E0;">
            <div>
                <h3 class="mb-1 text-danger">Delete Account</h3>
                <p class="mb-0 text-muted fs-15">
                    Once your account is deleted, all data may be permanently removed.
                </p>
            </div>
        </div>


    </div> --}}

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const profileInput = document.getElementById('profile_image');
    const profilePreview = document.getElementById('profilePreview');
    const profilePlaceholder = document.getElementById('profilePlaceholder');
    const profileImageBox = document.getElementById('profileImageBox');

    if (profileInput) {
        profileInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                if (profilePlaceholder) {
                    profilePlaceholder.classList.add('d-none');
                }

                if (profileImageBox) {
                    profileImageBox.classList.remove('d-none');
                }

                if (profilePreview) {
                    profilePreview.src = e.target.result;
                }
            };

            reader.readAsDataURL(file);
        });
    }


});
</script>

@endsection
