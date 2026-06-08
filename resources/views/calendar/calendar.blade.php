@extends('layouts.master_layout')
@section('title', 'Calendar')

@section('content')
    <style>
        .order-details109 {
            max-height: 300px;
            overflow-y: auto;
        }

        .order-details109 ul {
            padding-left: 20px;
        }

        .order-details109 p {
            margin-bottom: 10px;
        }

        .calendar-wrap .fc-daygrid-block-event .fc-event-title {
            font-size: 12px;
        }

        .calendar-wrap .fc-h-event {
            padding: 2px;
        }
    </style>

    <!-- Start Main Content Area -->

    <div class="main-content-container overflow-hidden">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            @include('layouts.breadcrumbs')
        </div>


        <div class="row">
            <div class="col-xxl-8 col-xxxl-12">
                <div class="card bg-white rounded-10 border border-white p-20 mb-4">
                    <div class="calendar-wrap">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="orderModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
                    <div class="modal-content bg-white">

                        <div class="modal-header">
                            <!-- Order Title  -->
                            <h5 class="modal-title" id="modalOrderTitle"></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <!-- <p><strong>Order ID:</strong> <span id="modalOrderId"></span></p> -->

                            <div class="row">
                                {{-- <div class="col-md-6">
                                    <span class="fw-medium fs-16 text-black">Client</span>
                                    <p><span id="modalClient" class="fs-15 text-secondary"></span></p>
                                </div> --}}

                                <div class="col-md-6">
                                    <span class="fw-medium fs-16 text-black">Progress</span>
                                    <p><span id="modalProgress" class="fs-15 text-secondary"></span></p>
                                </div>

                                <div class="col-md-6">
                                    <span class="fw-medium fs-16 text-black" id="modalDeadlineLabel">Deadline</span>
                                    <p><span id="modalDeadline" class="fs-15 text-secondary"></span></p>
                                </div>

                                <div class="col-md-6">
                                    <span class="fw-medium fs-16 text-black">Status</span>
                                    <p><span id="modalStatus" class="fs-15 text-secondary"></span></p>
                                </div>
                            </div>
                            <hr>

                            <div class="order-details109">
                                <div id="modalOrderDetails"></div>
                            </div>


                            <!-- <p><strong>Customer:</strong> <span id="modalCustomer"></span></p> -->
                            <!-- <p><strong>Amount:</strong> <span id="modalAmount"></span></p> -->
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-danger text-white" data-bs-dismiss="modal">Cancel</button>
                            <a href="#" id="viewOrderBtn" class="btn btn-primary text-white">View Order</a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
