@extends('layouts.master_layout')
@section('title', 'View Order')

@section('content')

    <style>
        /* Select 2 CSS  */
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

        .select2-container--default .select2-selection--multiple {
            min-height: 52px !important;
            border: 1px solid #dbe2ea !important;
            border-radius: 12px !important;
            background: #ffffff !important;
            padding: 6px 10px !important;
            display: flex !important;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            box-shadow: none !important;
            transition: all .25s ease;
        }

        .select2-container--default .select2-selection--multiple:hover {
            border-color: #7c5cff !important;
        }

        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #7c5cff !important;
            box-shadow: 0 0 0 4px rgba(124, 92, 255, .12) !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background: #f3f0ff !important;
            border: 1px solid #e6e0ff !important;
            color: #7c5cff !important;
            border-radius: 8px !important;
            padding: 4px 10px !important;
            font-size: 13px !important;
            font-weight: 500;
            margin-top: 4px !important;
        }
        /* end select2 css  */
        .order-dersce {
            max-height: 500px;
            overflow-y: auto;
        }

        ul.msg-ava-erev li {
            transform: rotate(0deg);
            padding-left: 0px;
        }

        .text-oneline-txte {
            text-overflow: ellipsis;
            white-space: nowrap;
            width: 350px;
            display: inline-block;
            overflow: hidden;
        }

        .text-oneline-rev {
            text-overflow: ellipsis;
            white-space: nowrap;
            width: 250px;
            display: inline-block;
            overflow: hidden;
        }

        .order-view-avatar {
            width: 35px;
            height: 35px;
            object-fit: cover;
        }

        .order-file-icon {
            font-size: 20px;
            vertical-align: middle;
        }

        .order-log-message {
            max-width: 650px;
            white-space: normal;
            line-height: 1.6;
        }

        .task-progress-stat {
            border-radius: 12px;
            padding: 10px;
            text-align: center;
        }

        .order-file-loader {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: none;
    align-items: center;
    justify-content: center;
    background: rgba(15, 23, 42, 0.42);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}

.order-file-loader.is-active {
    display: flex;
}

.order-file-loader-card {
    width: 340px;
    max-width: calc(100% - 32px);
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid rgba(226, 232, 240, 0.9);
    border-radius: 24px;
    padding: 34px 24px 28px;
    text-align: center;
    box-shadow: 0 24px 70px rgba(15, 23, 42, 0.28);
}

.order-file-spinner {
    width: 62px;
    height: 62px;
    border: 6px solid #e5eef8;
    border-top-color: #0ea5e9;
    border-radius: 50%;
    margin: 0 auto 18px;
    animation: orderFileSpin 0.8s linear infinite;
}

@keyframes orderFileSpin {
    to {
        transform: rotate(360deg);
    }
}

.order-file-loader-card h4 {
    margin: 0 0 8px;
    color: #0f172a;
    font-size: 20px;
    font-weight: 800;
}

.order-file-loader-card p {
    margin: 0;
    color: #64748b;
    font-size: 14px;
    line-height: 1.5;
}

#scroll-to-bottom-btn {
    display: none;
}

