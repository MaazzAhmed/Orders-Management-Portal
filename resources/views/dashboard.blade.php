{{-- $meta_title = 'Dashboard';
$meta_desc = 'This is Dashboard Page of Portal';
require_once './includes/header.php'; --}}

@extends('layouts.master_layout')
@section('title', 'Dashboard')
@section('content')
    <style>
        .textov-oneline {
            display: inline-block;
            max-width: 600px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>


    <!-- Start Main Content Area -->

    @include('layouts.breadcrumbs')
    <div class="main-content-container overflow-hidden">
        <div class="row">
            <div class="col-xxl-6 col-xxxl-12">
                <div class="card bg-white p-20 pb-0 rounded-10 border border-white mb-4">
                    <h3 class="mb-20">Orders Overview</h3>
                    <div class="row" style="--bs-gutter-x: 20px;">
                        <!-- box 1 -->
                        <div class="col-md-4">
                            <div class="card bg-body-bg p-20 rounded-10 border border-white mb-20">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">Done Orders</h3>
                                        <h2 class="fs-26 fw-medium mb-0 lh-1">{{ $orderStats['done'] }}</h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <div class="bg-primary text-center rounded-circle d-block for-mobile-width"
                                            style="width: 75px; height: 75px; line-height: 75px;">
                                            <i class="ri-checkbox-circle-line text-white fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- box 2 -->
                        <div class="col-md-4">
                            <div class="card bg-body-bg p-20 rounded-10 border border-white mb-20">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">On Hold Orders</h3>
                                        <h2 class="fs-26 fw-medium mb-0 lh-1">{{ $orderStats['on_hold'] }}</h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <div class="bg-warning text-center rounded-circle d-block for-mobile-width"
                                            style="width: 75px; height: 75px; line-height: 75px;">
                                            <i class="ri-pause-circle-fill text-white fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- box 3 -->
                        <div class="col-md-4">
                            <div class="card bg-body-bg p-20 rounded-10 border border-white mb-20">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">Active Orders</h3>
                                        <h2 class="fs-26 fw-medium mb-0 lh-1">{{ $orderStats['active'] }}</h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <div class="bg-success text-center rounded-circle d-block for-mobile-width"
                                            style="width: 75px; height: 75px; line-height: 75px;">
                                            <i class="ri-flashlight-line text-white fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- box 4 -->
                        <div class="col-md-4">
                            <div class="card bg-body-bg p-20 rounded-10 border border-white mb-20">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">Cancelled Orders</h3>
                                        <h2 class="fs-26 fw-medium mb-0 lh-1">{{ $orderStats['cancelled'] }}</h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <div class="bg-danger text-center rounded-circle d-block for-mobile-width"
                                            style="width: 75px; height: 75px; line-height: 75px;">
                                            <i class="ri-close-circle-line text-white fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- box 5 -->
                        <div class="col-md-4">
                            <div class="card bg-body-bg p-20 rounded-10 border border-white mb-20">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">Revision Orders</h3>
                                        <h2 class="fs-26 fw-medium mb-0 lh-1">{{ $orderStats['revision'] }}</h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <div class="bg-info text-center rounded-circle d-block for-mobile-width"
                                            style="width: 75px; height: 75px; line-height: 75px;">
                                            <i class="ri-edit-2-line text-white fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- box 6 -->
                        <div class="col-md-4">
                            <div class="card bg-body-bg p-20 rounded-10 border border-white mb-20">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">Overall Orders</h3>
                                        <h2 class="fs-26 fw-medium mb-0 lh-1">{{ $orderStats['overall'] }}</h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <div class="bg-info text-center rounded-circle d-block for-mobile-width"
                                            style="width: 75px; height: 75px; line-height: 75px;">
                                            <i class="ri-bar-chart-box-line text-white fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xxl-12 col-lg-12">
                <div class="card bg-white rounded-10 border border-white mb-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
                        <h3>Order That Will Deliver Today..</h3>
                        <p class="text-end text-black"><?php
                        date_default_timezone_set('Asia/Karachi');
                        echo date('d-M-Y / D / h :i A'); ?></p>
                    </div>

                    <div class="default-table-area mx-minus-1 table-contact-list">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th scope="col" class="fw-medium">Order ID</th>
                                        <th scope="col" class="fw-medium">Order TItle</th>
                                        <th scope="col" class="fw-medium">Department</th>
                                        <th scope="col" class="fw-medium">Assigned Users</th>
                                        <th scope="col" class="fw-medium">Status</th>
                                        <th scope="col" class="fw-medium">Start Date</th>
                                        <th scope="col" class="fw-medium">Deadline</th>
                                        <th scope="col" class="fw-medium">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orders as $order)
                                        <tr>
                                            <td class="text-body">{{ $order->order_id }}</td>

                                            <td class="text-body">
                                                <a href="{{ route('orders.show', $order->id) }}"
                                                    class="text-decoration-none textov-oneline">
                                                    {{ $order->order_title }}
                                                </a>
                                            </td>

                                            <td class="text-secondary">
                                                {{ optional($order->department)->name ?? 'N/A' }}
                                            </td>

                                            <td class="text-secondary">
                                                @if ($order->teamMembers->count())
                                                    <ul class="p-0 mb-12 list-unstyled d-flex">
                                                        @foreach ($order->teamMembers->take(5) as $member)
                                                            <li style="margin-right: -13px;">
                                                                <img src="{{ $member->profile_image_url }}"
                                                                    class="rounded-circle border border-white border-2"
                                                                    style="width: 42px; height: 42px; object-fit: cover;"
                                                                    alt="{{ $member->name }}" data-bs-toggle="tooltip"
                                                                    data-bs-placement="top"
                                                                    data-bs-title="{{ $member->name }}">
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <span class="text-muted">Not Assigned</span>
                                                @endif
                                            </td>

                                            <td class="px-0">
                                                @php
                                                    $statusClass = match ($order->status) {
                                                        'Done' => 'success',
                                                        'On Hold' => 'warning',
                                                        'Cancelled' => 'danger',
                                                        'Revision' => 'info',
                                                        default => 'success',
                                                    };
                                                @endphp

                                                <span
                                                    class="text-{{ $statusClass }} bg-{{ $statusClass }} bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                    {{ $order->status }}
                                                </span>
                                            </td>

                                            <td class="text-body">
                                                {{ optional($order->start_date)->format('d M, Y') ?? optional($order->created_at)->format('d M, Y') }}
                                            </td>

                                            <td class="text-body">
                                                {{ optional($order->deadline)->format('d M, Y h:i A') ?? 'N/A' }}
                                            </td>

                                            <td>
                                                @if (auth()->user()->hasRole('Freelancer') && $order->open_to_freelancers)
                                                    <div class="d-flex gap-2">
                                                        <button type="button" class="btn btn-sm btn-primary"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#freelancerOrderDetails{{ $order->id }}">
                                                            Details
                                                        </button>

                                                        <form action="{{ route('freelancer.orders.accept', $order->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success"
                                                                onclick="return confirm('Are you sure you want to accept this order?')">
                                                                Accept
                                                            </button>
                                                        </form>

                                                        <form action="{{ route('freelancer.orders.reject', $order->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Are you sure you want to reject this order?')">
                                                                Reject
                                                            </button>
                                                        </form>
                                                    </div>

                                                    <div class="modal fade"
                                                        id="freelancerOrderDetails{{ $order->id }}" tabindex="-1"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                                            <div class="modal-content bg-white">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">
                                                                        Order Details - {{ $order->order_id }}
                                                                    </h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"></button>
                                                                </div>

                                                                <div class="modal-body text-start" style="direction:ltr;">
