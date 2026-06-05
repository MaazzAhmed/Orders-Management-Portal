@extends('layouts.master_layout')
@section('title', 'View User')

@section('content')

<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
        @include('layouts.breadcrumbs')
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card bg-white rounded-10 border border-white mb-4">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20"
                    style="border-bottom:2px solid #E0E0E0;">
                    <h3 class="mb-0">View User</h3>

                    {{-- <a href="{{ route('users.index') }}" class="btn btn-light border fw-normal fs-15">
                        Back
                    </a> --}}
                </div>

                {{-- User Profile --}}
                <div class="d-flex align-items-center my-3 ms-2 px-3">
                    <div class="flex-shrink-0">

                        @if ($user->profile_image)
                            <img src="{{ asset('storage/' . $user->profile_image) }}"
                                style="width: 80px; height: 80px; object-fit: cover;"
                                class="rounded-circle border border-2 border-primary"
                                alt="{{ $user->name }}">
                        @else
                            <div class="rounded-circle border border-2 border-primary bg-primary bg-opacity-10 d-flex align-items-center justify-content-center text-primary fw-bold"
                                style="width: 80px; height: 80px; font-size: 28px;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif

                    </div>

                    <div class="flex-grow-1 ms-3 position-relative top-2">
                        <h3 class="mb-1">{{ $user->name }}</h3>
                        <span class="fs-16 text-muted d-block">{{ $user->email }}</span>

                        @if ($user->status === 'active')
                            <span
                                class="text-success bg-success bg-opacity-10 fs-14 fw-medium d-inline-block px-3 py-1 rounded-pill mt-2">
                                Active
                            </span>
                        @elseif ($user->status === 'inactive')
                            <span
                                class="text-warning bg-warning bg-opacity-10 fs-14 fw-medium d-inline-block px-3 py-1 rounded-pill mt-2">
                                Inactive
                            </span>
                        @else
                            <span
                                class="text-danger bg-danger bg-opacity-10 fs-14 fw-medium d-inline-block px-3 py-1 rounded-pill mt-2">
                                Suspended
                            </span>
                        @endif
                    </div>
                </div>

                {{-- User Details --}}
                <div class="px-4 pb-4">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                                <span class="text-muted fs-13 d-block mb-1">Username</span>
                                <h6 class="mb-0">{{ $user->username ?? '—' }}</h6>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                                <span class="text-muted fs-13 d-block mb-1">Phone</span>
                                <h6 class="mb-0">{{ $user->phone_number ?? '—' }}</h6>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                                <span class="text-muted fs-13 d-block mb-1">Gender</span>
                                <h6 class="mb-0">{{ $user->gender ?? '—' }}</h6>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                                <span class="text-muted fs-13 d-block mb-1">Department</span>
                                <h6 class="mb-0">{{ $user->department?->name ?? '—' }}</h6>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                                <span class="text-muted fs-13 d-block mb-1">Role</span>
                                <h6 class="mb-0">
                                    {{ $user->primaryRole?->name ?? \Spatie\Permission\Models\Role::find($user->role_id)?->name ?? '—' }}
                                </h6>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                                <span class="text-muted fs-13 d-block mb-1">Level</span>
                                <h6 class="mb-0">{{ $user->level ?? '—' }}</h6>
                            </div>
                        </div>

                        {{-- <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                                <span class="text-muted fs-13 d-block mb-1">Client Company</span>
                                <h6 class="mb-0">{{ $user->client_company ?? '—' }}</h6>
                            </div>
                        </div> --}}

                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                                <span class="text-muted fs-13 d-block mb-1">Status</span>

                                @if ($user->status === 'active')
                                    <h6 class="mb-0 text-success">Active</h6>
                                @elseif ($user->status === 'inactive')
                                    <h6 class="mb-0 text-warning">Inactive</h6>
                                @else
                                    <h6 class="mb-0 text-danger">Suspended</h6>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                                <span class="text-muted fs-13 d-block mb-1">Bio</span>
                                <h6 class="mb-0">{{ $user->bio ?? 'No bio available.' }}</h6>
                            </div>
                        </div>

                        @if ($user->suspend_reason && $user->status === 'suspend')
                            <div class="col-md-12">
                                <div class="border rounded-3 p-3 h-100 bg-danger bg-opacity-10 border-danger border-opacity-25">
                                    <span class="text-danger fs-13 d-block mb-1">Suspend Reason</span>
                                    <h6 class="mb-0 text-danger">{{ $user->suspend_reason }}</h6>
                                </div>
                            </div>
                        @endif

                    </div>

                    {{-- Permissions --}}
                    <div class="mt-4">
                        <h5 class="mb-3">Permissions</h5>

                        <div class="d-flex flex-wrap gap-2">
                            @forelse($user->getAllPermissions() as $perm)
                                <span
                                    class="badge rounded-pill text-primary bg-primary bg-opacity-10 border border-primary border-opacity-25 px-3 py-2 fs-12">
                                    {{ $perm->name }}
                                </span>
                            @empty
                                <span class="text-muted fs-14">No permissions assigned</span>
                            @endforelse
                        </div>
                    </div>

                    {{-- Bottom Back Button --}}
                    <div class="mt-4">
                        <a href="{{ route('users.index') }}" class="btn btn-light border fw-normal fs-15">
                            Back
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection
