@extends('layouts.master_layout')
@section('title', 'View Orders')

@section('content')

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">


    <style>
        .textov-twoaldcc {
            white-space: normal !important;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
            overflow: hidden;
            width: 400px;
        }

        .order-table-avatar {
            width: 42px;
            height: 42px;
            object-fit: cover;
        }

        .order-action-form {
            display: inline-block;
            margin: 0;
            padding: 0;
        }

        .order-action-btn {
            background: transparent;
            border: 0;
            padding: 0;
            line-height: 1;
        }

        .pagination {
            margin-bottom: 0;
        }

        /* @media (max-width: 768px) {
                    .textov-oneline {
                        max-width: 220px;
                    }
                } */
        /* table CSS  */
        .table-contact-list table td,
        .table-contact-list table th {
            white-space: nowrap;
        }

        .table-filter-btns .btn {
            height: 42px;
            white-space: nowrap;
        }

        .filter-action-btns {
            flex-wrap: nowrap;
        }

        .filter-action-btns .btn {
            height: 42px;
            padding: 0 16px;
            white-space: nowrap;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* end  */
    </style>

    <div class="main-content-container overflow-hidden">
        @include('layouts.breadcrumbs')

        <div class="card bg-white rounded-10 border border-white mb-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
                <div>
                    <h3 class="mb-0">All Orders</h3>
                    {{-- <small class="text-muted">
                    Manage and view orders based on your role access.
                </small> --}}
                </div>

                @if (auth()->user()->hasRole('Admin') || auth()->user()->can('create_order'))
                    <a href="{{ route('orders.create') }}" class="btn bg-primary bg-opacity-10 fw-normal fs-16 text-primary">
                        + Add New Order
                    </a>
                @endif
            </div>

            {{-- @if (session('success'))
                <div class="alert alert-success mx-20 mb-3">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger mx-20 mb-3">
                    {{ session('error') }}
                </div>
            @endif --}}

            <div class="default-table-area mx-minus-1 table-contact-list">
                <!-- Modern Filter Bar Start -->
                <form method="GET" action="{{ route('orders.index') }}">
                    <div class="card border-0 bg-white mb-3">
                        <div class="card-body p-3">

                            <div class="row g-2 align-items-end">

                                <!-- Search -->
                                <div class="col-lg-4 col-md-6">
                                    <label class="form-label small text-muted mb-1">Search</label>

                                    <div class="input-group input-group-sm h-100">
                                        <span class="input-group-text bg-white">
                                            <i class="ri-search-line text-muted"></i>
                                        </span>

                                        <input type="text" name="search" value="{{ request('search') }}"
                                            class="form-control" placeholder="Search order id, title, department...">
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-lg-2 col-md-6">
                                    <label class="form-label small text-muted mb-1">Status</label>

                                    <select name="status" class="form-select form-control">
                                        <option value="">All Status</option>

                                        @foreach (['Done', 'On Hold', 'Active', 'Cancelled', 'Revision'] as $status)
                                            <option value="{{ $status }}"
                                                {{ request('status') == $status ? 'selected' : '' }}>
                                                {{ $status }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Date Range -->
                                <div class="col-lg-3 col-md-6">
                                    <label class="form-label small text-muted mb-1">Date Range</label>

                                    <div class="input-group h-100">
                                        <span class="input-group-text bg-white">
                                            <i class="ri-calendar-line text-muted"></i>
                                        </span>

                                        <input type="text" id="orderDateRange_v1" name="date_range"
                                            value="{{ request('date_range') }}" class="form-control"
                                            placeholder="Select date range">
                                    </div>
                                </div>

                                <!-- Count -->
                                <div class="col-lg-1 col-md-6">
                                    <label class="form-label small text-muted mb-1">Show</label>

                                    <select name="per_page" class="form-select form-control" onchange="this.form.submit()">
                                        @foreach ([10, 25, 50, 100] as $size)
                                            <option value="{{ $size }}"
                                                {{ (int) request('per_page', 10) === $size ? 'selected' : '' }}>
                                                {{ $size }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Buttons -->
                                <!-- Buttons -->
                                <div class="col-lg-2 col-md-12">
                                    <label class="form-label small text-muted mb-1 d-block opacity-0">
                                        Action
                                    </label>

                                    <div class="d-flex gap-2 filter-action-btns">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="ri-search-line"></i>

                                        </button>

                                        <a href="{{ route('orders.index') }}" class="btn btn-light">
                                           <i class="ri-close-large-line"></i>
                                        </a>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </form>
                <!-- Modern Filter Bar End -->
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th scope="col" class="fw-medium">Order ID</th>
                                <th scope="col" class="fw-medium">Order Title</th>
                                <th scope="col" class="fw-medium">Department</th>
                                {{-- <th scope="col" class="fw-medium">Service</th> --}}

                                @if (auth()->user()->hasRole('Admin') || auth()->user()->can('view_team_members_in_order'))
                                    <th scope="col" class="fw-medium">Team Members</th>
                                @endif
                                <th scope="col" class="fw-medium">Progress</th>
                                <th scope="col" class="fw-medium">Status</th>
                                <th scope="col" class="fw-medium">Start Date</th>
                                <th scope="col" class="fw-medium">Deadline</th>
                                <th scope="col" class="fw-medium text-start">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td class="text-body">
                                        {{ $order->order_id ?? '#' . $order->id }}
                                    </td>

                                    <td class="text-body">
                                        @if (auth()->user()->hasRole('Admin') || auth()->user()->can('view_order'))
                                            <a href="{{ route('orders.show', $order->id) }}"
                                                class="text-decoration-none textov-twoaldcc">
                                                {{ $order->order_title }}
                                            </a>
                                        @else
                                            <span class="textov-twoaldcc">
                                                {{ $order->order_title }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-secondary">
                                        <span
                                            class="text-info bg-info bg-opacity-10 fs-14 fw-normal d-inline-block default-badge text-transform-capitalize">
                                            {{ optional($order->department)->name ?? 'N/A' }}
                                        </span>
                                    </td>

                                    {{-- <td class="text-body">
                                        {{ $order->service_type ?? 'N/A' }}
                                    </td> --}}
                                    @if (auth()->user()->hasRole('Admin') || auth()->user()->can('view_team_members_in_order'))
                                        <td>
                                            @if ($order->teamMembers->count())
                                                <ul class="ps-0 mb-0 list-unstyled d-flex user-img-position-for-table">
                                                    @foreach ($order->teamMembers->take(5) as $member)
                                                        <li style="margin-right: -13px;">
                                                            <img src="{{ $member->profile_image_url }}"
                                                                class="rounded-circle border border-2 border-white order-table-avatar"
                                                                alt="{{ $member->name }}" data-bs-toggle="tooltip"
                                                                data-bs-placement="top"
                                                                data-bs-title="{{ $member->name }}{{ $member->pivot->assigned_role ? ' - ' . $member->pivot->assigned_role : '' }}">
                                                        </li>
                                                    @endforeach

                                                    @if ($order->teamMembers->count() > 5)
                                                        <li style="margin-left: 6px;">
                                                            <span
                                                                class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-muted border border-2 border-white"
                                                                style="width:42px;height:42px;font-size:12px;"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                data-bs-title="{{ $order->teamMembers->count() - 5 }} more members">
                                                                +{{ $order->teamMembers->count() - 5 }}
                                                            </span>
                                                        </li>
                                                    @endif
                                                </ul>
                                            @else
                                                <span class="text-muted">Not Assigned</span>
                                            @endif
                                        </td>
                                    @endif
                                    <td>
                                        @php
                                            $progress = (int) ($order->progress ?? 0);

                                            $progressClass = match (true) {
                                                $progress >= 80 => 'success',
                                                $progress >= 50 => 'warning',
                                                $progress >= 25 => 'info',
                                                default => 'danger',
                                            };
                                        @endphp

                                        <div class="d-flex align-items-center" style="width: 130px;">
                                            <div class="flex-shrink-0">
                                                <span class="fs-14 text-body text-start d-block">
                                                    {{ $progress }}%
                                                </span>
                                            </div>

                                            <div class="flex-grow-1 ms-12">
                                                <div class="progress bg-light rounded-0" role="progressbar"
                                                    aria-valuenow="{{ $progress }}" aria-valuemin="0"
                                                    aria-valuemax="100" style="height: 5px;">
                                                    <div class="progress-bar bg-{{ $progressClass }} rounded-0"
                                                        style="width: {{ $progress }}%; height: 5px;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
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
                                        {{ optional($order->start_date)->format('d M, Y') ?? (optional($order->created_at)->format('d M, Y') ?? 'N/A') }}
                                    </td>

                                    <td class="text-body">
                                        {{ optional($order->deadline)->format('d M, Y h:i A') ?? 'N/A' }}
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-start align-items-center" style="gap: 12px;">

                                            @if (auth()->user()->hasRole('Admin') || auth()->user()->can('view_order'))
                                                <a href="{{ route('orders.show', $order->id) }}"
                                                    class="bg-transparent p-0 border-0" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" data-bs-title="View">
                                                    <i class="material-symbols-outlined fs-16 fw-normal text-primary">
                                                        visibility
                                                    </i>
                                                </a>
                                            @endif

                                            @if (auth()->user()->hasRole('Admin') || auth()->user()->can('edit_order'))
                                                <a href="{{ route('orders.edit', $order->id) }}"
                                                    class="bg-transparent p-0 border-0" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" data-bs-title="Edit">
                                                    <i class="material-symbols-outlined fs-16 fw-normal text-warning">
                                                        edit
                                                    </i>
                                                </a>
                                            @endif

                                            @if (auth()->user()->hasRole('Admin') || auth()->user()->can('delete_order'))
                                                <form action="{{ route('orders.destroy', $order->id) }}" method="POST"
                                                    class="order-action-form delete-order-form">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="order-action-btn hover-text-danger"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        data-bs-title="Delete">
                                                        <i class="material-symbols-outlined fs-16 fw-normal text-body">
                                                            delete
                                                        </i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if (
                                                !auth()->user()->hasRole('Admin') &&
                                                    !auth()->user()->can('view_order') &&
                                                    !auth()->user()->can('edit_order') &&
                                                    !auth()->user()->can('delete_order'))
                                                <span class="text-muted">No action</span>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-4">
                                        No orders found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div
                    class="d-flex justify-content-center justify-content-sm-between align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                    <span class="fs-15">
                        Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of
                        {{ $orders->total() }} entries
                    </span>

                    <nav class="custom-pagination" aria-label="Page navigation example">
    <ul class="pagination mb-0 justify-content-center">

        <li class="page-item {{ $orders->onFirstPage() ? 'disabled' : '' }}">
            <a class="page-link icon" href="{{ $orders->previousPageUrl() ?: '#' }}">
                <i class="material-symbols-outlined">west</i>
            </a>
        </li>

        @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
            <li class="page-item">
                <a class="page-link {{ $orders->currentPage() == $page ? 'active' : '' }}"
                   href="{{ $url }}">
                    {{ $page }}
                </a>
            </li>
        @endforeach

        <li class="page-item {{ $orders->hasMorePages() ? '' : 'disabled' }}">
            <a class="page-link icon" href="{{ $orders->nextPageUrl() ?: '#' }}">
                <i class="material-symbols-outlined">east</i>
            </a>
        </li>

    </ul>
</nav>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: @json(session('success')),
                    confirmButtonText: 'OK',
                    timer: 2500,
                    timerProgressBar: true
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: @json(session('error')),
                    confirmButtonText: 'OK'
                });
            @endif

            document.querySelectorAll('.delete-order-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Delete this order?',
                        text: 'This order will be moved to trash. You can restore it later if needed.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete it',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        reverseButtons: true
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

    <!-- date range script  -->
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            flatpickr("#orderDateRange_v1", {
                mode: "range",
                dateFormat: "Y-m-d",
                allowInput: false,
                placeholder: "Select date range"
            });

        });
    </script>

@endsection