<h6 class="fw-bold mb-2 text-start">Order Title</h6>                                                                    <p>{{ $order->order_title }}</p>

<h6 class="fw-bold mb-2 text-start">Description</h6>                                                                    <div class="border rounded p-3 mb-3 text-start"
    style="max-height:220px; overflow-y:auto; direction:ltr; text-align:left;">
                                                                        {!! $order->description ?: '<span class="text-muted">No description added.</span>' !!}
                                                                    </div>

<h6 class="fw-bold mb-2 text-start">Order Files</h6>
                                                                    @if ($order->files->count())
                                                                        <div class="table-responsive">
                                                                            <table class="table align-middle">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>File</th>
                                                                                        <th>Description</th>
                                                                                        <th>Download</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    @foreach ($order->files as $file)
                                                                                        @php
                                                                                            $fileId = \Illuminate\Support\Str::between(
                                                                                                $file->file_url,
                                                                                                '/d/',
                                                                                                '/',
                                                                                            );
                                                                                        @endphp

                                                                                        <tr>
                                                                                            <td>{{ $file->file_name_user ?: $file->file_name }}
                                                                                            </td>
                                                                                            <td>{{ $file->file_description ?? 'N/A' }}
                                                                                            </td>
                                                                                            <td>
                                                                                                @if ($file->file_url)
                                                                                                    <a href="https://drive.google.com/uc?export=download&id={{ $fileId }}"
                                                                                                        class="btn btn-sm btn-primary text-white">
                                                                                                        Download
                                                                                                    </a>
                                                                                                @else
                                                                                                    <span
                                                                                                        class="text-muted">No
                                                                                                        file</span>
                                                                                                @endif
                                                                                            </td>
                                                                                        </tr>
                                                                                    @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    @else
                                                                        <p class="text-muted mb-0">No files uploaded.</p>
                                                                    @endif
                                                                </div>

                                                                <div class="modal-footer">
                                                                    <button type="button"
                                                                        class="btn btn-danger text-white"
                                                                        data-bs-dismiss="modal">
                                                                        Close
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <a href="{{ route('orders.show', $order->id) }}"
                                                        class="btn btn-sm btn-primary">
                                                        View
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                No orders found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div
                            class="d-flex justify-content-center justify-content-sm-between align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                            <span class="fs-15">Showing 1 to 5 of 50 entries</span>

                            <nav class="custom-pagination" aria-label="Page navigation example">
                                <ul class="pagination mb-0 justify-content-center">
                                    <li class="page-item"><button class="page-link icon" aria-label="Previous"><i
                                                class="material-symbols-outlined">west</i></button></li>
                                    <li class="page-item"><button class="page-link active">1</button></li>
                                    <li class="page-item"><button class="page-link">2</button></li>
                                    <li class="page-item"><button class="page-link">3</button></li>
                                    <li class="page-item"><button class="page-link icon" aria-label="Next"><i
                                                class="material-symbols-outlined">east</i></button></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xxl-6 col-xxxl-12">
                <div class="card bg-white p-20 pb-0 rounded-10 border border-white mb-4">
                    <h3 class="mb-20">System Users</h3>
                    <div class="row" style="--bs-gutter-x: 20px;">
                        <!-- box 1 -->
                        <div class="col-md-4">
                            <div class="card bg-body-bg p-20 rounded-10 border border-white mb-20">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">Total Users</h3>
                                        <h2 class="fs-26 fw-medium mb-0 lh-1">{{ $userStats['total'] }}</h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <div class="bg-primary text-center rounded-circle d-block for-mobile-width"
                                            style="width: 75px; height: 75px; line-height: 75px;">
                                            <i class="ri-group-line text-white fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- box 2 -->
                        <div class="col-md-4">
                            <div class="card bg-body-bg p-20 rounded-10 border border-white mb-20">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">Total Active Users</h3>
                                        <h2 class="fs-26 fw-medium mb-0 lh-1">{{ $userStats['active'] }}</h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <div class="bg-success text-center rounded-circle d-block for-mobile-width"
                                            style="width: 75px; height: 75px; line-height: 75px;">
                                            <i class="ri-checkbox-circle-line text-white fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- box 3 -->
                        <div class="col-md-4">
                            <div class="card bg-body-bg p-20 rounded-10 border border-white mb-20">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">Total Ban Users</h3>
                                        <h2 class="fs-26 fw-medium mb-0 lh-1">{{ $userStats['ban'] }}</h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <div class="bg-danger text-center rounded-circle d-block for-mobile-width"
                                            style="width: 75px; height: 75px; line-height: 75px;">
                                            <i class="ri-user-unfollow-line text-white fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- box 4 -->
                        <div class="col-md-4">
                            <div class="card bg-body-bg p-20 rounded-10 border border-white mb-20">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">Total Admins</h3>
                                        <h2 class="fs-26 fw-medium mb-0 lh-1">{{ $userStats['admins'] }}</h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <div class="bg-info text-center rounded-circle d-block for-mobile-width"
                                            style="width: 75px; height: 75px; line-height: 75px;">
                                            <i class="ri-shield-user-line text-white fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- box 5 -->
                        <div class="col-md-4">
                            <div class="card bg-body-bg p-20 rounded-10 border border-white mb-20">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">Total Writers</h3>
                                        <h2 class="fs-26 fw-medium mb-0 lh-1">{{ $userStats['writers'] }}</h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <div class="bg-info text-center rounded-circle d-block for-mobile-width"
                                            style="width: 75px; height: 75px; line-height: 75px;">
                                            <i class="ri-file-list-3-line text-white fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- box 6 -->
                        <div class="col-md-4">
                            <div class="card bg-body-bg p-20 rounded-10 border border-white mb-20">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">Total Departments</h3>
                                        <h2 class="fs-26 fw-medium mb-0 lh-1">{{ $userStats['departments'] }}</h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <div class="bg-info text-center rounded-circle d-block for-mobile-width"
                                            style="width: 75px; height: 75px; line-height: 75px;">
                                            <i class="ri-briefcase-line text-white fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
