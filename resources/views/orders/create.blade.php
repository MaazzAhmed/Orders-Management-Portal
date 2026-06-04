@extends('layouts.master_layout')
@section('title', 'Create Order')

@section('content')

    <style>
        .daterangepicker {
            font-family: 'Inter', 'Poppins', Arial, sans-serif !important;
            border: 0 !important;
            border-radius: 16px !important;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.18) !important;
            background: #ffffff !important;
            padding: 12px !important;
            color: #1e293b !important;
            z-index: 99999 !important;
            overflow: hidden !important;
        }

        .daterangepicker:before,
        .daterangepicker:after {
            border-bottom-color: #ffffff !important;
        }

        .daterangepicker .drp-calendar {
            max-width: 320px !important;
            padding: 0 !important;
        }

        .daterangepicker .calendar-table {
            border: 0 !important;
            background: transparent !important;
            padding: 0 !important;
        }

        .daterangepicker .calendar-table th.month {
            font-size: 14px !important;
            font-weight: 700 !important;
            color: #334155 !important;
            padding: 12px 0 !important;
        }

        .daterangepicker .calendar-table thead tr:nth-child(2) th {
            font-size: 12px !important;
            font-weight: 700 !important;
            color: #64748b !important;
            padding: 8px 0 !important;
        }

        .daterangepicker td,
        .daterangepicker th {
            width: 36px !important;
            height: 36px !important;
            min-width: 36px !important;
            line-height: 36px !important;
            border-radius: 10px !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            border: 0 !important;
        }

        .daterangepicker td.available {
            color: #334155 !important;
            background: transparent !important;
            transition: all 0.2s ease !important;
        }

        .daterangepicker td.available:hover {
            background: #eef4ff !important;
            color: #2563eb !important;
        }

        .daterangepicker td.today:not(.active) {
            background: #f1f5f9 !important;
            color: #2563eb !important;
            font-weight: 700 !important;
        }

        .daterangepicker td.active,
        .daterangepicker td.active:hover,
        .daterangepicker td.start-date,
        .daterangepicker td.end-date {
            background: linear-gradient(135deg, #2563eb, #7c3aed) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.28) !important;
        }

        .daterangepicker td.in-range {
            background: #eef4ff !important;
            color: #2563eb !important;
        }

        .daterangepicker td.off,
        .daterangepicker td.disabled,
        .daterangepicker option.disabled {
            color: #cbd5e1 !important;
            background: transparent !important;
            cursor: not-allowed !important;
            text-decoration: none !important;
        }

        .daterangepicker .prev,
        .daterangepicker .next {
            width: 36px !important;
            height: 36px !important;
            border-radius: 10px !important;
            transition: all 0.2s ease !important;
        }

        .daterangepicker .prev:hover,
        .daterangepicker .next:hover {
            background: #f1f5f9 !important;
        }

        .daterangepicker .prev span,
        .daterangepicker .next span {
            border-color: #334155 !important;
        }

        .daterangepicker .calendar-time {
            margin: 12px 0 6px !important;
            padding: 12px !important;
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 14px !important;
            font-size: 13px !important;
            color: #475569 !important;
        }

        .daterangepicker .calendar-time select {
            height: 34px !important;
            min-width: 58px !important;
            border: 1px solid #dbe3ef !important;
            border-radius: 10px !important;
            background: #ffffff !important;
            color: #1e293b !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            padding: 0 8px !important;
            outline: none !important;
            box-shadow: none !important;
        }

        .daterangepicker .calendar-time select:focus {
            border-color: #2563eb !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
        }

        .daterangepicker .drp-buttons {
            margin-top: 12px !important;
            padding: 12px 0 0 !important;
            border-top: 1px solid #eef2f7 !important;
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
        }

        .daterangepicker .drp-selected {
            margin-right: auto !important;
            color: #64748b !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            padding-right: 8px !important;
        }

        .daterangepicker .drp-buttons .btn {
            border: 0 !important;
            border-radius: 10px !important;
            padding: 8px 14px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            box-shadow: none !important;
            transition: all 0.2s ease !important;
        }

        .daterangepicker .cancelBtn {
            background: #f1f5f9 !important;
            color: #475569 !important;
        }

        .daterangepicker .cancelBtn:hover {
            background: #e2e8f0 !important;
            color: #1e293b !important;
        }

        .daterangepicker .applyBtn {
            background: linear-gradient(135deg, #2563eb, #7c3aed) !important;
            color: #ffffff !important;
        }

        .daterangepicker .applyBtn:hover {
            transform: translateY(-1px) !important;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.28) !important;
        }

        .custom-select-wrap {
            position: relative;
            width: 100%;
        }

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

        #customRange1 {
            -webkit-appearance: none;
            width: 100%;
            height: 20px;
            border-radius: 0;
            outline: none;
            background: #e9ecef;
        }

        #customRange1::-webkit-slider-runnable-track {
            height: 4px;
            background: transparent;
        }

        #customRange1::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 17px;
            height: 24px;
            border-radius: 2px;
            background: #000;
            margin-top: -10px;
            cursor: pointer;
        }

        button.applyBtn.btn.btn-sm.btn-primary {
            color: #fff;
        }

        #orderDropArea.active {
            background: #e9faff;
            border: 2px dashed #0d6efd;
        }

        .file-item {
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

        .note-editor.note-frame.fullscreen {
            z-index: 9999 !important;
            background: #fff !important;
        }

        .order-create-loader {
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

        .order-create-loader.is-active {
            display: flex;
        }

        .order-loader-card {
            width: 340px;
            max-width: calc(100% - 32px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 24px;
            padding: 34px 24px 28px;
            text-align: center;
            box-shadow: 0 24px 70px rgba(15, 23, 42, 0.28);
        }

        .order-progress-ring {
            width: 120px;
            height: 120px;
            margin: 0 auto 18px;
            position: relative;
        }

        .order-progress-ring svg {
            transform: rotate(-90deg);
        }

        .order-progress-bg {
            fill: none;
            stroke: #e5eef8;
            stroke-width: 12;
        }

        .order-progress-bar {
            fill: none;
            stroke: #0ea5e9;
            stroke-width: 12;
            stroke-linecap: round;
            stroke-dasharray: 326.73;
            stroke-dashoffset: 326.73;
            transition: stroke-dashoffset 0.25s ease;
        }

        .order-progress-percent {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #075985;
            font-size: 26px;
            font-weight: 800;
        }

        .order-loader-card h4 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 20px;
            font-weight: 800;
        }

        .order-loader-card p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .order-availability-box {
            width: 100%;
        }

        .order-availability-check {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            max-width: 520px;
            padding: 16px 18px;
            background: #ffffff;
            border: 1px solid #dbe3ef;
            border-radius: 16px;
            cursor: pointer;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.05);
            transition: all 0.2s ease;
        }

        .order-availability-check:hover {
            border-color: #2563eb;
            background: #f8fbff;
            box-shadow: 0 14px 32px rgba(37, 99, 235, 0.10);
        }

        .order-availability-check input {
            display: none;
        }

        .order-check-ui {
            width: 22px;
            height: 22px;
            min-width: 22px;
            border: 2px solid #cbd5e1;
            border-radius: 7px;
            background: #ffffff;
            position: relative;
            transition: all 0.2s ease;
        }

        .order-check-ui::after {
            content: "";
            position: absolute;
            left: 6px;
            top: 2px;
            width: 7px;
            height: 12px;
            border: solid #ffffff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg) scale(0);
            transition: all 0.2s ease;
        }

        .order-availability-check input:checked+.order-check-ui {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            border-color: transparent;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.28);
        }

        .order-availability-check input:checked+.order-check-ui::after {
            transform: rotate(45deg) scale(1);
        }

        .order-check-content {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .order-check-content strong {
            color: #0f172a;
            font-size: 15px;
            font-weight: 800;
            line-height: 1.2;
        }

        .order-check-content small {
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
        }
    </style>

    <div class="main-content-container overflow-hidden">
        @include('layouts.breadcrumbs')

        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <h3 class="mb-20">Create New Order</h3>

            <div class="row">
                <div class="col-lg-12">
                    <form id="myForm" action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="order-availability-box mt-3 mb-4">
                                <label class="order-availability-check">
                                    <input type="checkbox" name="open_to_freelancers" value="1">
                                    <span class="order-check-ui"></span>

                                    <span class="order-check-content">
                                        <strong>Mark this available for freelancers</strong>
                                        <small>If checked, eligible freelancers can view and accept this order.</small>
                                    </span>
                                </label>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Order Title</label>
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="floatingInput1"
                                            placeholder="Write Order Title" name="ordertitle">
                                        <label for="floatingInput1">Write Order Title</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">


                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <label class="label fs-16 mb-0">Department</label>

                                        @if (auth()->user()->hasRole('Admin'))
                                        <button type="button"
                                            class="btn btn-sm btn-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                            style="width:32px; height:32px;" data-bs-toggle="modal"
                                            data-bs-target="#addDepartmentModal">
                                            <i class="ri-add-line"></i>
                                        </button>
                                        @endif
                                    </div>

                                    <select name="department_id" id="departmentSelect"
                                        class="select2 form-control form-select">
                                        <option value="">Select Department</option>

                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="mb-20">
                                    <label for="customRange1" class="form-label">
                                        Progress: <span id="rangeValue">0</span>%
                                    </label>
                                    <input type="range" class="form-range" name="progress" id="customRange1"
                                        min="0" max="100" value="0">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Team Members</label>
                                    <select class="select2 form-control form-select" name="teammember[]" multiple="multiple"
                                        data-placeholder="Select Team Members">
                                        @foreach ($teamMembers as $member)
                                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Service Type</label>
                                    <select class="select2 form-control form-select" name="service">
                                        <option value="">Select Service Type</option>
                                        @foreach ($serviceTypes as $type)
                                            <option value="{{ $type }}">{{ ucwords(strtolower($type)) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Product Type</label>
                                    <select class="select2 form-control form-select" name="product">
                                        <option value="">Select Product Type</option>
                                        @foreach ($productTypes as $type)
                                            <option value="{{ $type }}">{{ $type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label>Final Deadline</label>
                                    <input type="text" class="date-range form-control"
                                        data-text="Final Deadline Duration" name="finaldeadline">
                                    <small class="text-black fs-15 d-block mt-2 duration-output">
                                        Final Deadline Duration:
                                    </small>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label>Writer Deadline</label>
                                    <input type="text" class="date-range form-control"
                                        data-text="Writer Deadline Duration" name="writerdeadline">
                                    <small class="text-black fs-15 d-block mt-2 duration-output">
                                        Writer Deadline Duration:
                                    </small>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Number Of Pages</label>
                                    <div class="form-floating">
                                        <input type="number" class="form-control" id="floatingInput2"
                                            placeholder="Number Of Pages" name="numofpage" min="1">
                                        <label for="floatingInput2">Number Of Pages</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Academic Level</label>
                                    <select class="select2 form-control form-select" name="alevel">
                                        <option value="">Select Academic Level</option>
                                        @foreach ($academicLevels as $level)
                                            <option value="{{ $level }}">{{ $level }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Subject Area</label>
                                    <select name="sarea" class="select2 form-control form-select">
                                        <option value="">Select Subject Area</option>
                                        <option value="Public Health">Public Health</option>
                                        <option value="English Literature">English Literature</option>
                                        <option value="American Literature">American Literature</option>
                                        <option value="Antique Literature">Antique Literature</option>
                                        <option value="Asian Literature">Asian Literature</option>
                                        <option value="Linguistics">Linguistics</option>
                                        <option value="Shakespeare">Shakespeare</option>
                                        <option value="English">English</option>
                                        <option value="Paintings">Paintings</option>
                                        <option value="Architecture">Architecture</option>
                                        <option value="Drama">Drama</option>
                                        <option value="Theatre">Theatre</option>
                                        <option value="Dance">Dance</option>
                                        <option value="Movies">Movies</option>
                                        <option value="Design Analysis">Design Analysis</option>
                                        <option value="Music Studies">Music Studies</option>
                                        <option value="Advanced Art">Advanced Art</option>
                                        <option value="Psychology">Psychology</option>
                                        <option value="Sociology">Sociology</option>
                                        <option value="Social Issues">Social Issues</option>
                                        <option value="Ethics">Ethics</option>
                                        <option value="Philosophy">Philosophy</option>
                                        <option value="Political Science">Political Science</option>
                                        <option value="Government">Government</option>
                                        <option value="Public Administration">Public Administration</option>
                                        <option value="International Relations">International Relations</option>
                                        <option value="Globalization">Globalization</option>
                                        <option value="American History">American History</option>
                                        <option value="Legal Issues">Legal Issues</option>
                                        <option value="Criminology">Criminology</option>
                                        <option value="Mathematics">Mathematics</option>
                                        <option value="Business">Business</option>
                                        <option value="Economics">Economics</option>
                                        <option value="Management">Management</option>
                                        <option value="HR Management">HR Management</option>
                                        <option value="Marketing">Marketing</option>
                                        <option value="Finance">Finance</option>
                                        <option value="Accounting">Accounting</option>
                                        <option value="Case Study">Case Study</option>
                                        <option value="E-Commerce">E-Commerce</option>
                                        <option value="Logistics">Logistics</option>
                                        <option value="Science">Science</option>
                                        <option value="Engineering">Engineering</option>
                                        <option value="Mechanical Engineering">Mechanical Engineering</option>
                                        <option value="Civil Engineering">Civil Engineering</option>
                                        <option value="Computer Science">Computer Science</option>
                                        <option value="IT Management">IT Management</option>
                                        <option value="Artificial Intelligence">Artificial Intelligence</option>
                                        <option value="Web Design">Web Design</option>
                                        <option value="Geography">Geography</option>
                                        <option value="Ecology">Ecology</option>
                                        <option value="Environmental Issues">Environmental Issues</option>
                                        <option value="Nursing">Nursing</option>
                                        <option value="Healthcare">Healthcare</option>
                                        <option value="Pharmacology">Pharmacology</option>
                                        <option value="Biology">Biology</option>
                                        <option value="Chemistry">Chemistry</option>
                                        <option value="Physics">Physics</option>
                                        <option value="Law">Law</option>
                                        <option value="Dentistry">Dentistry</option>
                                        <option value="Education Theories">Education Theories</option>
                                        <option value="Journalism">Journalism</option>
                                        <option value="Advertising">Advertising</option>
                                        <option value="Anthropology">Anthropology</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Referencing Style</label>
                                    <select name="style" class="select2 form-control form-select">
                                        <option value="">Select Referencing Style</option>
                                        @foreach ($referencingStyles as $style)
                                            <option value="{{ $style }}">{{ $style }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Number Of References</label>
                                    <div class="form-floating">
                                        <input type="number" class="form-control" id="floatingInput3"
                                            placeholder="Number Of References" name="numofreference" min="0">
                                        <label for="floatingInput3">Number Of References</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Preferred Language Style</label>
                                    <select class="select2 form-control form-select" name="preflanguage">
                                        <option value="">Select Language Style</option>
                                        @foreach ($languageStyles as $lang)
                                            <option value="{{ $lang }}">{{ $lang }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Signed</label>
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="floatingInput4"
                                            placeholder="Signed" name="signed">
                                        <label for="floatingInput4">Signed</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-20">
                                    <label class="label fs-16 mb-2">Order Country</label>
                                    <select class="select2 form-control form-select" name="ordercountry">
                                        <option value="">Select Order Country</option>
                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Albania">Albania</option>
                                        <option value="Algeria">Algeria</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Belgium">Belgium</option>
                                        <option value="Brazil">Brazil</option>
                                        <option value="Canada">Canada</option>
                                        <option value="China">China</option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Czech Republic">Czech Republic</option>
                                        <option value="Denmark">Denmark</option>
                                        <option value="Egypt">Egypt</option>
                                        <option value="Finland">Finland</option>
                                        <option value="France">France</option>
                                        <option value="Germany">Germany</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Greece">Greece</option>
                                        <option value="Hungary">Hungary</option>
                                        <option value="India">India</option>
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Iran">Iran</option>
                                        <option value="Iraq">Iraq</option>
                                        <option value="Ireland">Ireland</option>
                                        <option value="Israel">Israel</option>
                                        <option value="Italy">Italy</option>
                                        <option value="Japan">Japan</option>
                                        <option value="Jordan">Jordan</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Lebanon">Lebanon</option>
                                        <option value="Malaysia">Malaysia</option>
                                        <option value="Mexico">Mexico</option>
                                        <option value="Morocco">Morocco</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Netherlands</option>
                                        <option value="New Zealand">New Zealand</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Norway">Norway</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Philippines">Philippines</option>
                                        <option value="Poland">Poland</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Romania">Romania</option>
                                        <option value="Russia">Russia</option>
                                        <option value="Saudi Arabia">Saudi Arabia</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="South Africa">South Africa</option>
                                        <option value="South Korea">South Korea</option>
                                        <option value="Spain">Spain</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sweden">Sweden</option>
                                        <option value="Switzerland">Switzerland</option>
                                        <option value="Thailand">Thailand</option>
                                        <option value="Turkey">Turkey</option>
                                        <option value="Ukraine">Ukraine</option>
                                        <option value="United Arab Emirates">United Arab Emirates</option>
                                        <option value="United Kingdom">United Kingdom</option>
                                        <option value="United States">United States</option>
                                        <option value="Vietnam">Vietnam</option>
                                        <option value="Yemen">Yemen</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="form-group mb-20">
                                    <label class="label fs-16">Description</label>
                                    <textarea id="summernote" name="description"></textarea>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="form-group mb-4" id="order-file-upload">
                                    <label class="label fs-16 text-secondary">Upload File</label>

                                    <div class="form-control h-100 text-center position-relative p-4 p-lg-5"
                                        id="orderDropArea">
                                        <div class="product-upload">
                                            <label class="file-upload mb-0" for="order-upload-files"
                                                style="position:relative; z-index:2; cursor:pointer;">
                                                <i
                                                    class="ri-folder-image-line bg-primary bg-opacity-10 p-2 rounded-1 text-primary"></i>
                                                <span class="d-block text-body fs-14">
                                                    Drag and drop or <span
                                                        class="text-primary text-decoration-underline">Browse</span>
                                                </span>
                                            </label>

                                            <input class="d-none" id="order-upload-files" type="file" multiple>
                                        </div>
                                    </div>

                                    <div id="order-files-list-container" class="mt-3 position-relative"
                                        style="z-index:5;"></div>
                                </div>
                            </div>

                            <div id="uploadProgressWrapper" class="d-none mb-3">
                                <label class="text-dark fw-semibold fs-14 mb-1">
                                    Uploading files to Google Drive... <span id="uploadPercent">0</span>%
                                </label>
                                <div class="progress" style="height:10px; border-radius:8px;">
                                    <div id="uploadProgressBar"
                                        class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                        role="progressbar" style="width:0%">
                                    </div>
                                </div>
                                <small class="text-muted mt-1 d-block" id="uploadStatusText">Preparing upload...</small>
                            </div>

                            <div class="col-lg-12">
                                <button type="submit" id="submitBtn" class="btn btn-primary text-white">
                                    + Create Order
                                </button>
                            </div>
                        </div>
                        <div class="modal fade" id="addDepartmentModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 rounded-4">

                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold">
                                            Add New Department
                                        </h5>

                                        <button type="button" class="btn-close shadow-none"
                                            data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body pt-2">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">
                                                Department Name
                                            </label>

                                            <input type="text" id="newDepartmentName" class="form-control"
                                                placeholder="Enter department name">
                                        </div>

                                        <div id="departmentError" class="alert alert-danger py-2 px-3 d-none"></div>
                                    </div>

                                    <div class="modal-footer border-0 pt-0">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                            Cancel
                                        </button>

                                        <button type="button" id="saveDepartmentBtn" class="btn btn-primary">
                                            <span class="save-text">Save Department</span>
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </form>

                    <div id="orderCreateLoader" class="order-create-loader">
                        <div class="order-loader-card">
                            <div class="order-progress-ring">
                                <svg width="120" height="120" viewBox="0 0 120 120">
                                    <circle class="order-progress-bg" cx="60" cy="60" r="52"></circle>
                                    <circle class="order-progress-bar" cx="60" cy="60" r="52"></circle>
                                </svg>

                                <div class="order-progress-percent">
                                    <span id="orderProgressPercent">0</span>%
                                </div>
                            </div>

                            <h4>Order creating is in progress</h4>
                            <p id="orderLoaderText">Please wait while we save your order details.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('.select2').each(function() {
                const isMultiple = $(this).prop('multiple');

                $(this).select2({
                    width: '100%',
                    placeholder: $(this).data('placeholder') || 'Select Option',
                    allowClear: true,
                    closeOnSelect: isMultiple ? false : true
                });

                if (!isMultiple) {
                    $(this).on('select2:select', function() {
                        $(this).select2('close');
                    });
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const range = document.getElementById("customRange1");
            const value = document.getElementById("rangeValue");

            function updateSlider() {
                const val = range.value;
                value.textContent = val;

                range.style.background = `linear-gradient(
            to right,
            #0dcaf0 0%,
            #0dcaf0 ${val}%,
            #e9ecef ${val}%,
            #e9ecef 100%
        )`;
            }

            range.addEventListener("input", updateSlider);
            updateSlider();
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const dropArea = document.getElementById("orderDropArea");
            const fileInput = document.getElementById("order-upload-files");
            const fileListContainer = document.getElementById("order-files-list-container");

            let allFiles = [];

            if (!dropArea || !fileInput || !fileListContainer) {
                return;
            }

            function getFileIcon(fileName) {
                const ext = fileName.split('.').pop().toLowerCase();

                if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) return 'ri-image-line text-success';
                if (['pdf'].includes(ext)) return 'ri-file-pdf-line text-danger';
                if (['doc', 'docx'].includes(ext)) return 'ri-file-word-line text-primary';
                if (['xls', 'xlsx', 'csv'].includes(ext)) return 'ri-file-excel-line text-success';
                if (['zip', 'rar'].includes(ext)) return 'ri-file-zip-line text-warning';
                if (['txt'].includes(ext)) return 'ri-file-text-line text-secondary';

                return 'ri-file-line text-muted';
            }

            function formatSize(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / 1048576).toFixed(2) + ' MB';
            }

            function escapeHtml(value) {
                return String(value || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function renderFiles() {
                fileListContainer.innerHTML = "";

                allFiles.forEach((fileObj, index) => {
                    const iconClass = getFileIcon(fileObj.file.name);

                    const html = `
                <div class="file-item mb-3 p-3 border rounded bg-white shadow-sm">
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <input type="text"
                                class="form-control form-control-sm file-name-input"
                                placeholder="Enter file name"
                                value="${escapeHtml(fileObj.customName)}"
                                data-index="${index}">
                        </div>

                        <div class="col-md-8">
                            <input type="text"
                                class="form-control form-control-sm file-description-input"
                                placeholder="Enter file description"
                                value="${escapeHtml(fileObj.description)}"
                                data-index="${index}">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <i class="${iconClass} fs-20"></i>
                            <span>${escapeHtml(fileObj.file.name)}</span>
                            <small class="text-muted">(${formatSize(fileObj.file.size)})</small>
                        </div>

                        <button type="button" class="btn btn-sm btn-danger remove-file" data-index="${index}">
                            X
                        </button>
                    </div>
                </div>
            `;

                    fileListContainer.insertAdjacentHTML("beforeend", html);
                });
            }

            function addFiles(newFiles) {
                Array.from(newFiles).forEach(file => {
                    allFiles.push({
                        file: file,
                        customName: "",
                        description: ""
                    });
                });

                renderFiles();
            }

            fileInput.addEventListener("change", function() {
                addFiles(this.files);
                this.value = "";
            });

            dropArea.addEventListener("click", function(e) {
                if (
                    e.target.closest('input') ||
                    e.target.closest('label') ||
                    e.target.closest('.product-upload')
                ) {
                    return;
                }

                fileInput.click();
            });
            fileInput.addEventListener("click", function(e) {
                e.stopPropagation();
            });

            dropArea.addEventListener("dragover", function(e) {
                e.preventDefault();
                dropArea.classList.add("active");
            });

            dropArea.addEventListener("dragleave", function() {
                dropArea.classList.remove("active");
            });

            dropArea.addEventListener("drop", function(e) {
                e.preventDefault();
                dropArea.classList.remove("active");
                addFiles(e.dataTransfer.files);
            });

            fileListContainer.addEventListener("click", function(e) {
                const btn = e.target.closest(".remove-file");

                if (!btn) return;

                const index = Number(btn.dataset.index);
                allFiles.splice(index, 1);
                renderFiles();
            });

            fileListContainer.addEventListener("input", function(e) {
                const index = Number(e.target.dataset.index);

                if (!Number.isInteger(index) || !allFiles[index]) return;

                if (e.target.classList.contains("file-name-input")) {
                    allFiles[index].customName = e.target.value;
                }

                if (e.target.classList.contains("file-description-input")) {
                    allFiles[index].description = e.target.value;
                }
            });

            fileListContainer.addEventListener("keydown", function(e) {
                if (
                    e.key === "Enter" &&
                    (
                        e.target.classList.contains("file-name-input") ||
                        e.target.classList.contains("file-description-input")
                    )
                ) {
                    e.preventDefault();
                }
            });

            window.orderSelectedFiles = allFiles;
        });
    </script>

    <script>
        document.getElementById("myForm").addEventListener("submit", function(e) {
            e.preventDefault();

            const form = this;
            const btn = document.getElementById("submitBtn");
            const wrapper = document.getElementById("uploadProgressWrapper");
            const bar = document.getElementById("uploadProgressBar");
            const percent = document.getElementById("uploadPercent");
            const statusTxt = document.getElementById("uploadStatusText");

            const loader = document.getElementById("orderCreateLoader");
            const ringPercent = document.getElementById("orderProgressPercent");
            const ringBar = document.querySelector("#orderCreateLoader .order-progress-bar");
            const loaderText = document.getElementById("orderLoaderText");

            const radius = 52;
            const circumference = 2 * Math.PI * radius;

            let fakeProgress = 0;
            let fakeTimer = null;

            if (ringBar) {
                ringBar.style.strokeDasharray = circumference;
                ringBar.style.strokeDashoffset = circumference;
            }

            function setRingProgress(value) {
                value = Math.min(Math.max(Math.round(value), 0), 99);
                const offset = circumference - (value / 100) * circumference;

                if (ringPercent) ringPercent.textContent = value;
                if (ringBar) ringBar.style.strokeDashoffset = offset;
            }

            function setFinalProgress() {
                const offset = circumference - circumference;

                if (ringPercent) ringPercent.textContent = 100;
                if (ringBar) ringBar.style.strokeDashoffset = offset;
            }

            function startProcessingProgress(startFrom) {
                fakeProgress = Math.max(startFrom, fakeProgress);

                clearInterval(fakeTimer);

                fakeTimer = setInterval(function() {
                    if (fakeProgress < 82) {
                        fakeProgress += 1;
                        loaderText.textContent = 'Saving order details...';
                        statusTxt.textContent = 'Saving order details...';
                    } else if (fakeProgress < 92) {
                        fakeProgress += 0.5;
                        loaderText.textContent = 'Uploading files to Google Drive...';
                        statusTxt.textContent = 'Uploading files to Google Drive...';
                    } else if (fakeProgress < 97) {
                        fakeProgress += 0.2;
                        loaderText.textContent = 'Creating notifications and emails...';
                        statusTxt.textContent = 'Creating notifications and emails...';
                    } else {
                        loaderText.textContent = 'Finalizing order. Please wait...';
                        statusTxt.textContent = 'Finalizing order. Please wait...';
                    }

                    setRingProgress(fakeProgress);
                    bar.style.width = Math.round(fakeProgress) + '%';
                    percent.textContent = Math.round(fakeProgress);
                }, 650);
            }

            const desc = $('#summernote').summernote('code');

            if (!desc || desc === '<p><br></p>') {
                alert('Please enter a description.');
                return;
            }

            const formData = new FormData(form);
            const selectedFiles = window.orderSelectedFiles || [];

            selectedFiles.forEach(f => {
                formData.append('files[]', f.file);
                formData.append('filenames[]', f.customName || f.file.name);
                formData.append('file_descriptions[]', f.description || '');
            });

            wrapper.classList.remove('d-none');

            if (loader) {
                loader.classList.add('is-active');
                document.body.style.overflow = 'hidden';
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Submitting...';

            setRingProgress(3);
            bar.style.width = '3%';
            percent.textContent = 3;
            statusTxt.textContent = 'Preparing order...';
            loaderText.textContent = 'Preparing order...';

            const xhr = new XMLHttpRequest();

            xhr.upload.addEventListener("progress", ev => {
                if (ev.lengthComputable) {
                    const uploadPct = Math.round((ev.loaded / ev.total) * 100);

                    // Upload ko total process ka max 60% rakho.
                    const totalPct = Math.min(60, Math.round(uploadPct * 0.6));

                    fakeProgress = Math.max(fakeProgress, totalPct);

                    setRingProgress(fakeProgress);
                    bar.style.width = fakeProgress + '%';
                    percent.textContent = fakeProgress;

                    loaderText.textContent = uploadPct < 100 ?
                        `Uploading files to server... ${uploadPct}%` :
                        'Files uploaded to server. Processing order...';

                    statusTxt.textContent = loaderText.textContent;

                    if (uploadPct >= 100) {
                        startProcessingProgress(61);
                    }
                }
            });

            xhr.addEventListener("load", function() {
                clearInterval(fakeTimer);

                try {
                    const res = JSON.parse(xhr.responseText);

                    if (res.success) {
                        bar.style.width = '100%';
                        bar.classList.remove('progress-bar-animated');
                        bar.classList.add('bg-success');

                        percent.textContent = 100;
                        setFinalProgress();

                        statusTxt.textContent = 'Order created! Redirecting...';
                        loaderText.textContent = 'Order created successfully. Redirecting...';

                        setTimeout(() => window.location.href = res.redirect, 700);
                    } else {
                        handleError(res.message || 'Something went wrong.');
                    }
                } catch {
                    handleError('Unexpected server response.');
                }
            });

            xhr.addEventListener("error", () => {
                clearInterval(fakeTimer);
                handleError('Network error.');
            });

            function handleError(msg) {
                clearInterval(fakeTimer);

                bar.classList.add('bg-danger');
                bar.classList.remove('progress-bar-animated');

                statusTxt.textContent = 'Error: ' + msg;

                if (loader) {
                    loader.classList.remove('is-active');
                    document.body.style.overflow = '';
                }

                btn.disabled = false;
                btn.innerHTML = '+ Create Order';

                alert(msg);
            }

            xhr.open("POST", form.action);
            xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
            xhr.send(formData);
        });
    </script>

    <script>
        $(document).ready(function() {
            function calcDuration(start, end) {
                const diff = end.diff(start, 'minutes');

                return `${Math.floor(diff / (60 * 24))} Days ${Math.floor((diff % (60 * 24)) / 60)} Hours ${diff % 60} Minutes`;
            }

            $('.date-range').each(function() {
                const input = $(this);
                const out = input.closest('.mb-20').find('.duration-output');
                const label = input.data('text') || 'Duration';

                input.daterangepicker({
                    timePicker: true,
                    timePicker24Hour: false,
                    startDate: moment(),
                    endDate: moment().add(5, 'hours'),
                    minDate: moment(),
                    locale: {
                        format: 'DD MMM YYYY hh:mm A'
                    }
                }, function(start, end) {
                    out.text(label + ': ' + calcDuration(start, end));
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                height: 200,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                    ['fontname', ['fontname']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['insert', ['link', 'picture', 'video', 'table', 'hr']],
                    ['view', ['fullscreen', 'codeview', 'help']],
                    ['misc', ['undo', 'redo']]
                ],
                fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New', 'Times New Roman',
                    'Verdana'
                ],
                placeholder: 'Write description here...'
            });
        });
    </script>

    <script>
document.addEventListener("DOMContentLoaded", function() {

    const saveBtn = document.getElementById("saveDepartmentBtn");

    if (!saveBtn) return;

    saveBtn.addEventListener("click", function() {

        const input = document.getElementById("newDepartmentName");
        const errorBox = document.getElementById("departmentError");
        const departmentName = input.value.trim();

        errorBox.classList.add("d-none");
        errorBox.innerHTML = "";

        if (!departmentName) {
            errorBox.innerHTML = "Department name is required.";
            errorBox.classList.remove("d-none");
            return;
        }

        saveBtn.disabled = true;
        saveBtn.querySelector(".save-text").innerHTML =
            '<i class="fa fa-spinner fa-spin"></i> Saving...';

        fetch("{{ route('departments.store.ajax') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            },
            body: JSON.stringify({
                name: departmentName
            })
        })
        .then(res => res.json())
        .then(res => {

            if (res.success) {

                const select = $('#departmentSelect');

                const option = new Option(
                    res.department.name,
                    res.department.id,
                    true,
                    true
                );

                select.append(option).trigger('change');

                input.value = '';

                bootstrap.Modal.getInstance(
                    document.getElementById('addDepartmentModal')
                ).hide();

                Swal.fire({
                    position: "top-end",
                    icon: "success",
                    title: "Department added successfully",
                    showConfirmButton: false,
                    timer: 1500
                });

            } else {
                throw new Error('Failed');
            }
        })
        .catch(err => {

            errorBox.innerHTML = "Unable to create department.";
            errorBox.classList.remove("d-none");

        })
        .finally(() => {

            saveBtn.disabled = false;

            saveBtn.querySelector(".save-text").innerHTML =
                'Save Department';
        });
    });
});
</script>

@endsection
