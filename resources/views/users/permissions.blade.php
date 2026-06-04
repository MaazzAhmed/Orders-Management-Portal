@extends('layouts.master_layout')

@section('title', 'Permissions')

@section('content')

<div class="main-content-container overflow-hidden">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">

        <h3 class="mb-0">Manage Permissions - {{ $user->name }}</h3>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">

                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
                        <i class="ri-home-8-line fs-15 text-primary me-1"></i>
                        <span class="text-body fs-14 hover">Dashboard</span>
                    </a>
                </li>

                <li class="breadcrumb-item active">
                    <span>Users</span>
                </li>

                <li class="breadcrumb-item active">
                    <span class="text-secondary">Permissions</span>
                </li>

            </ol>
        </nav>
    </div>

    {{-- Card --}}
    <div class="row">
        <div class="col-md-12">

            <div class="card bg-white rounded-10 border border-white mb-4">

                {{-- Top Bar --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20"
                     style="border-bottom:2px solid #E0E0E0;">

                    <h3>Permissions</h3>

                </div>

                <div class="default-table-area mx-minus-1">
                    <div class="table-responsive">

                        <form method="POST" action="{{ route('users.permissions.update', $user->id) }}">
                            @csrf

                            <table class="table align-middle">

                                <thead>
                                    <tr>
                                        <th class="fw-medium border-top-0">Module</th>
                                        <th class="fw-medium border-top-0">Allow</th>
                                        <th class="fw-medium border-top-0 text-start">Disallow</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    {{-- ================= ORDER ================= --}}
                                    <!-- <tr>
                                        <td colspan="3" class="text-body fw-semibold">Order Permissions</td>
                                    </tr> -->

                                    @foreach([
                                        'create_order' => 'Create Order',
                                        'view_order' => 'View Order',
                                        'edit_order' => 'Edit Order',
                                        'send_order_chat_message' => 'Send Chat Message',
                                        'view_order_chat' => 'View Order Chat',
                                        'upload_order_files' => 'Upload Files',
                                        'view_download_order_files' => 'Download Files',
                                        'create_order_task' => 'Create Task',
                                        'edit_order_task' => 'Edit Task',
                                        'add_team_member_to_order' => 'Add Member',
                                        'view_team_members_in_order' => 'View Members',
                                        'remove_team_member_from_order' => 'Remove Member',
                                        'change_order_status' => 'Change Status',
                                    ] as $perm => $label)

                                    <tr>
                                        <td class="text-body">{{ $label }}</td>

                                        <td class="text-body">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       name="perm[{{ $perm }}]"
                                                       value="1"
                                                       {{ $user->hasPermissionTo($perm) ? 'checked' : '' }}>
                                            </div>
                                        </td>

                                        <td class="text-body text-start">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       name="perm[{{ $perm }}]"
                                                       value="0"
                                                       {{ !$user->hasPermissionTo($perm) ? 'checked' : '' }}>
                                            </div>
                                        </td>
                                    </tr>

                                    @endforeach


                                    {{-- ================= USERS ================= --}}
                                    <!-- <tr>
                                        <td colspan="3" class="text-body fw-semibold">User Permissions</td>
                                    </tr> -->

                                    @foreach([
                                        'view_users' => 'View Users',
                                        'view_user_details' => 'View Details',
                                        'create_user' => 'Create User',
                                        'edit_user' => 'Edit User',
                                        'activate_deactivate_user' => 'Activate/Deactivate',
                                        'delete_user' => 'Delete User',
                                    ] as $perm => $label)

                                    <tr>
                                        <td class="text-body">{{ $label }}</td>

                                        <td class="text-body">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       name="perm[{{ $perm }}]"
                                                       value="1"
                                                       {{ $user->hasPermissionTo($perm) ? 'checked' : '' }}>
                                            </div>
                                        </td>

                                        <td class="text-body text-start">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       name="perm[{{ $perm }}]"
                                                       value="0"
                                                       {{ !$user->hasPermissionTo($perm) ? 'checked' : '' }}>
                                            </div>
                                        </td>
                                    </tr>

                                    @endforeach

                                </tbody>

                            </table>

                            {{-- Buttons --}}
                            <div class="col-lg-12">
                                <div class="d-flex justify-content-end gap-3 my-3 me-3">

                                    <a href="{{ route('users.index') }}"
                                       class="btn btn-danger fw-normal text-white">
                                        Cancel
                                    </a>

                                    <button type="submit"
                                            class="btn btn-primary fw-normal text-white">
                                        Save Changes
                                    </button>

                                </div>
                            </div>

                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection