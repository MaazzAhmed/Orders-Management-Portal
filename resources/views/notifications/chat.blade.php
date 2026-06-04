@extends('layouts.master_layout')
@section('title', 'Chat Notifications')

@section('content')
    <div class="main-content-container overflow-hidden">
        @include('layouts.breadcrumbs')

        <div class="card bg-white rounded-10 border border-white mb-4">
            <h3 class="p-20">Chat Notifications</h3>

            <div class="default-table-area mx-minus-1 table-to-do-list">
                <div class="table-responsive">
                    <table class="table align-middle w-100">
                        <thead>
                            <tr>
                                {{-- <th class="fw-medium">Notification ID</th> --}}
                                <th class="fw-medium">Timestamp</th>
                                <th class="fw-medium">Sender</th>
                                <th class="fw-medium">Order</th>
                                <th class="fw-medium">Content</th>
                                <th class="fw-medium">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($notifications as $notification)
                                @php
                                    $isUnread = (int) $notification->is_seen === 0;
                                @endphp

                                <tr>
                                    {{-- <td class="text-body">#{{ $notification->id }}</td> --}}

                                    <td class="text-body">
                                        {{ \Carbon\Carbon::parse($notification->created_at)->format('d M, Y h:i A') }}
                                    </td>

                                    <td class="text-secondary fw-medium">
                                        {{ $notification->sender_name ?? 'User' }}
                                    </td>

                                    <td class="text-body">
                                        {{ $notification->order_ref ?? 'N/A' }}
                                    </td>

                                    <td class="text-body">
                                        <a href="{{ route('orders.show', $notification->order_id) }}"
                                            class="text-decoration-none">
                                            <p class="fs-16 lh-1-8 text-secondary fw-medium mb-0">
    {{ $notification->chat_message ?? 'New message in ' . ($notification->order_ref ?? 'Order') }}
                                            </p>
                                        </a>
                                    </td>

                                    <td>
                                        @if ($isUnread)
                                            <span
                                                class="text-danger bg-danger bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                Unread
                                            </span>
                                        @else
                                            <span
                                                class="text-success bg-success bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                Read
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No chat notifications found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div
                    class="d-flex justify-content-center justify-content-sm-between align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                    <span class="fs-15">
                        Showing {{ $notifications->firstItem() ?? 0 }} to {{ $notifications->lastItem() ?? 0 }} of
                        {{ $notifications->total() }} entries
                    </span>

                    <nav class="custom-pagination" aria-label="Page navigation">
                        <ul class="pagination mb-0 justify-content-center">
                            <li class="page-item {{ $notifications->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link icon" href="{{ $notifications->previousPageUrl() ?: '#' }}">
                                    <i class="material-symbols-outlined">west</i>
                                </a>
                            </li>

                            @foreach ($notifications->getUrlRange(1, $notifications->lastPage()) as $page => $url)
                                <li class="page-item">
                                    <a class="page-link {{ $notifications->currentPage() == $page ? 'active' : '' }}"
                                        href="{{ $url }}">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endforeach

                            <li class="page-item {{ $notifications->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link icon" href="{{ $notifications->nextPageUrl() ?: '#' }}">
                                    <i class="material-symbols-outlined">east</i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
@endsection