#scroll-to-bottom-btn.scroll-btn-visible {
    display: block !important;
}

    </style>

    @php
        $currentUser = auth()->user();

        $canSeeWriterDeadline = $currentUser->hasRole('Admin') || $currentUser->hasRole('Client');
        $canSeeLogs = $currentUser->hasRole('Admin');

        $progress = (int) ($order->progress ?? 0);

        $statusClass = match ($order->status) {
            'Done' => 'success',
            'On Hold' => 'warning',
            'Cancelled' => 'danger',
            'Revision' => 'info',
            default => 'success',
        };

        $totalTasks = $order->tasks->count();
        $completedTasks = $order->tasks->where('status', 'Completed')->count();
        $pendingTasks = $order->tasks->where('status', 'Pending')->count();
        $inProgressTasks = $order->tasks->where('status', 'In Progress')->count();
        $notStartedTasks = $order->tasks->where('status', 'Not Started')->count();
        $taskPercent = $totalTasks ? round(($completedTasks / $totalTasks) * 100) : 0;

        if (!function_exists('formatFileSizeForOrderView')) {
            function formatFileSizeForOrderView($bytes)
            {
                if (!$bytes) {
                    return 'N/A';
                }
                if ($bytes < 1024) {
                    return $bytes . ' B';
                }
                if ($bytes < 1048576) {
                    return round($bytes / 1024, 1) . ' KB';
                }
                return round($bytes / 1048576, 2) . ' MB';
            }
        }

        if (!function_exists('fileIconForOrderView')) {
            function fileIconForOrderView($fileName)
            {
                $ext = strtolower(pathinfo($fileName ?? '', PATHINFO_EXTENSION));

                return match ($ext) {
                    'jpg', 'jpeg', 'png', 'gif', 'webp' => 'ri-image-line text-success',
                    'pdf' => 'ri-file-pdf-line text-danger',
                    'doc', 'docx' => 'ri-file-word-line text-primary',
                    'xls', 'xlsx', 'csv' => 'ri-file-excel-line text-success',
                    'zip', 'rar' => 'ri-file-zip-line text-warning',
                    'txt' => 'ri-file-text-line text-secondary',
                    default => 'ri-file-list-3-fill text-primary',
                };
            }
        }
    @endphp

    <div class="main-content-container overflow-hidden">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">

            @include('layouts.breadcrumbs')

            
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

            <div class="d-flex gap-3">
                @if (auth()->user()->hasRole('Admin') || auth()->user()->hasRole('QA'))
                    <!-- <button class="btn btn-info p-3 text-white qa-tooltip-btn"
                            data-bs-placement="top"
                            title="Add New QA Details"
                            data-bs-toggle="modal"
                            data-bs-target="#exampleModal11">
                        <i class="ri-add-circle-line fs-16 text-white"></i>
                    </button> -->
                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Add New QA Details">
                    <button class="btn btn-info p-3 text-white qa-tooltip-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#exampleModal11">
                    <i class="ri-add-circle-line fs-16 text-white"></i>
                    </button>
                    </span>
                    
                @endif

                @if (auth()->user()->hasRole('Admin') || auth()->user()->can('edit_order'))
                    <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-primary p-3 text-white">
                        <i class="ri-edit-2-fill fs-16"></i>
                    </a>
                @endif

                @if (auth()->user()->hasRole('Admin') || auth()->user()->can('delete_order'))
                    <button class="btn btn-danger p-3 text-white" data-bs-toggle="modal" data-bs-target="#exampleModal1">
                        <i class="ri-delete-bin-6-line fs-16 text-white"></i>
                    </button>
                @endif

                {{-- Delete Order Modal --}}
                <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                    <div class="modal-dialog modal-dialog-centered">
                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="modal-content">
                            @csrf
                            @method('DELETE')

                            <div class="modal-header">
                                <h4 class="modal-title fs-5" id="exampleModalLabel">Delete Order</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            <div class="modal-body text-start">
                                <p>Are you sure you want to delete this order?</p>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger text-white"
                                    data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary text-white">Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
                {{-- Delete Modal End --}}
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card bg-white rounded-10 border border-white p-20 mb-4">
                    <div>
                        <h3 class="mb-20 fs-17">{{ $order->order_title }}</h3>

                        <div class="card rounded-10 border border-white p-20 mb-12" style="background-color:#1B232D;">
                            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-20">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="material-symbols-outlined text-white text-center rounded-circle fs-23"
                                            style="width: 42px; height: 42px; line-height: 42px; background-color: #857af8;">person</i>
                                    </div>
                                    <div class="flex-grow-1 ms-10">
                                        <h3 class="text-white fs-17" style="margin-bottom: 4px;">Client</h3>
                                        <span
                                            class="fs-13 text-white">{{ optional($order->department)->username ?? 'N/A' }}</span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="material-symbols-outlined text-white text-center rounded-circle fs-23"
                                            style="width: 42px; height: 42px; line-height: 42px; background-color: #857af8;">attach_money</i>
                                    </div>
                                    <div class="flex-grow-1 ms-10">
                                        <h3 class="text-white fs-17" style="margin-bottom: 4px;">Status</h3>
                                        <span
                                            class="text-white bg-{{ $statusClass }} fs-13 fw-normal d-inline-block default-badge">
                                            {{ $order->status }}
                                        </span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="material-symbols-outlined text-white text-center rounded-circle fs-23"
                                            style="width: 42px; height: 42px; line-height: 42px; background-color: #857af8;">schedule</i>
                                    </div>
                                    <div class="flex-grow-1 ms-10">
                                        <h3 class="text-white fs-17" style="margin-bottom: 4px;">Writer Deadline</h3>
                                        <span class="fs-13 text-white">
                                            {{ optional($order->writer_deadline)->format('d-m-Y h:i A') ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="progress rounded-0 mb-2" role="progressbar" aria-valuenow="{{ $progress }}"
                                aria-valuemin="0" aria-valuemax="100" style="height: 10px; background-color: #594dc3">
                                <div class="progress-bar bg-info rounded-0"
                                    style="width: {{ $progress }}%; height: 10px;"></div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fs-16 text-white">Progress</span>
                                <span class="fs-16 text-white">{{ $progress }}%</span>
                            </div>
                        </div>

                        <h3 class="fw-bold" style="margin-top: 18px; margin-bottom: 12px;">Order Decription:</h3>
                        <div class="order-dersce">
                            {!! $order->description ?: '<p class="text-muted">No description added.</p>' !!}
                        </div>
                    </div>
                </div>



                {{-- Order Chat UI unchanged --}}
                @php
                    $canViewOrderChat =
                        auth()->user()->hasRole('Admin') ||
                        (auth()->user()->can('view_order_chat') &&
                            ((int) $order->user_id === (int) auth()->id() ||
                                $order->teamMembers->contains('id', auth()->id())));
                @endphp

                @if ($canViewOrderChat)
                    <div class="col-md-12">
                        <livewire:order-chat-box :order-id="$order->id" />
                        
                    </div>
                @endif
            </div>

            {{-- Right Sidebar --}}
            <div class="col-md-4">
                <div class="row">
                    <div class="col-md-12">

                        {{-- Order Details --}}
                        <div class="col-md-12">
                            <div class="card bg-white rounded-10 border border-white mb-4">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20"
                                        style="border-bottom:2px solid #E0E0E0">
                                        <h3>Order Details</h3>
                                    </div>

                                    <div class="default-table-area mx-minus-1 table-team-members style-two">
                                        <div class="table-responsive">
                                            <table class="table align-middle">
                                                <tbody>
                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-1">Order ID
                                                        </td>
                                                        <td class="border-top-0 border-end-0">{{ $order->order_id }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-1">Created By
                                                        </td>
                                                        <td class="border-top-0 border-end-0">
                                                            {{ optional($order->user)->username ?? 'N/A' }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-1">Department
                                                        </td>
                                                        <td class="border-top-0 border-end-0">
                                                            {{ optional($order->department)->name ?? 'N/A' }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-1">Order Start
                                                            Date</td>
                                                        <td class="border-top-0 border-end-0">
                                                            {{ optional($order->start_date)->format('d-m-Y h:i A') ?? 'N/A' }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-1">Order
                                                            Deadline</td>
                                                        <td class="border-top-0 border-end-0">
                                                            {{ optional($order->deadline)->format('d-m-Y h:i A') ?? 'N/A' }}
                                                        </td>
                                                    </tr>

                                                    @if ($canSeeWriterDeadline)
                                                        <tr>
                                                            <td class="border-top-0 border-start-0 border-bottom-1">Writer
                                                                Deadline</td>
                                                            <td class="border-top-0 border-end-0">
                                                                {{ optional($order->writer_deadline)->format('d-m-Y h:i A') ?? 'N/A' }}
                                                            </td>
                                                        </tr>
                                                    @endif

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-1">Service
                                                            Type</td>
                                                        <td class="border-top-0 border-end-0">
                                                            {{ $order->service_type ?? 'N/A' }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-1">Product
                                                            Type</td>
                                                        <td class="border-top-0 border-end-0">
                                                            {{ $order->product_type ?? 'N/A' }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-1">Number Of
                                                            Pages</td>
                                                        <td class="border-top-0 border-end-0">
                                                            {{ $order->number_of_pages ?? 0 }} Pages</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-1">Academic
                                                            Level</td>
                                                        <td class="border-top-0 border-end-0">
                                                            {{ $order->academic_level ?? 'N/A' }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-1">Subject
                                                            Area</td>
                                                        <td class="border-top-0 border-end-0">
                                                            {{ $order->subject_area ?? 'N/A' }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-1">Referencing
                                                            Style</td>
                                                        <td class="border-top-0 border-end-0">
                                                            {{ $order->referencing_style ?? 'N/A' }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-1">Number Of
                                                            References</td>
                                                        <td class="border-top-0 border-end-0">
                                                            {{ $order->number_of_references ?? 0 }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-0">Preferred
                                                            Language Style</td>
                                                        <td class="border-0">
                                                            {{ $order->preferred_language_style ?? 'N/A' }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-0">Signed</td>
                                                        <td class="border-0">{{ $order->signed ?? 'N/A' }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-0">Order
                                                            Country</td>
                                                        <td class="border-0">{{ $order->order_country ?? 'N/A' }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="border-top-0 border-start-0 border-bottom-0">Open To
                                                            Freelancers</td>
                                                        <td class="border-0">
                                                            @if ($order->open_to_freelancers)
                                                                <span
                                                                    class="text-success bg-success bg-opacity-10 fs-14 fw-normal d-inline-block default-badge">Yes</span>
                                                            @else
                                                                <span
                                                                    class="text-muted bg-light fs-14 fw-normal d-inline-block default-badge">No</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
 @if (auth()->user()->hasRole('Admin') || auth()->user()->can('view_team_members_in_order'))

                        {{-- Team Members --}}
                        <div class="col-md-12">
                            <div class="card bg-white rounded-10 border border-white mb-4">
                                <div>
                                    <div class="p-20" style="border-bottom: 2px solid #E0E0E0;">
                                        <h3>Team Members</h3>
                                    </div>

                                    <div id="loader01" class="text-center p-4">
                                        <div class="spinner-border"></div>
                                    </div>

                                    <div id="content01"
                                        class="d-none default-table-area mx-minus-1 table-team-members style-two">
                                        <div class="table-responsive">
                                            <table class="table align-middle">
                                                <tbody>
                                                    @forelse($order->teamMembers as $index => $member)
                                                        <tr>
                                                            <td class="border-start-0 text-center">{{ $index + 1 }}
                                                            </td>
                                                            <td class="ps-2">
                                                                <div
                                                                    class="d-flex align-items-center text-decoration-none">
                                                                    <div class="flex-shrink-0">
                                                                        <img src="{{ $member->profile_image_url }}"
                                                                            class="rounded-circle"
                                                                            style="width: 35px; height: 35px; object-fit: cover;"
                                                                            alt="{{ $member->username }}">
                                                                    </div>
                                                                    <div class="ms-12">
                                                                        <h3 class="fw-medium fs-15 mb-1">
                                                                            {{ $member->username }}</h3>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="2" class="text-center text-muted py-4">No team
                                                                member assigned.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                    </div>
                </div>

                {{-- Task Progress --}}
                <div class="col-lg-12">
                    <div class="card bg-white rounded-10 border border-white mb-4">
                        <div>
                            <div class="p-20" style="border-bottom: 2px solid #E0E0E0;">
                                <h3>Task Progress</h3>
                            </div>

                            <div id="loader02" class="text-center p-4">
                                <div class="spinner-border"></div>
                            </div>

                            <div id="content02" class="d-none text-center">
                                <div id="projects_progress_chart_two" style="margin-bottom: 18px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order Files --}}
            <div class="row">
                <div class="col-md-12">
                    <div class="card bg-white rounded-10 border border-white mb-4">
                        <div>
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20"
    style="border-bottom:2px solid #E0E0E0;">
    <h3>Order Files</h3>

    @if (auth()->user()->hasRole('Admin') || auth()->user()->can('upload_order_files'))
        <button class="btn bg-primary bg-opacity-10 fw-normal fs-16 text-primary"
            data-bs-toggle="modal"
            data-bs-target="#addOrderFileModal">
            + Add New Order File
        </button>
    @endif
</div>

<div class="modal fade" id="addOrderFileModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered rounded-10" style="max-width: 650px;">
        <form class="modal-content bg-white order-file-action-form" method="POST"
            action="{{ route('orders.files.store', $order->id) }}"
            enctype="multipart/form-data">
            @csrf

            <div class="modal-header p-20">
                <h3 class="modal-title fs-18 fw-medium mb-0">Add New Order File</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-20 pb-0">
                <div class="mb-20 text-start">
                    <label class="label">Upload File</label>
                    <input type="file" class="form-control" name="file" required>
                </div>

                <div class="mb-20 text-start">
                    <label class="label">File Name</label>
                    <input type="text" class="form-control" name="filename" required>
                </div>

                <div class="mb-20 text-start">
                    <label class="label">File Description</label>
                    <textarea class="form-control" name="file_description" rows="3"></textarea>
                </div>
            </div>

            <div class="modal-footer border-0 p-20 pt-0">
                <button type="button" class="btn btn-danger text-white" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary text-white">Upload</button>
            </div>
        </form>
    </div>
</div>

                            <div class="default-table-area mx-minus-1">
                                <div class="table-responsive">
                                    <table class="table align-middle">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="fw-medium border-top-0">#</th>
                                                <th scope="col" class="fw-medium border-top-0">Files</th>
                                                <th scope="col" class="fw-medium border-top-0">Description</th>
                                                <th scope="col" class="fw-medium border-top-0">Size</th>
                                                <th scope="col" class="fw-medium border-top-0">Uploaded Date</th>
                                                <th scope="col" class="fw-medium border-top-0">Uploaded By</th>
                                                <th scope="col" class="fw-medium text-start border-top-0">Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @forelse($order->files as $index => $file)
                                                <tr>
                                                    <td class="text-body">{{ $index + 1 }}</td>

                                                    <td class="text-body">
                                                        <i
                                                            class="{{ fileIconForOrderView($file->file_name_user ?? $file->file_name) }} order-file-icon"></i>
                                                        {{ $file->file_name_user ?: $file->file_name }}
                                                        <br>
                                                        {{-- <small class="text-muted">{{ $file->file_name }}</small> --}}
                                                    </td>

                                                    <td class="text-body">
                                                        {{ $file->file_description ?? 'N/A' }}
                                                    </td>

                                                    <td class="text-body">
                                                        {{ formatFileSizeForOrderView($file->file_size) }}
                                                    </td>

                                                    <td class="text-body">
                                                        {{ optional($file->uploaded_date)->format('d M Y h:i A') ?? optional($file->created_at)->format('d M Y h:i A') }}
                                                    </td>

                                                    <td class="ps-2 border-top-0">
                                                        <div class="d-flex align-items-center text-decoration-none">
                                                            <div class="flex-shrink-0">
                                                                <img src="{{ optional($file->uploader)->profile_image_url ?? asset('assets/images/default-avatar.png') }}"
                                                                    class="rounded-circle"
                                                                    style="width: 35px; height: 35px; object-fit: cover;"
                                                                    alt="{{ optional($file->uploader)->username ?? 'User' }}">
                                                            </div>
                                                            <div class="ms-2">
                                                                <h3 class="fw-medium fs-14 mb-0">
                                                                    {{ optional($file->uploader)->username ?? 'N/A' }}
                                                                </h3>
                                                            </div>
                                                        </div>
                                                    </td>

                                                    <td class="text-start">
                                                        <div class="d-flex justify-content-start" style="gap: 12px;">
                                                            @if (auth()->user()->hasRole('Admin') || auth()->user()->can('view_download_order_files'))

                                                            @if ($file->file_url)
                                                                <button type="button"
                                                                    class="bg-transparent p-0 border-0 hover-text-success js-file-preview"
                                                                    data-file-url="{{ $file->file_url }}"
                                                                    data-file-name="{{ $file->file_name_user ?: $file->file_name }}"
                                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-bs-title="View">
                                                                    <i
                                                                        class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                                </button>

                                                               <a href="https://drive.google.com/uc?export=download&id={{ \Illuminate\Support\Str::between($file->file_url, '/d/', '/') }}"
    download
    class="bg-transparent p-0 border-0"
    data-bs-toggle="tooltip"
    data-bs-placement="top"
    data-bs-title="Download">
                                                                    <i
                                                                        class="material-symbols-outlined fs-16 fw-normal text-primary">sim_card_download</i>
                                                                </a>
                                                            @else
                                                                <span class="text-muted">Corrupted File</span>
                                                            @endif
                                                            @endif
 @if (auth()->user()->hasRole('Admin') || auth()->user()->can('edit_order'))
                                                            <button type="button"
                                                                class="bg-transparent p-0 border-0 hover-text-success"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editFileModal{{ $file->id }}">
                                                                <i
                                                                    class="material-symbols-outlined fs-16 fw-normal text-body">edit</i>
                                                            </button>

                                                            <div class="modal fade" id="editFileModal{{ $file->id }}"
                                                                data-bs-backdrop="static" data-bs-keyboard="false"
                                                                tabindex="-1"
                                                                aria-labelledby="editFileModalLabel{{ $file->id }}"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog modal-dialog-centered">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title fs-5"
                                                                                id="editFileModalLabel{{ $file->id }}">
                                                                                Order File
                                                                            </h4>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"
                                                                                aria-label="Close"></button>
                                                                        </div>

                                                                        <div class="modal-body">
                                                                            <form method="POST" class="order-file-action-form" action="{{ route('orders.files.update', [$order->id, $file->id]) }}">
    @csrf
    @method('PUT')

    <div class="modal-body">
        <div class="mb-20 text-start">
            <label class="label">File Name</label>
            <input type="text"
                class="form-control"
                name="filename"
                value="{{ $file->file_name_user ?: $file->file_name }}"
                required>
        </div>

        <div class="mb-20 text-start">
            <label class="label">File Description</label>
            <textarea class="form-control" name="file_description" rows="3">{{ $file->file_description }}</textarea>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button"
            class="btn btn-danger text-white"
            data-bs-dismiss="modal">
            Close
        </button>

        <button type="submit"
            class="btn btn-primary text-white">
            Save changes
        </button>
    </div>
</form>
                                                                        </div>


                                                                    </div>
                                                                </div>
                                                            </div>

                                                            @endif
 @if (auth()->user()->hasRole('Admin') )
                                                            <button type="button"
                                                                class="bg-transparent p-0 border-0 hover-text-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteFileModal{{ $file->id }}">
                                                                <i
                                                                    class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>

                                                            <div class="modal fade"
                                                                id="deleteFileModal{{ $file->id }}" tabindex="-1"
                                                                aria-labelledby="deleteFileModalLabel{{ $file->id }}"
                                                                aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                                                <div class="modal-dialog modal-dialog-centered">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title fs-5"
                                                                                id="deleteFileModalLabel{{ $file->id }}">
                                                                                Delete File
                                                                            </h4>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"
                                                                                aria-label="Close"></button>
                                                                        </div>

                                                                        <div class="modal-body text-start">
                                                                            <p>Are you sure you want to delete this file?
                                                                            </p>
                                                                        </div>

                                                                        <form method="POST" class="order-file-action-form" action="{{ route('orders.files.destroy', [$order->id, $file->id]) }}">
    @csrf
    @method('DELETE')

    <div class="modal-footer">
        <button type="button"
            class="btn btn-danger text-white"
            data-bs-dismiss="modal">
            Cancel
        </button>

        <button type="submit"
            class="btn btn-primary text-white">
            Delete
        </button>
    </div>
</form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted py-4">
                                                        No files uploaded.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Revision Details --}}
                <div class="col-md-12">
                    <div class="card bg-white rounded-10 border border-white mb-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20"
                            style="border-bottom:2px solid #E0E0E0;">
                            <h3>Revision Details</h3>

                            @if (auth()->user()->hasRole('Admin') || auth()->user()->can('edit_order'))
                                <div class="text-end p-20">
                                    <button class="btn bg-primary bg-opacity-10 fw-normal fs-16 text-primary" data-bs-toggle="modal"
                                        data-bs-target="#addRevisionModal">
                                        + Add New Revision Details
                                    </button>
                                </div>
                            @endif

                            
                            <div class="modal fade" id="addRevisionModal" tabindex="-1"
                                aria-labelledby="addRevisionModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                <div class="modal-dialog modal-dialog-centered rounded-10" style="max-width: 750px;">
                                    <form class="modal-content bg-white" method="POST"
                                        action="{{ route('orders.revisions.store', $order->id) }}">
                                        @csrf

                                        <div class="modal-header border-border-color-40 p-20">
                                            <h3 class="modal-title fs-18 fw-medium mb-0" id="addRevisionModalLabel">
                                                Add New Revision Details
                                            </h3>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body p-20 pb-0">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="mb-20 text-start">
                                                        <label class="label">Title</label>
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control"
                                                                name="revision_title" placeholder="Title" required>
                                                            <label>Title</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="mb-20 text-start">
                                                        <label class="label">Posted Date</label>
                                                        <input type="datetime-local" class="form-control"
                                                            name="posted_date" value="{{ now()->format('Y-m-d\TH:i') }}">
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="mb-20 text-start">
                                                        <label class="label">Deadline</label>
                                                        <input type="datetime-local" class="form-control"
                                                            name="deadline">
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="mb-20 text-start">
                                                        <label class="label">Status</label>
                                                        <select class="select2 form-control form-select" name="status"
                                                            required>
                                                            <option value="Pending">Pending</option>
                                                            <option value="Completed">Completed</option>
                                                            <option value="Not Started">Not Started</option>
                                                            <option value="In Progress">In Progress</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="mb-20 text-start">
                                                        <label class="label">Assigned To</label>
                                                        <div class="form-floating">
                                                            <select class="select2 form-control form-select" name="assigned_to"
                                                                required>
                                                                <option value="">Select User</option>

                                                                @foreach ($order->teamMembers as $member)
                                                                    <option value="{{ $member->id }}">
                                                                        {{ $member->username }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        @if ($order->teamMembers->count() == 0)
                                                            <small class="text-danger d-block mt-1">
                                                                No team member assigned to this order.
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="mb-20 text-start">
                                                        <label class="label">Description</label>
                                                        <div class="form-floating">
                                                            <textarea class="form-control" name="revision_description" placeholder="Description" style="height: 100px" required></textarea>
                                                            <label>Description</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer border-0 p-20 pt-0">
                                            <button type="button" class="btn btn-danger fw-normal text-white"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary fw-normal text-white">
                                                Create
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div id="loader03" class="text-center p-4">
                            <div class="spinner-border"></div>
                        </div>

                        <div id="content03" class="d-none default-table-area mx-minus-1">
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="fw-medium border-top-0">#</th>
                                            <th scope="col" class="fw-medium border-top-0">Title</th>
                                            <th scope="col" class="fw-medium border-top-0">Description</th>
                                            <th scope="col" class="fw-medium border-top-0">Posted Date</th>
                                            <th scope="col" class="fw-medium border-top-0">Deadline</th>
                                            <th scope="col" class="fw-medium border-top-0">Status</th>
                                            <th scope="col" class="fw-medium border-top-0">Assign To</th>
                                            <th scope="col" class="fw-medium text-start border-top-0">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($order->revisions as $index => $revision)
                                            @php
                                                $revisionStatusClass = match ($revision->status) {
                                                    'Completed' => 'success',
                                                    'In Progress' => 'warning',
                                                    'Pending' => 'info',
                                                    'Not Started' => 'danger',
                                                    default => 'secondary',
                                                };
                                            @endphp

                                            <tr>
                                                <td class="text-body">{{ $index + 1 }}</td>

                                                <td class="text-body">
                                                    {{ $revision->title }}
                                                </td>

                                                <td class="text-body">
                                                    <span class="text-oneline-rev">
                                                        {{ $revision->description ?? 'N/A' }}
                                                    </span>
                                                </td>

                                                <td class="text-body">
                                                    {{ optional($revision->posted_date)->format('d M Y h:i A') ?? optional($revision->created_at)->format('d M Y h:i A') }}
                                                </td>

                                                <td class="text-body">
                                                    {{ optional($revision->deadline)->format('d M Y h:i A') ?? 'N/A' }}
                                                </td>

                                                <td class="text-body">
                                                    <span
                                                        class="text-{{ $revisionStatusClass }} bg-{{ $revisionStatusClass }} bg-opacity-10 fs-14 fw-normal d-inline-block default-badge">
                                                        {{ $revision->status }}
                                                    </span>
                                                </td>

                                                <td class="ps-2 border-top-0">
                                                    <div class="d-flex align-items-center text-decoration-none">
                                                        <div class="flex-shrink-0">
                                                            <img src="{{ optional($revision->assignee)->profile_image_url ?? asset('assets/images/default-avatar.png') }}"
                                                                class="rounded-circle"
                                                                style="width: 35px; height: 35px; object-fit: cover;"
                                                                alt="{{ optional($revision->assignee)->username ?? 'User' }}">
                                                        </div>
                                                        <div class="ms-2">
                                                            <h3 class="fw-medium fs-14 mb-0">
                                                                {{ optional($revision->assignee)->username ?? 'N/A' }}
                                                            </h3>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="text-start">
                                                    <div class="d-flex justify-content-start" style="gap: 12px;">
                                                        <button class="bg-transparent p-0 border-0" data-bs-toggle="modal"
                                                            data-bs-target="#viewRevisionModal{{ $revision->id }}">
                                                            <i
                                                                class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                        </button>

                                                        @if (auth()->user()->hasRole('Admin') || auth()->user()->can('edit_order'))
                                                            <button class="bg-transparent p-0 border-0 hover-text-success"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editRevisionModal{{ $revision->id }}">
                                                                <i
                                                                    class="material-symbols-outlined fs-16 fw-normal text-body">edit</i>
                                                            </button>

                                                            <button class="bg-transparent p-0 border-0 hover-text-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteRevisionModal{{ $revision->id }}">
                                                                <i
                                                                    class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        @endif
                                                    </div>

                                                    <div class="modal fade" id="viewRevisionModal{{ $revision->id }}"
                                                        tabindex="-1"
                                                        aria-labelledby="viewRevisionModalLabel{{ $revision->id }}"
                                                        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                                        <div class="modal-dialog modal-dialog-centered rounded-10"
                                                            style="max-width: 750px;">
                                                            <div class="modal-content bg-white">
                                                                <div class="modal-header border-border-color-40 p-20">
                                                                    <h3 class="modal-title fs-18 fw-medium mb-0"
                                                                        id="viewRevisionModalLabel{{ $revision->id }}">
                                                                        Revision Details
                                                                    </h3>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>

                                                                <div class="modal-body p-20 pb-0">
                                                                    <div class="row">
                                                                            <div class="col-md-6">
                                                                            <span class="fw-medium fs-16">Title</span>
                                                                            <p class="fs-15 text-secondary">{{ $revision->title }}</p>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                            <span class="fw-medium fs-16">Assigned To</span>
                                                                            <p class="fs-15 text-secondary">{{ optional($revision->assignee)->username ?? 'N/A' }}</p>
                                                                            </div>
                                                                        </div>

                                                                    <hr>

                                                                    <div class="row my-2">
                                                                            <div class="col-md-6">
                                                                            <span class="fw-medium fs-16">Status</span>
                                                                            <p class="fs-15 text-secondary"><span class="text-{{ $revisionStatusClass }} bg-{{ $revisionStatusClass }} bg-opacity-10 fs-14 fw-normal d-inline-block default-badge">{{ $revision->status }}</span></p>
                                                                            
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                            <span class="fw-medium fs-16">Posted Date</span>
                                                                            <p class="fs-15 text-secondary">{{ optional($revision->posted_date)->format('d M Y h:i A') ?? 'N/A' }}</p>
                                                                            </div>
                                                                        </div>

                                                                    <hr>

                                                                    <div class="row">
                                                                            <div class="col-md-12">
                                                                            <span class="fw-medium fs-16">Deadline</span>
                                                                            <p class="fs-15 text-secondary">{{ optional($revision->deadline)->format('d M Y h:i A') ?? 'N/A' }}</p>
                                                                            </div> 
                                                                        </div>
                                                                    <hr>

                                                                    <div class="row mt-2">
                                                                            <div class="col-md-12">
                                                                            <span class="fw-medium fs-16">Description</span>
                                                                            <p class="fs-15 text-secondary overflow-y-auto" style="max-height:150px;">{{ $revision->description }}</p>
                                                                            </div> 
                                                                        </div>
                                                                    <hr>

                                                                    

                                                                    <!-- <div class="row">

                                                                        <div class="col-lg-12">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Title</label>
                                                                                <input type="text" class="form-control"
                                                                                    value="{{ $revision->title }}"
                                                                                    disabled>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-6">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Assigned To</label>
                                                                                <input type="text" class="form-control"
                                                                                    value="{{ optional($revision->assignee)->username ?? 'N/A' }}"
                                                                                    disabled>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-6">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Status</label>
                                                                                <input type="text" class="form-control"
                                                                                    value="{{ $revision->status }}"
                                                                                    disabled>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-6">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Posted Date</label>
                                                                                <input type="text" class="form-control"
                                                                                    value="{{ optional($revision->posted_date)->format('d M Y h:i A') ?? 'N/A' }}"
                                                                                    disabled>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-6">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Deadline</label>
                                                                                <input type="text" class="form-control"
                                                                                    value="{{ optional($revision->deadline)->format('d M Y h:i A') ?? 'N/A' }}"
                                                                                    disabled>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-12">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Description</label>
                                                                                <textarea class="form-control" style="height: 120px" disabled>{{ $revision->description }}</textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div> -->
                                                                </div>

                                                                <div class="modal-footer border-0 p-20 pt-0">
                                                                    <button type="button"
                                                                        class="btn btn-danger fw-normal text-white"
                                                                        data-bs-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    @if (auth()->user()->hasRole('Admin') || auth()->user()->can('edit_order'))
                                                        {{-- Edit Revision Modal --}}
                                                        <div class="modal fade" id="editRevisionModal{{ $revision->id }}"
                                                            tabindex="-1"
                                                            aria-labelledby="editRevisionModalLabel{{ $revision->id }}"
                                                            aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                                            <div class="modal-dialog modal-dialog-centered rounded-10"
                                                                style="max-width: 750px;">
                                                                <form class="modal-content bg-white" method="POST"
                                                                    action="{{ route('orders.revisions.update', [$order->id, $revision->id]) }}">
                                                                    @csrf
                                                                    @method('PUT')

                                                                    <div class="modal-header border-border-color-40 p-20">
                                                                        <h3 class="modal-title fs-18 fw-medium mb-0"
                                                                            id="editRevisionModalLabel{{ $revision->id }}">
                                                                            Edit Revision Details
                                                                        </h3>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>

                                                                    <div class="modal-body p-20 pb-0">
                                                                        <div class="row">
                                                                            <div class="col-lg-12">
                                                                                <div class="mb-20 text-start">
                                                                                    <label class="label">Title</label>
                                                                                    <div class="form-floating">
                                                                                        <input type="text"
                                                                                            class="form-control"
                                                                                            name="revision_title"
                                                                                            value="{{ $revision->title }}"
                                                                                            placeholder="Title" required>
                                                                                        <label>Title</label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <div class="mb-20 text-start">
                                                                                    <label class="label">Posted
                                                                                        Date</label>
                                                                                    <input type="datetime-local"
                                                                                        class="form-control"
                                                                                        name="posted_date"
                                                                                        value="{{ optional($revision->posted_date)->format('Y-m-d\TH:i') }}">
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <div class="mb-20 text-start">
                                                                                    <label class="label">Deadline</label>
                                                                                    <input type="datetime-local"
                                                                                        class="form-control"
                                                                                        name="deadline"
                                                                                        value="{{ optional($revision->deadline)->format('Y-m-d\TH:i') }}">
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <div class="mb-20 text-start">
                                                                                    <label class="label">Status</label>
                                                                                    <div class="form-floating">
                                                                                        <select
                                                                                            class="select2 form-control form-select"
                                                                                            name="status" required>
                                                                                            @foreach (['Pending', 'Completed', 'Not Started', 'In Progress'] as $status)
                                                                                                <option
                                                                                                    value="{{ $status }}"
                                                                                                    {{ $revision->status === $status ? 'selected' : '' }}>
                                                                                                    {{ $status }}
                                                                                                </option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                        
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-lg-6">
                                                                                <div class="mb-20 text-start">
                                                                                    <label class="label">Assigned
                                                                                        To</label>
                                                                                    <div class="form-floating">
                                                                                        <select
                                                                                            class="select2 form-control form-select"
                                                                                            name="assigned_to" required>
                                                                                            <option value="">Select
                                                                                                User</option>
                                                                                            @foreach ($order->teamMembers as $member)
                                                                                                <option
                                                                                                    value="{{ $member->id }}"
                                                                                                    {{ $revision->assigned_to == $member->id ? 'selected' : '' }}>
                                                                                                    {{ $member->username }}
                                                                                                </option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                        
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-lg-12">
                                                                                <div class="mb-20 text-start">
                                                                                    <label
                                                                                        class="label">Description</label>
                                                                                    <div class="form-floating">
                                                                                        <textarea class="form-control" name="revision_description" placeholder="Description" style="height: 100px" required>{{ $revision->description }}</textarea>
                                                                                        <label>Description</label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="modal-footer border-0 p-20 pt-0">
                                                                        <button type="button"
                                                                            class="btn btn-danger fw-normal text-white"
                                                                            data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit"
                                                                            class="btn btn-primary fw-normal text-white">
                                                                            Update
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>

                                                        {{-- Delete Revision Modal --}}
                                                        <div class="modal fade"
                                                            id="deleteRevisionModal{{ $revision->id }}" tabindex="-1"
                                                            aria-labelledby="deleteRevisionModalLabel{{ $revision->id }}"
                                                            aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                                            <div class="modal-dialog modal-dialog-centered">
                                                                <form class="modal-content" method="POST"
                                                                    action="{{ route('orders.revisions.destroy', [$order->id, $revision->id]) }}">
                                                                    @csrf
                                                                    @method('DELETE')

                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title fs-5"
                                                                            id="deleteRevisionModalLabel{{ $revision->id }}">
                                                                            Delete Revision
                                                                        </h4>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>

                                                                    <div class="modal-body text-start">
                                                                        <p>Are you sure you want to delete this revision?
                                                                        </p>
                                                                    </div>

                                                                    <div class="modal-footer">
                                                                        <button type="button"
                                                                            class="btn btn-danger text-white"
                                                                            data-bs-dismiss="modal">Cancel</button>
                                                                        <button type="submit"
                                                                            class="btn btn-primary text-white">Delete</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-muted py-4">
                                                    No revision details found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- QA Details UI unchanged --}}
                <div class="col-md-12">
                    <div class="card bg-white rounded-10 border border-white mb-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20"
                            style="border-bottom:2px solid #E0E0E0;">
                            <h3>QA Details</h3>



                            <div class="modal fade" id="exampleModal11" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                <div class="modal-dialog modal-dialog-centered rounded-10" style="max-width: 750px;">
                                    <form class="modal-content bg-white" method="POST" action="{{ route('orders.qas.store', $order->id) }}">
                                         @csrf
                                        <div class="modal-header border-border-color-40 p-20">
                                            <h3 class="modal-title fs-18 fw-medium mb-0" id="exampleModalLabel">Order Review</h3>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body p-20 pb-0">
                                            <div class="row">

                                                {{-- <div class="col-lg-6">
                                                    <div class="mb-20 text-start">
                                                        <label class="label">Posted Date</label>
                                                       <input type="datetime-local" class="form-control" name="posted_date" value="{{ now()->format('Y-m-d\TH:i') }}">
                                                    </div>
                                                </div> --}}

                                                <div class="col-lg-12">
                                                    <div class="mb-20 text-start">
                                                        <label class="label">Description</label>
                                                        <div class="form-floating">
                                                            <textarea class="form-control" name="qa_description" placeholder="Description" style="height: 100px" required></textarea>
                                                            <label>Description</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer border-0 p-20 pt-0">
                                            <button type="button" class="btn btn-danger fw-normal text-white"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit"
                                                class="btn btn-primary fw-normal text-white">Create</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div id="loader04" class="text-center p-4">
                            <div class="spinner-border"></div>
                        </div>

                        <div id="content04" class="d-none default-table-area mx-minus-1">
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="fw-medium border-top-0">#</th>
                                            <th scope="col" class="fw-medium border-top-0">Description</th>
                                            <th scope="col" class="fw-medium border-top-0">Posted Date</th>
                                            <th scope="col" class="fw-medium text-start border-top-0">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($order->qas as $index => $qa)
                                            <tr>
                                                <td class="text-body">{{ $index + 1 }}</td>

                                                <td class="text-body">
                                                    <span class="text-oneline-rev" style="width: 800px !important">
                                                        {{ $qa->description }}
                                                    </span>
                                                </td>

                                                <td class="text-body">
                                                    {{ optional($qa->posted_date)->format('d M Y h:i A') ?? optional($qa->created_at)->format('d M                                  Y h:i A') }}
                                                </td>

                                                <td class="text-start">
                                                    <div class="d-flex justify-content-start" style="gap: 12px;">
                                                        <button type="button" class="bg-transparent p-0 border-0"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#viewQaModal{{ $qa->id }}">
                                                            <i class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                        </button>

                                                        @if (auth()->user()->hasRole('Admin'))
                                                            <button type="button" class="bg-transparent p-0 border-0 hover-text-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteQaModal{{ $qa->id }}">
                                                                <i class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                            </button>
                                                        @endif
                                                    </div>

                                                    <div class="modal fade" id="viewQaModal{{ $qa->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                                        <div class="modal-dialog modal-dialog-centered rounded-10" style="max-width: 650px;">
                                                            <div class="modal-content bg-white">
                                                                <div class="modal-header border-border-color-40 p-20">
                                                                    <h3 class="modal-title fs-18 fw-medium mb-0">QA Details</h3>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>

                                                                <div class="modal-body p-20 pb-0">
                                                                    <div class="mb-20 text-start">
                                                                        <label class="label">Added By</label>
                                                                        <input type="text" class="form-control"
                                                                            value="{{ optional($qa->user)->username ?? 'N/A' }}" disabled>
                                                                    </div>

                                                                    <div class="mb-20 text-start">
                                                                        <label class="label">Posted Date</label>
                                                                        <input type="text" class="form-control"
                                                                            value="{{ optional($qa->posted_date)->format('d M Y h:i A') ?? 'N/A' }}                                 " disabled>
                                                                    </div>

                                                                    <div class="mb-20 text-start">
                                                                        <label class="label">Description</label>
                                                                        < class="form-control" rows="6" disabled>{{ $qa->description }}</                                   textarea>
                                                                    </div>
                                                                </div>

                                                                <div class="modal-footer border-0 p-20 pt-0">
                                                                    <button type="button" class="btn btn-danger fw-normal text-white"
                                                                        data-bs-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    @if (auth()->user()->hasRole('Admin'))
                                                        <div class="modal fade" id="deleteQaModal{{ $qa->id }}" tabindex="-1" aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered" data-bs-backdrop="static" data-bs-keyboard="false">
                                                                <form class="modal-content" method="POST"
                                                                    action="{{ route('orders.qas.destroy', [$order->id, $qa->id]) }}">
                                                                    @csrf
                                                                    @method('DELETE')

                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title fs-5">Delete QA Details</h4>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                    </div>

                                                                    <div class="modal-body text-start">
                                                                        <p>Are you sure you want to delete this QA detail?</p>
                                                                    </div>

                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-danger text-white"
                                                                            data-bs-dismiss="modal">Cancel</button>
                                                                        <button type="submit" class="btn btn-primary text-white">Delete</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    No QA details found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Task List --}}
                <div class="col-lg-12">
                    <div class="card bg-white rounded-10 border border-white mb-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20"
                            style="border-bottom:2px solid #E0E0E0;">
                            <h3>Task List</h3>
                    @if (auth()->user()->hasRole('Admin') || auth()->user()->can('create_order_task'))
                            <div class="text-end p-20">
                                <button class="btn bg-primary bg-opacity-10 fw-normal fs-16 text-primary" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">+ Add New Task</button>
                            </div>


                            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                                aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                <div class="modal-dialog modal-dialog-centered rounded-10" style="max-width: 750px;">
                                    <form class="modal-content bg-white" method="POST"
                                        action="{{ route('orders.tasks.store', $order->id) }}">
                                        @csrf

                                        <div class="modal-header border-border-color-40 p-20">
                                            <h3 class="modal-title fs-18 fw-medium mb-0" id="exampleModalLabel">Add New
                                                Task</h3>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body p-20 pb-0">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="mb-20">
                                                        <label class="label">Task Name</label>
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control" name="task_name"
                                                                placeholder="Task Name" required>
                                                            <label>Task Name</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="mb-20">
                                                        <label class="label">Assigned To</label>
                                                        <div class="form-floating">
                                                            <select class="select2 form-control form-select" name="assigned_to"
                                                                required>
                                                                <option value="">Select User</option>
                                                                @foreach ($order->teamMembers as $member)
                                                                    <option value="{{ $member->id }}">
                                                                        {{ $member->username ?? $member->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="mb-20">
                                                        <label class="label">Task Description</label>
                                                        <div class="form-floating">
                                                            <textarea class="form-control" name="task_description" placeholder="Task Description" style="height: 100px"
                                                                required></textarea>
                                                            <label>Task Description</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <div class="mb-20">
                                                        <label class="label">Due Date</label>
                                                        <input type="date" class="form-control" name="due_date"
                                                            value="{{ now()->format('Y-m-d') }}" required>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <div class="mb-20">
                                                        <label class="label">Priority</label>
                                                        <div class="form-floating">
                                                            <select class="select2 form-control form-select" name="priority"
                                                                required>
                                                                <option value="Medium" selected>Medium</option>
                                                                <option value="Low">Low</option>
                                                                <option value="High">High</option>
                                                            </select>
                                                            
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <div class="mb-20">
                                                        <label class="label">Status</label>
                                                        <div class="form-floating">
                                                            <select class="select2 form-control form-select" name="status"
                                                                required>
                                                                <option value="Pending" selected>Pending</option>
                                                                <option value="Completed">Completed</option>
                                                                <option value="Not Started">Not Started</option>
                                                                <option value="In Progress">In Progress</option>
                                                            </select>
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer border-0 p-20 pt-0">
                                            <button type="button" class="btn btn-danger fw-normal text-white"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit"
                                                class="btn btn-primary fw-normal text-white">Create</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            @endif
                        </div>

                        <div id="loader05" class="text-center p-4">
                            <div class="spinner-border"></div>
                        </div>

                        <div id="content05" class="d-none default-table-area mx-minus-1 table-contact-list">
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="fw-medium border-top-0">Task ID</th>
                                            <th scope="col" class="fw-medium border-top-0">Task Name</th>
                                            <th scope="col" class="fw-medium border-top-0">Task Description</th>
                                            <th scope="col" class="fw-medium border-top-0">Created By</th>
                                            <th scope="col" class="fw-medium border-top-0">Assigned To</th>
                                            <th scope="col" class="fw-medium border-top-0">Due Date</th>
                                            <th scope="col" class="fw-medium border-top-0">Priority</th>
                                            <th scope="col" class="fw-medium border-top-0">Status</th>
                                            <th scope="col" class="fw-medium border-top-0 text-start">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($order->tasks as $task)
                                            @php
                                                $taskStatusClass = match ($task->status) {
                                                    'Completed' => 'success',
                                                    'In Progress' => 'warning',
                                                    'Pending' => 'info',
                                                    'Not Started' => 'danger',
                                                    default => 'secondary',
                                                };

                                                $priorityClass = match ($task->priority) {
                                                    'High' => 'danger',
                                                    'Medium' => 'warning',
                                                    'Low' => 'success',
                                                    default => 'secondary',
                                                };
                                            @endphp

                                            <tr>
                                                <td class="text-body">#{{ $task->id }}</td>
                                                <td class="text-body">{{ $task->task_name }}</td>
                                                <td class="text-body">
                                                    <span
                                                        class="text-oneline-txte">{{ $task->task_description ?? 'N/A' }}</span>
                                                </td>
                                                <td class="text-body">{{ optional($task->creator)->username ?? 'N/A' }}
                                                </td>
                                                <td class="ps-2 border-top-0">
                                                    <div class="d-flex align-items-center text-decoration-none">
                                                        <div class="flex-shrink-0">
                                                            <img src="{{ optional($task->assignee)->profile_image_url ?? asset('assets/images/default-avatar.png') }}"
                                                                class="rounded-circle"
                                                                style="width: 35px; height: 35px; object-fit: cover;"
                                                                alt="{{ optional($task->assignee)->username ?? 'User' }}">
                                                        </div>
                                                        <div class="ms-2">
                                                            <h3 class="fw-medium fs-14 mb-0">
                                                                {{ optional($task->assignee)->username ?? 'N/A' }}</h3>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-body">
                                                    {{ optional($task->due_date)->format('d M, Y') ?? 'N/A' }}</td>
                                                <td>
                                                    <span
                                                        class="text-{{ $priorityClass }} bg-{{ $priorityClass }} bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                        {{ $task->priority }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span
                                                        class="text-{{ $taskStatusClass }} bg-{{ $taskStatusClass }} bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                        {{ $task->status }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-start" style="gap: 12px;">
                                                        <button class="bg-transparent p-0 border-0" data-bs-toggle="modal"
                                                            data-bs-target="#viewTaskModal{{ $task->id }}">
                                                            <i
                                                                class="material-symbols-outlined fs-16 fw-normal text-primary">visibility</i>
                                                        </button>
                                                    @if (auth()->user()->hasRole('Admin') || auth()->user()->can('edit_order_task'))
                                                        <button class="bg-transparent p-0 border-0 hover-text-success"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editTaskModal{{ $task->id }}">
                                                            <i
                                                                class="material-symbols-outlined fs-16 fw-normal text-body">edit</i>
                                                        </button>
                                                    @endif
                                                     @if (auth()->user()->hasRole('Admin'))

                                                        <button class="bg-transparent p-0 border-0 hover-text-danger"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteTaskModal{{ $task->id }}">
                                                            <i
                                                                class="material-symbols-outlined fs-16 fw-normal text-body">delete</i>
                                                        </button>
                                                    </div>
                                                    @endif

                                                    <div class="modal fade" id="viewTaskModal{{ $task->id }}"
                                                        tabindex="-1"
                                                        aria-labelledby="viewTaskModalLabel{{ $task->id }}"
                                                        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                                        <div class="modal-dialog modal-dialog-centered rounded-10"
                                                            style="max-width: 750px;">
                                                            <div class="modal-content bg-white">
                                                                <div class="modal-header border-border-color-40 p-20">
                                                                    <h3 class="modal-title fs-18 fw-medium mb-0"
                                                                        id="viewTaskModalLabel{{ $task->id }}">View
                                                                        Task</h3>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>

                                                                <div class="modal-body p-20 pb-0">
                                                                    <div class="row text-start">
                                                                            <div class="col-md-6">
                                                                            <span class="fw-medium fs-16">Task ID</span>
                                                                            <p class="fs-15 text-secondary">#{{ $task->id }}</p>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                            <span class="fw-medium fs-16">Task Name</span>
                                                                            <p class="fs-15 text-secondary">{{ $task->task_name }}</p>
                                                                            </div>
                                                                        </div>

                                                                    <hr>

                                                                    <div class="row my-2 text-start">
                                                                            <div class="col-md-6">
                                                                            <span class="fw-medium fs-16">Created By</span>
                                                                            <p class="fs-15 text-secondary">{{ optional($task->creator)->username ?? 'N/A' }}</p>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                            <span class="fw-medium fs-16">Status</span>
                                                                            <p><span class="text-{{ $taskStatusClass }} bg-{{ $taskStatusClass }} bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">{{ $task->status }}</span></p>
                                                                            
                                                                        </div>
                                                                            
                                                                        </div>

                                                                    <hr>
                                                                    <div class="row text-start">
                                                                        <div class="col-md-12">
                                                                            <span class="fw-medium fs-16">Assigned To</span>
                                                                            <p class="fs-15 text-secondary">
                                                                                <div class="d-flex align-items-center text-decoration-none">
                                                                                    <div class="flex-shrink-0">
                                                                                        <img src="{{ optional($task->assignee)->profile_image_url ?? asset('assets/images/default-avatar.png') }}"
                                                                                            class="rounded-circle"
                                                                                            style="width: 35px; height: 35px; object-fit: cover;"
                                                                                            alt="{{ optional($task->assignee)->username ?? 'User' }}">
                                                                                    </div>
                                                                                    <div class="ms-2">
                                                                                        <h3 class="fw-medium fs-14 mb-0">
                                                                                            {{ optional($task->assignee)->username ?? 'N/A' }}</h3>
                                                                                    </div>
                                                                                </div>
                                                                            </p>
                                                                            </div>
                                                                    </div>
                                                                    <hr>


                                                                    <div class="row my-2 text-start">
                                                                        <div class="col-md-6">
                                                                            <span class="fw-medium fs-16">Due Date</span>
                                                                            <p class="fs-15 text-secondary">{{ optional($task->due_date)->format('d M, Y') ?? 'N/A' }}</p>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                            <span class="fw-medium fs-16">Priority</span>
                                                                            <p class="fs-15 text-secondary">
                                                                            <span class="text-{{ $priorityClass }} bg-{{ $priorityClass }} bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">{{ $task->priority }}</span>
                                                                            </p>
                                                                            </div>
                                                                        </div>

                                                                    <hr>


                                                                    <div class="row text-start">
                                                                            <div class="col-md-12">
                                                                            <span class="fw-medium fs-16">Task Description</span>
                                                                            <p class="fs-15 text-secondary overflow-y-auto" style="max-height:150px;">{{ $task->task_description }}</p>
                                                                            </div> 
                                                                        </div>



                                                                    <!-- <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Task ID</label>
                                                                                <input type="text" class="form-control"
                                                                                    value="#{{ $task->id }}"
                                                                                    disabled>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-6">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Task Name</label>
                                                                                <input type="text" class="form-control"
                                                                                    value="{{ $task->task_name }}"
                                                                                    disabled>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-6">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Assigned To</label>
                                                                                <input type="text" class="form-control"
                                                                                    value="{{ optional($task->assignee)->username ?? 'N/A' }}"
                                                                                    disabled>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-6">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Status</label>
                                                                                <input type="text" class="form-control"
                                                                                    value="{{ $task->status }}" disabled>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-12">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Task
                                                                                    Description</label>
                                                                                <textarea class="form-control" style="height: 100px" disabled>{{ $task->task_description }}</textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div> -->
                                                                </div>

                                                                <div class="modal-footer border-0 p-20 pt-0">
                                                                    <button type="button"
                                                                        class="btn btn-danger fw-normal text-white"
                                                                        data-bs-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @if (auth()->user()->hasRole('Admin') || auth()->user()->can('edit_order_task'))

                                                    {{-- Edit Task Modal --}}
                                                    <div class="modal fade" id="editTaskModal{{ $task->id }}"
                                                        tabindex="-1"
                                                        aria-labelledby="editTaskModalLabel{{ $task->id }}"
                                                        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                                        <div class="modal-dialog modal-dialog-centered rounded-10"
                                                            style="max-width: 750px;">
                                                            <form class="modal-content bg-white" method="POST"
                                                                action="{{ route('orders.tasks.update', [$order->id, $task->id]) }}">
                                                                @csrf
                                                                @method('PUT')

                                                                <div class="modal-header border-border-color-40 p-20">
                                                                    <h3 class="modal-title fs-18 fw-medium mb-0"
                                                                        id="editTaskModalLabel{{ $task->id }}">
                                                                        Edit Task
                                                                    </h3>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>

                                                                <div class="modal-body p-20 pb-0">
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Task Name</label>
                                                                                <div class="form-floating">
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="task_name"
                                                                                        value="{{ $task->task_name }}"
                                                                                        required>
                                                                                    <label>Task Name</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-6">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Assigned To</label>
                                                                                <div class="form-floating">
                                                                                    <select
                                                                                        class="select2 form-control form-select"
                                                                                        name="assigned_to" required>
                                                                                        <option value="">Select User
                                                                                        </option>
                                                                                        @foreach ($order->teamMembers as $member)
                                                                                            <option
                                                                                                value="{{ $member->id }}"
                                                                                                {{ $task->assigned_to == $member->id ? 'selected' : '' }}>
                                                                                                {{ $member->username ?? $member->name }}
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                    
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-12">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Task
                                                                                    Description</label>
                                                                                <div class="form-floating">
                                                                                    <textarea class="form-control" name="task_description" style="height: 100px" required>{{ $task->task_description }}</textarea>
                                                                                    <label>Task Description</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-4">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Due Date</label>
                                                                                <input type="date" class="form-control"
                                                                                    name="due_date"
                                                                                    value="{{ optional($task->due_date)->format('Y-m-d') ?? now()->format('Y-m-d') }}"
                                                                                    required>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-4">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Priority</label>
                                                                                <div class="form-floating">
                                                                                    <select
                                                                                        class="select2 form-control form-select"
                                                                                        name="priority" required>
                                                                                        @foreach (['Low', 'Medium', 'High'] as $priority)
                                                                                            <option
                                                                                                value="{{ $priority }}"
                                                                                                {{ $task->priority === $priority ? 'selected' : '' }}>
                                                                                                {{ $priority }}
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                    
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-4">
                                                                            <div class="mb-20 text-start">
                                                                                <label class="label">Status</label>
                                                                                <div class="form-floating">
                                                                                    <select
                                                                                        class="select2 form-control form-select"
                                                                                        name="status" required>
                                                                                        @foreach (['Pending', 'Completed', 'Not Started', 'In Progress'] as $status)
                                                                                            <option
                                                                                                value="{{ $status }}"
                                                                                                {{ $task->status === $status ? 'selected' : '' }}>
                                                                                                {{ $status }}
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                    
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="modal-footer border-0 p-20 pt-0">
                                                                    <button type="button"
                                                                        class="btn btn-danger fw-normal text-white"
                                                                        data-bs-dismiss="modal">Close</button>
                                                                    <button type="submit"
                                                                        class="btn btn-primary fw-normal text-white">Update</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endif
                                                 @if (auth()->user()->hasRole('Admin'))

                                                    {{-- Delete Task Modal --}}
                                                    <div class="modal fade" id="deleteTaskModal{{ $task->id }}"
                                                        tabindex="-1"
                                                        aria-labelledby="deleteTaskModalLabel{{ $task->id }}"
                                                        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <form class="modal-content" method="POST"
                                                                action="{{ route('orders.tasks.destroy', [$order->id, $task->id]) }}">
                                                                @csrf
                                                                @method('DELETE')

                                                                <div class="modal-header">
                                                                    <h4 class="modal-title fs-5"
                                                                        id="deleteTaskModalLabel{{ $task->id }}">
                                                                        Delete Task
                                                                    </h4>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>

                                                                <div class="modal-body text-start">
                                                                    <p>Are you sure you want to delete this task?</p>
                                                                </div>

                                                                <div class="modal-footer">
                                                                    <button type="button"
                                                                        class="btn btn-danger text-white"
                                                                        data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="submit"
                                                                        class="btn btn-primary text-white">Delete</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center text-muted py-4">No tasks found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>


                {{-- Admin Logs --}}
                {{-- @if ($canSeeLogs) --}}
                    <div class="card bg-white rounded-10 border border-white mb-4">
                        <div class="p-20" style="border-bottom:2px solid #E0E0E0;">
                            <h3 class="mb-0">Order Logs</h3>
                        </div>

                        <div class="default-table-area mx-minus-1">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="fw-medium border-top-0">#</th>
                                            <th class="fw-medium border-top-0">Date / Time</th>
                                            <th class="fw-medium border-top-0">Action</th>
                                            <th class="fw-medium border-top-0">Performed By</th>
                                            <th class="fw-medium border-top-0">Id</th>
                                            <th class="fw-medium border-top-0">Title</th>
                                            <th class="fw-medium border-top-0">Status</th>
                                            <th class="fw-medium border-top-0">Deadline</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($logRows ?? [] as $log)
                                            <tr>
                                                <td>{{ $log['no'] }}</td>

                                                <td>
                                                    <span class="fw-medium text-body">
                                                        {{ $log['date'] }}
                                                    </span>
                                                </td>

                                                <td>
                                                    <span
                                                        class="text-primary bg-primary bg-opacity-10 fs-14 fw-normal d-inline-block default-badge">
                                                        {{ $log['action'] }}
                                                    </span>
                                                    <br>
                                                    {{-- <small class="text-muted">
                                                        {{ $log['order'] }}
                                                    </small> --}}
                                                </td>

                                                <td>
                                                    <div class="fw-medium text-body">
                                                        {{ $log['by'] }}
                                                    </div>
                                                    {{-- <small class="text-muted d-inline-block text-truncate"
                                                        style="max-width:220px;">
                                                        {{ $log['title'] }}
                                                    </small> --}}
                                                </td>

                                                <td>
                                                    <small class="text-muted">
                                                        {{ $log['order'] }}
                                                    </small>
                                                </td>

                                                <td>
                                                    <small class="text-muted d-inline-block text-truncate"
                                                        style="max-width:220px;">
                                                        {{ $log['title'] }}
                                                    </small>
                                                </td>

                                                <td>
                                                    @php
                                                        $logStatusClass = match ($log['status']) {
                                                            'Done' => 'success',
                                                            'On Hold' => 'warning',
                                                            'Cancelled' => 'danger',
                                                            'Revision' => 'info',
                                                            'Active' => 'success',
                                                            default => 'secondary',
                                                        };
                                                    @endphp

                                                    <span
                                                        class="text-{{ $logStatusClass }} bg-{{ $logStatusClass }} bg-opacity-10 fs-14 fw-normal d-inline-block default-badge">
                                                        {{ $log['status'] }}
                                                    </span>
                                                </td>

                                                <td>{{ $log['deadline'] }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-muted py-4">
                                                    No logs yet.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                {{-- @endif --}}
            </div>
        </div>
    </div>
    <div id="orderFileLoader" class="order-file-loader">
        <div class="order-file-loader-card">
            <div class="order-file-spinner"></div>

            <h4 id="orderFileLoaderTitle">
                Processing file...
            </h4>

            <p id="orderFileLoaderText">
                Please wait while we process your request.
            </p>
        </div>
    </div>
    {{-- File Preview Modal --}}
    <div class="modal fade" id="filePreviewModal"  tabindex="-1" aria-labelledby="filePreviewModalLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 750px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-truncate" id="filePreviewModalLabel">File Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-0" style="height: 80vh;">
                    <iframe id="filePreviewFrame" src="" style="width:100%; height:100%; border:0;"
                        allow="autoplay"></iframe>
                </div>

                <div class="modal-footer">
                    <a href="#" id="filePreviewOpenNewTab" target="_blank" class="btn btn-primary text-white">
                        Open in New Tab
                    </a>
                    <button type="button" class="btn btn-danger text-white" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>



    {{-- Preloaders --}}
    <script>
        setTimeout(function() {
            document.querySelectorAll('#loader01').forEach(el => el.style.display = 'none');
            document.querySelectorAll('#content01').forEach(el => el.classList.remove('d-none'));
        }, 1000);

        setTimeout(function() {
            document.querySelectorAll('#loader02').forEach(el => el.style.display = 'none');
            document.querySelectorAll('#content02').forEach(el => el.classList.remove('d-none'));
        }, 2000);

        setTimeout(function() {
            document.querySelectorAll('#loader03').forEach(el => el.style.display = 'none');
            document.querySelectorAll('#content03').forEach(el => el.classList.remove('d-none'));
        }, 3000);

        setTimeout(function() {
            document.querySelectorAll('#loader04').forEach(el => el.style.display = 'none');
            document.querySelectorAll('#content04').forEach(el => el.classList.remove('d-none'));
        }, 4000);

        setTimeout(function() {
            document.querySelectorAll('#loader05').forEach(el => el.style.display = 'none');
            document.querySelectorAll('#content05').forEach(el => el.classList.remove('d-none'));
        }, 5000);
    </script>

    {{-- File Preview --}}
    {{-- File Preview --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalEl = document.getElementById('filePreviewModal');
            const frame = document.getElementById('filePreviewFrame');
            const title = document.getElementById('filePreviewModalLabel');
            const openNewTab = document.getElementById('filePreviewOpenNewTab');

            if (!modalEl || !frame) return;

            const previewModal = new bootstrap.Modal(modalEl);

            function getDriveFileId(url) {
                if (!url) return null;

                let match = url.match(/\/file\/d\/([^/]+)/);
                if (match && match[1]) return match[1];

                match = url.match(/[?&]id=([^&]+)/);
                if (match && match[1]) return decodeURIComponent(match[1]);

                match = url.match(/\/document\/d\/([^/]+)/);
                if (match && match[1]) return match[1];

                match = url.match(/\/spreadsheets\/d\/([^/]+)/);
                if (match && match[1]) return match[1];

                match = url.match(/\/presentation\/d\/([^/]+)/);
                if (match && match[1]) return match[1];

                return null;
            }

            function getExtension(fileName, url) {
                const source = (fileName || url || '').split('?')[0].split('#')[0];
                const parts = source.split('.');
                return parts.length > 1 ? parts.pop().toLowerCase() : '';
            }

            function isGoogleDriveUrl(url) {
                return url.includes('drive.google.com') || url.includes('docs.google.com');
            }

            function buildPreviewUrl(url, fileName) {
                const ext = getExtension(fileName, url);
                const driveFileId = getDriveFileId(url);

                // Best for Google Drive uploaded files, including docx, pdf, images, pptx, xlsx
                if (driveFileId) {
                    return 'https://drive.google.com/file/d/' + driveFileId + '/preview';
                }

                // Images and PDF can open directly if public URL
                if (['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'txt'].includes(ext)) {
                    return url;
                }

                // Office files fallback
                if (['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'].includes(ext)) {
                    return 'https://docs.google.com/gview?embedded=1&url=' + encodeURIComponent(url);
                }

                return url;
            }

            document.querySelectorAll('.js-file-preview').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const fileUrl = this.dataset.fileUrl;
                    const fileName = this.dataset.fileName || 'File Preview';
                    const previewUrl = buildPreviewUrl(fileUrl, fileName);

                    title.textContent = fileName;
                    frame.src = previewUrl;
                    openNewTab.href = fileUrl;

                    previewModal.show();
                });
            });

            modalEl.addEventListener('hidden.bs.modal', function() {
                frame.src = '';
            });
        });
    </script>

    {{-- Task progress chart --}}
   {{-- Task progress chart --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chartEl = document.querySelector("#projects_progress_chart_two");

        if (!chartEl || typeof ApexCharts === 'undefined') {
            return;
        }

        const completedTasks = {{ (int) $completedTasks }};
        const inProgressTasks = {{ (int) $inProgressTasks }};
        const pendingTasks = {{ (int) $pendingTasks }};
        const notStartedTasks = {{ (int) $notStartedTasks }};
        const totalTasks = {{ (int) $totalTasks }};
        const taskPercent = {{ (int) $taskPercent }};

        let seriesData = [
            completedTasks,
            inProgressTasks,
            pendingTasks,
            notStartedTasks
        ];

        let labelsData = [
            'Completed',
            'In Progress',
            'Pending',
            'Not Started'
        ];

        if (totalTasks === 0) {
            seriesData = [1];
            labelsData = ['No Tasks'];
        }

        const options = {
            series: seriesData,
            chart: {
                type: 'donut',
                height: 330,
                toolbar: {
                    show: false
                }
            },
            labels: labelsData,
            colors: [
                '#10c9d4',
                '#0d83e6',
                '#7265ef',
                '#43ece9'
            ],
            stroke: {
                width: 2,
                colors: ['#ffffff']
            },
            dataLabels: {
                enabled: false
            },
            legend: {
                show: true,
                position: 'top',
                horizontalAlign: 'center',
                fontSize: '13px',
                markers: {
                    width: 12,
                    height: 12,
                    radius: 12
                },
                itemMargin: {
                    horizontal: 10,
                    vertical: 6
                }
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '66%',
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontSize: '13px',
                                color: '#64748b',
                                offsetY: 18
                            },
                            value: {
                                show: true,
                                fontSize: '28px',
                                fontWeight: 700,
                                color: '#111827',
                                offsetY: -12,
                                formatter: function() {
                                    return taskPercent + '%';
                                }
                            },
                            total: {
                                show: true,
                                label: totalTasks === 0 ? 'No Tasks' : 'Task Done',
                                color: '#64748b',
                                formatter: function() {
                                    return totalTasks === 0 ? '0%' : taskPercent + '%';
                                }
                            }
                        }
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function(value) {
                        if (totalTasks === 0) {
                            return '0 task(s)';
                        }

                        return value + ' task(s)';
                    }
                }
            },
            responsive: [{
                breakpoint: 576,
                options: {
                    chart: {
                        height: 280
                    },
                    legend: {
                        position: 'top'
                    }
                }
            }]
        };

        chartEl.innerHTML = '';

        const chart = new ApexCharts(chartEl, options);
        chart.render();
    });
</script>


{{-- ═══ ORDER CHAT SCROLL SCRIPT — FINAL ═══ --}}
<script>
(function () {

    var lastKnownMsgId  = 0;
    var initialLoadDone = false;
    var iSentMessage    = false;
    var scrollListenerAttached = false;

    function getBox() {
        return document.getElementById('order-chat-scroll-box');
    }

    function getLastMsgId() {
        var box = getBox();
        if (!box) return 0;
        var items = box.querySelectorAll('li[id^="chat-msg-"]');
        if (!items.length) return 0;
        return parseInt(items[items.length - 1].id.replace('chat-msg-', ''), 10) || 0;
    }

    // ── TOAST ─────────────────────────────────────────────────────────
    function showToast(count) {
    var toast = document.getElementById('chat-new-msg-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'chat-new-msg-toast';
        toast.style.cssText = 'position:fixed;bottom:14px;left:50%;transform:translateX(-50%);background:#1DAA61;color:white;padding:6px 18px;border-radius:20px;font-size:13px;cursor:pointer;z-index:9999;box-shadow:0 2px 8px rgba(0,0,0,0.25);white-space:nowrap;user-select:none;';
        document.body.appendChild(toast);
    }
    toast.innerHTML = '&#8595; ' + count + ' new message' + (count > 1 ? 's' : '');
    toast.style.display = 'block';

    // Timeout for hiding the toast
    setTimeout(function () {
        toast.style.display = 'none';
    }, 9000);  // Toast will hide after 3 seconds
}

    function hideToast() {
        var t = document.getElementById('chat-new-msg-toast');
        if (t) t.style.display = 'none';
    }

    function isNearBottom() {
        var box = getBox();
        if (!box) return true;
        return box.scrollTop < 120;
    }
// Done
    function attachScrollListener() {
        if (scrollListenerAttached) return;
        var box = getBox();
        if (!box) return;
        box.addEventListener('scroll', function () {
            if (isNearBottom()) hideToast();
        });
        scrollListenerAttached = true;
    }

    // ── INITIAL SCROLL — page load pe sirf ek baar ───────────────────
    function tryInitialScroll() {
        if (initialLoadDone) return;

        var box = getBox();
        if (!box) { setTimeout(tryInitialScroll, 150); return; }

        var items = box.querySelectorAll('li[id^="chat-msg-"]');
        if (!items.length) { setTimeout(tryInitialScroll, 150); return; }

        box.scrollTop = 0;
        lastKnownMsgId  = getLastMsgId();
        initialLoadDone = true;
        attachScrollListener();
    }

    // Page load
    setTimeout(tryInitialScroll, 600);

    // ── LIVEWIRE EVENTS ───────────────────────────────────────────────
    document.addEventListener('livewire:init', function () {

        // Poll ke baad — naya message check karo
        Livewire.on('chat-updated', function () {
            // initialLoadDone na ho tab bhi scroll fix karo
            if (!initialLoadDone) {
                tryInitialScroll();
                return;
            }

            attachScrollListener();

            setTimeout(function () {
                var newId = getLastMsgId();

                // Koi naya message nahi aaya
                if (newId <= lastKnownMsgId) return;

                lastKnownMsgId = newId;

                if (iSentMessage) {
                    iSentMessage = false;
                    var b = getBox();
                    if (b) b.scrollTop = 0;
                    hideToast();
                } else if (isNearBottom()) {
                    var b = getBox();
                    if (b) b.scrollTo({ top: 0, behavior: 'smooth' });
                    hideToast();
                } else {
                    showToast(1);
                }
            }, 250);
        });

        // Send ke baad — force scroll
        Livewire.on('chat-sent', function () {
            iSentMessage = true;
            hideToast();
            // Fallback agar chat-updated late aaye
            setTimeout(function () {
                if (iSentMessage) {
                    iSentMessage   = false;
                    lastKnownMsgId = getLastMsgId();
                    var b = getBox();
                    if (b) b.scrollTop = 0;
                }
            }, 800);
        });

        Livewire.on('focus-input', function () {
            setTimeout(function () {
                var inp = document.getElementById('chat-input-box');
                if (inp) inp.focus();
            }, 100);
        });
    });

    // ── REPLY CLICK ───────────────────────────────────────────────────
    document.addEventListener('click', function (e) {
        var preview = e.target.closest('.reply-preview-clickable');
        if (!preview) return;
        var targetMsg = document.getElementById('chat-msg-' + preview.dataset.targetId);
        var box = getBox();
        if (!targetMsg || !box) return;

        var offsetTop = 0;
        var el = targetMsg;
        while (el && el !== box) { offsetTop += el.offsetTop; el = el.offsetParent; }
        box.scrollTo({ top: offsetTop - 30, behavior: 'smooth' });

        targetMsg.style.transition = 'background-color 0.3s ease';
        targetMsg.style.backgroundColor = '#fff3cd';
        setTimeout(function () {
            targetMsg.style.transition = 'background-color 1s ease';
            targetMsg.style.backgroundColor = '';
        }, 1500);
    });

    // ── @ MENTION ─────────────────────────────────────────────────────
    function setupMention() {
        var input    = document.getElementById('chat-input-box');
        var dropdown = document.getElementById('mention-dropdown');
        if (!input || !dropdown) { setTimeout(setupMention, 300); return; }
        if (input.dataset.mentionReady) return;
        input.dataset.mentionReady = '1';

        input.addEventListener('input', function () {
            var before = this.value.substring(0, this.selectionStart);
            var m = before.match(/@(\w*)$/);
            if (m) {
                var q = m[1].toLowerCase(), any = false;
                dropdown.querySelectorAll('.mention-item').forEach(function (item) {
                    var show = item.dataset.username.toLowerCase().startsWith(q);
                    item.style.display = show ? '' : 'none';
                    if (show) any = true;
                });
                dropdown.style.display = any ? 'block' : 'none';
            } else {
                dropdown.style.display = 'none';
            }
        });

        dropdown.querySelectorAll('.mention-item').forEach(function (item) {
            item.addEventListener('click', function () {
                var u = this.dataset.username;
                var c = input.selectionStart;
                input.value = input.value.substring(0, c).replace(/@(\w*)$/, '@' + u + ' ') + input.value.substring(c);
                input.dispatchEvent(new Event('input', { bubbles: true }));

                // Livewire v3
                var wireEl = input.closest('[wire\\:id]');
                if (!wireEl) wireEl = document.querySelector('[wire\\:id]');
                if (wireEl && window.Livewire) {
                    var comp = Livewire.find(wireEl.getAttribute('wire:id'));
                    if (comp) comp.set('message', input.value);
                }

                dropdown.style.display = 'none';
                input.focus();
            });
        });

        document.addEventListener('click', function (e) {
            if (!dropdown.contains(e.target) && e.target !== input) dropdown.style.display = 'none';
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') dropdown.style.display = 'none';
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                dropdown.style.display = 'none';
                var form = this.closest('form');
                if (form) form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
            }
        });
    }

    setTimeout(setupMention, 700);

})();
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const loader = document.getElementById('orderFileLoader');
    const title = document.getElementById('orderFileLoaderTitle');
    const text = document.getElementById('orderFileLoaderText');

    document.querySelectorAll('.order-file-action-form').forEach(function (form) {
        form.addEventListener('submit', function () {
            if (form.dataset.submitted === '1') {
                return false;
            }

            form.dataset.submitted = '1';

            const methodInput = form.querySelector('input[name="_method"]');
            const method = methodInput ? methodInput.value.toUpperCase() : 'POST';

            if (method === 'DELETE') {
                title.textContent = 'Deleting file...';
                text.textContent = 'Please wait while we delete this order file.';
            } else if (method === 'PUT') {
                title.textContent = 'Updating file...';
                text.textContent = 'Please wait while we update this order file.';
            } else {
                title.textContent = 'Uploading file...';
                text.textContent = 'Please wait while your file uploads to Google Drive.';
            }

            if (loader) {
                loader.classList.add('is-active');
                document.body.style.overflow = 'hidden';
            }

            form.querySelectorAll('button[type="submit"]').forEach(function (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Please wait...';
            });
        });
    });
});


// sdss
// function scrollToBottom() {
//     var box = document.getElementById('order-chat-scroll-box');
//     if (box) {
//         box.scrollTop = 0;
//     }
// }

// function checkScrollPosition() {
//     var box = document.getElementById('order-chat-scroll-box');
//     var btn = document.getElementById('scroll-to-bottom-btn');
//     if (!box || !btn) return;
    
//     if (box.scrollTop > 150) {
//         btn.classList.add('scroll-btn-visible');
//     } else {
//         btn.classList.remove('scroll-btn-visible');
//     }
// }

// document.addEventListener('scroll', checkScrollPosition, true);

// // ✅ Yeh listener Livewire re-render ke baad bhi button state restore karega
// document.addEventListener('livewire:updated', function() {
//     setTimeout(checkScrollPosition, 50);
// });

// document.addEventListener('livewire:update', function() {
//     setTimeout(checkScrollPosition, 50);
// });

</script>
<script>
    document.addEventListener('livewire:init', function () {
        function initChatScrollButton() {
            const chatBox = document.getElementById('order-chat-scroll-box');
            const scrollBtn = document.getElementById('scroll-to-bottom-btn');

            if (!chatBox || !scrollBtn) return;

            function toggleScrollButton() {
                const awayFromLatest = Math.abs(chatBox.scrollTop);

                if (awayFromLatest > 80) {
                    scrollBtn.classList.add('scroll-btn-visible');
                } else {
                    scrollBtn.classList.remove('scroll-btn-visible');
                }
            }

            chatBox.onscroll = toggleScrollButton;
            toggleScrollButton();
        }

        window.scrollToBottom = function () {
            const chatBox = document.getElementById('order-chat-scroll-box');
            const scrollBtn = document.getElementById('scroll-to-bottom-btn');

            if (!chatBox) return;

            chatBox.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

            if (scrollBtn) {
                scrollBtn.classList.remove('scroll-btn-visible');
            }
        };

        initChatScrollButton(); 

        Livewire.hook('morph.updated', () => {
            setTimeout(() => {
                initChatScrollButton();
            }, 0);
        });
    });
</script>
<!-- <script>
 var tooltipTriggerList = [].slice.call(document.querySelectorAll('.qa-tooltip-btn'))
 tooltipTriggerList.map(function (tooltipTriggerEl)
 {
    return new bootstrap.Tooltip(tooltipTriggerEl)
 })
 </script> -->

<!-- select2 script  -->
<script>
    $(document).ready(function() {
        $('.select2').each(function() {

            const isMultiple = $(this).prop('multiple');
            const modal = $(this).closest('.modal');

            $(this).select2({
                width: '100%',
                placeholder: $(this).data('placeholder') || 'Select Option',
                allowClear: true,
                closeOnSelect: isMultiple ? false : true,

                // Ye line add ki hai
                dropdownParent: modal.length ? modal : $('body')
            });

            if (!isMultiple) {
                $(this).on('select2:select', function() {
                    $(this).select2('close');
                });
            }
        });
    });
</script>
<!-- select2 script end  -->

@endsection
