@extends('layouts.master_layout')
@section('title', 'View Users')

@section('content')

    <div class="main-content-container overflow-hidden">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            @include('layouts.breadcrumbs')
        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">

                <form method="GET" action="{{ route('users.index') }}" class="d-flex align-items-center flex-wrap gap-2 m-0">

                    {{-- Normal Search --}}
                    <div class="table-src-form position-relative m-0">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control w-350"
                            placeholder="Search name, email, role, department...">

                        <div
                            class="src-btn position-absolute top-50 start-0 translate-middle-y bg-transparent p-0 border-0">
                            <span class="material-symbols-outlined">search</span>
                        </div>
                    </div>

                    {{-- Status Search Dropdown --}}
                    <div class="m-0">
                        <select name="status" class="form-control" style="width: 220px;">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            {{-- <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option> --}}
                            <option value="suspend" {{ request('status') == 'suspend' ? 'selected' : '' }}>
                                Suspended
                            </option>
                        </select>
                    </div>


                    {{-- Visible Search Button --}}
                    <button type="submit"
                        class="btn btn-sm bg-primary text-white fw-normal fs-15 d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined fs-18">search</span>
                        Search
                    </button>

                    @if (request('search') || request('status'))
                        <a href="{{ route('users.index') }}" class="btn btn-light border fw-normal fs-15">
                            Reset
                        </a>
                    @endif

                </form>


                @if (auth()->user()->hasRole('Admin') || auth()->user()->can('create_user'))
                    <a href="{{ route('register') }}" class="btn bg-primary bg-opacity-10 fw-normal fs-16 text-primary">
                        + Add New User
                    </a>
                @endif

            </div>

            {{-- Table --}}
            <div class="default-table-area mx-minus-1">
                <div class="table-responsive">

                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th class="fw-medium">#</th>
                                <th class="fw-medium">User</th>
                                <th class="fw-medium">Role</th>
                                <th class="fw-medium">Department</th>
                                <th class="fw-medium">Status</th>

                                @php
                                    $hasSuspendedUsers = $users->contains(function ($user) {
                                        return $user->suspend_reason && $user->status === 'suspend';
                                    });
                                @endphp

                                @if ($hasSuspendedUsers)
                                    <th class="fw-medium">Suspend Reason</th>
                                @endif

                                <th class="fw-medium text-start">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($users as $user)
                                <tr>

                                    <td class="text-body">{{ $user->id }}</td>

                                    {{-- USER --}}
                                    <td>
                                        <div class="d-flex align-items-center">

                                            <div class="flex-shrink-0">
                                                @if ($user->profile_image)
                                                    <img src="{{ asset('storage/' . $user->profile_image) }}"
                                                        class="rounded-circle" style="width:35px;height:35px;">
                                                @else
                                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                        style="width:35px;height:35px;">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="flex-grow-1 ms-12">
                                                <h4 class="fw-medium fs-16 mb-0">{{ $user->name }}</h4>
                                                <span>{{ $user->email }}</span>
                                            </div>

                                        </div>
                                    </td>

                                    {{-- ROLE --}}
                                    <td class="text-body">
                                        {{ \Spatie\Permission\Models\Role::find($user->role_id)?->name ?? '—' }}
                                    </td>

                                    {{-- DEPARTMENT --}}
                                    <td class="text-body">
                                        {{ $user->department?->name ?? '—' }}
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="text-body">

                                        @if ($user->status === 'active')
                                            <span
                                                class="text-success bg-success bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                Active
                                            </span>
                                        @elseif($user->status === 'inactive')
                                            <span
                                                class="text-warning bg-warning bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                Inactive
                                            </span>
                                        @else
                                            <span
                                                class="text-danger bg-danger bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                Suspended
                                            </span>
                                        @endif

                                    </td>

                                    {{-- SUSPEND REASON --}}
                                    @if ($hasSuspendedUsers)
                                        <td class="text-body">
                                            @if ($user->status === 'suspend' && $user->suspend_reason)
                                                {{ $user->suspend_reason }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                    @endif

                                    {{-- ACTIONS --}}
                                    <td class="text-body">

                                        <div class="d-flex gap-2">

                                            @if (auth()->user()->hasRole('Admin') || auth()->user()->can('edit_user'))
                                                <a href="{{ route('users.permissions.edit', $user->id) }}"
                                                    class="bg-transparent p-0 border-0 hover-text-success"
                                                    data-bs-toggle="tooltip" title="Permissions">
                                                    <i class="material-symbols-outlined fs-16">admin_panel_settings</i>
                                                </a>

                                                <a href="{{ route('users.edit', $user->id) }}"
                                                    class="bg-transparent p-0 border-0 hover-text-success"
                                                    data-bs-toggle="tooltip" title="Edit">
                                                    <i class="material-symbols-outlined fs-16">edit</i>
                                                </a>
                                            @endif

                                            @if (auth()->user()->hasRole('Admin') || auth()->user()->can('delete_user'))
                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                                    class="delete-user-form d-inline">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="button"
                                                        class="bg-transparent p-0 border-0 hover-text-danger btn-delete-user"
                                                        data-id="{{ $user->id }}">
                                                        <i
                                                            class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if (auth()->user()->hasRole('Admin') || auth()->user()->can('view_user_details'))
                                                <a href="{{ route('users.show', $user->id) }}"
                                                    class="bg-transparent p-0 border-0" data-bs-toggle="tooltip"
                                                    title="View">
                                                    <i class="material-symbols-outlined fs-16 text-primary">visibility</i>
                                                </a>
                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No users found.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>

                </div>

                {{-- Pagination --}}
                <div
                    class="d-flex justify-content-center justify-content-sm-between align-items-center flex-wrap gap-2 p-20 pt-15">
                    <span class="fs-15">
                        {{ $users->links() }}
                    </span>
                </div>

            </div>
        </div>
    </div>

    {{-- SweetAlert --}}
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    position: "top-end",
                    icon: "success",
                    title: @json(session('success')),
                    showConfirmButton: false,
                    timer: 2000,
                    toast: true
                });
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    position: "top-end",
                    icon: "error",
                    title: @json(session('error')),
                    showConfirmButton: false,
                    timer: 2500,
                    toast: true
                });
            });
        </script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.btn-delete-user').forEach(button => {
                button.addEventListener('click', function() {

                    let form = this.closest('form');

                    Swal.fire({
                        title: "Are you sure?",
                        text: "This user will be permanently deleted!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#6c757d",
                        confirmButtonText: "Yes, delete it!",
                        cancelButtonText: "Cancel"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });

                });
            });

        });
    </script>
@endsection
