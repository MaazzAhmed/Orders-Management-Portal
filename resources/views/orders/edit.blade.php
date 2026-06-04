@extends('layouts.master_layout')
@section('title', 'Edit Order')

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

        .daterangepicker .calendar-table {
            border: 0 !important;
            background: transparent !important;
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

        .daterangepicker td.active,
        .daterangepicker td.active:hover,
        .daterangepicker td.start-date,
        .daterangepicker td.end-date {
            background: linear-gradient(135deg, #2563eb, #7c3aed) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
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

        .note-editor.note-frame.fullscreen {
            z-index: 9999 !important;
            background: #fff !important;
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

    @php
        $subjectAreas = [
            'Public Health',
            'English Literature',
            'American Literature',
            'Antique Literature',
            'Asian Literature',
            'Linguistics',
            'Shakespeare',
            'English',
            'Paintings',
            'Architecture',
            'Drama',
            'Theatre',
            'Dance',
            'Movies',
            'Design Analysis',
            'Music Studies',
            'Advanced Art',
            'Psychology',
            'Sociology',
            'Social Issues',
            'Ethics',
            'Philosophy',
            'Political Science',
            'Government',
            'Public Administration',
            'International Relations',
            'Globalization',
            'American History',
            'Legal Issues',
            'Criminology',
            'Mathematics',
            'Business',
            'Economics',
            'Management',
            'HR Management',
            'Marketing',
            'Finance',
            'Accounting',
            'Case Study',
            'E-Commerce',
            'Logistics',
            'Science',
            'Engineering',
            'Mechanical Engineering',
            'Civil Engineering',
            'Computer Science',
            'IT Management',
            'Artificial Intelligence',
            'Web Design',
            'Geography',
            'Ecology',
            'Environmental Issues',
            'Nursing',
            'Healthcare',
            'Pharmacology',
            'Biology',
            'Chemistry',
            'Physics',
            'Law',
            'Dentistry',
            'Education Theories',
            'Journalism',
            'Advertising',
            'Anthropology',
        ];

        $countries = [
            'Afghanistan',
            'Albania',
            'Algeria',
            'Argentina',
            'Australia',
            'Austria',
            'Bangladesh',
            'Belgium',
            'Brazil',
            'Canada',
            'China',
            'Colombia',
            'Czech Republic',
            'Denmark',
            'Egypt',
            'Finland',
            'France',
            'Germany',
            'Ghana',
            'Greece',
            'Hungary',
            'India',
            'Indonesia',
            'Iran',
            'Iraq',
            'Ireland',
            'Israel',
            'Italy',
            'Japan',
            'Jordan',
            'Kenya',
            'Kuwait',
            'Lebanon',
            'Malaysia',
            'Mexico',
            'Morocco',
            'Nepal',
            'Netherlands',
            'New Zealand',
            'Nigeria',
            'Norway',
            'Oman',
            'Pakistan',
            'Philippines',
            'Poland',
            'Portugal',
            'Qatar',
            'Romania',
            'Russia',
            'Saudi Arabia',
            'Singapore',
            'South Africa',
            'South Korea',
            'Spain',
            'Sri Lanka',
            'Sweden',
            'Switzerland',
            'Thailand',
            'Turkey',
            'Ukraine',
            'United Arab Emirates',
            'United Kingdom',
            'United States',
            'Vietnam',
            'Yemen',
        ];

        $orderStartDate = optional($order->start_date ?? $order->created_at)->format('d M Y h:i A');
        $finalDeadline = optional($order->deadline)->format('d M Y h:i A');
        $writerDeadline = optional($order->writer_deadline)->format('d M Y h:i A');
    @endphp

    <div class="main-content-container overflow-hidden">
        @include('layouts.breadcrumbs')

        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <h3 class="mb-20">Edit Order</h3>

            @if (session('error'))
                <div class="alert alert-danger mb-3">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    <strong>Please fix these errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="myForm" action="{{ route('orders.update', $order->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="order-availability-box mt-2 mb-4">
                        <label class="order-availability-check">
                            <input type="checkbox" name="open_to_freelancers" value="1"
                                {{ old('open_to_freelancers', $order->open_to_freelancers) ? 'checked' : '' }}>
                            <span class="order-check-ui"></span>

                            <span class="order-check-content">
                                <strong>Mark this available for freelancers</strong>
                                <small>If checked, eligible freelancers can view and accept this order.</small>
                            </span>
                        </label>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Order ID</label>
                            <input type="text" class="form-control" value="{{ $order->order_id }}" disabled>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Order Title</label>
                            <input type="text" class="form-control" name="ordertitle"
                                value="{{ old('ordertitle', $order->order_title) }}" required>
                        </div>
                    </div>



                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Department</label>
                            <select name="department_id" class="select2 form-control form-select" required>
                                <option value="">Select Department</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}"
                                        {{ old('department_id', $order->department_id) == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Status</label>
                            <select name="status" class="select2 form-control form-select" required>
                                @foreach ($statusOptions as $status)
                                    <option value="{{ $status }}"
                                        {{ old('status', $order->status) == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @if (auth()->user()->hasRole('Admin') || auth()->user()->can('change_order_status'))
                        <div class="col-lg-12">
                            <div class="mb-20">
                                <label for="customRange1" class="form-label">
                                    Progress: <span id="rangeValue">{{ old('progress', $order->progress ?? 0) }}</span>%
                                </label>
                                <input type="range" class="form-range" name="progress" id="customRange1" min="0"
                                    max="100" value="{{ old('progress', $order->progress ?? 0) }}">
                            </div>
                        </div>
                    @endif
                    @if (auth()->user()->hasRole('Admin') || auth()->user()->can('add_team_member_to_order'))

                        <div class="col-lg-6">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">Team Members</label>
                                <select class="select2 form-control form-select" name="teammember[]" multiple="multiple"
                                    data-placeholder="Select Team Members">
                                    @foreach ($teamMembers as $member)
                                        <option value="{{ $member->id }}"
                                            {{ in_array($member->id, old('teammember', $selectedTeamMembers ?? [])) ? 'selected' : '' }}>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Service Type</label>
                            <select class="select2 form-control form-select" name="service" required>
                                <option value="">Select Service Type</option>
                                @foreach ($serviceTypes as $type)
                                    <option value="{{ $type }}"
                                        {{ old('service', $order->service_type) == $type ? 'selected' : '' }}>
                                        {{ ucwords(strtolower($type)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Product Type</label>
                            <select class="select2 form-control form-select" name="product" required>
                                <option value="">Select Product Type</option>
                                @foreach ($productTypes as $type)
                                    <option value="{{ $type }}"
                                        {{ old('product', $order->product_type) == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label>Order Created Date</label>
                            <input type="text" id="orderCreated" class="form-control" value="{{ $orderStartDate }}"
                                disabled>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label>Final Deadline</label>
                            <input type="text" id="finalDeadline" class="form-control" name="finaldeadline"
                                value="{{ old('finaldeadline', $finalDeadline) }}" required>
                            <small class="text-black fs-15 d-block mt-2" id="finalDuration">
                                Final Deadline Duration:
                            </small>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label>Writer Deadline</label>
                            <input type="text" id="writerDeadline" class="form-control" name="writerdeadline"
                                value="{{ old('writerdeadline', $writerDeadline) }}" required>
                            <small class="text-black fs-15 d-block mt-2" id="writerDuration">
                                Writer Deadline Duration:
                            </small>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Number Of Pages</label>
                            <input type="number" class="form-control" name="numofpage"
                                value="{{ old('numofpage', $order->number_of_pages) }}" min="1" required>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Academic Level</label>
                            <select class="select2 form-control form-select" name="alevel" required>
                                <option value="">Select Academic Level</option>
                                @foreach ($academicLevels as $level)
                                    <option value="{{ $level }}"
                                        {{ old('alevel', $order->academic_level) == $level ? 'selected' : '' }}>
                                        {{ $level }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Subject Area</label>
                            <select name="sarea" class="select2 form-control form-select" required>
                                <option value="">Select Subject Area</option>
                                @foreach ($subjectAreas as $subject)
                                    <option value="{{ $subject }}"
                                        {{ old('sarea', $order->subject_area) == $subject ? 'selected' : '' }}>
                                        {{ $subject }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Referencing Style</label>
                            <select name="style" class="select2 form-control form-select" required>
                                <option value="">Select Referencing Style</option>
                                @foreach ($referencingStyles as $style)
                                    <option value="{{ $style }}"
                                        {{ old('style', $order->referencing_style) == $style ? 'selected' : '' }}>
                                        {{ $style }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Number Of References</label>
                            <input type="number" class="form-control" name="numofreference"
                                value="{{ old('numofreference', $order->number_of_references) }}" min="0"
                                required>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Preferred Language Style</label>
                            <select class="select2 form-control form-select" name="preflanguage" required>
                                <option value="">Select Language Style</option>
                                @foreach ($languageStyles as $lang)
                                    <option value="{{ $lang }}"
                                        {{ old('preflanguage', $order->preferred_language_style) == $lang ? 'selected' : '' }}>
                                        {{ $lang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Signed</label>
                            <input type="text" class="form-control" name="signed"
                                value="{{ old('signed', $order->signed) }}" required>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">Order Country</label>
                            <select class="select2 form-control form-select" name="ordercountry" required>
                                <option value="">Select Order Country</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country }}"
                                        {{ old('ordercountry', $order->order_country) == $country ? 'selected' : '' }}>
                                        {{ $country }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="form-group mb-20">
                            <label class="label fs-16">Description</label>
                            <textarea id="summernote" name="description" required>{{ old('description', $order->description) }}</textarea>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <button type="submit" id="submitBtn" class="btn btn-primary text-white">
                            Update Order
                        </button>

                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-danger text-white ms-2">
                            Cancel
                        </a>
                    </div>

                </div>
            </form>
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
        $(document).ready(function() {
            function calculateDuration(start, end) {
                const diff = end.diff(start, 'minutes');

                const days = Math.floor(diff / (60 * 24));
                const hours = Math.floor((diff % (60 * 24)) / 60);
                const minutes = diff % 60;

                return days + " Days " + hours + " Hours " + minutes + " Minutes";
            }

            function getMoment(val) {
                return moment(val, "DD MMM YYYY hh:mm A");
            }

            const orderDate = getMoment($("#orderCreated").val());

            function updateFinalDuration() {
                const date = getMoment($("#finalDeadline").val());

                if (date.isValid() && orderDate.isValid()) {
                    $("#finalDuration").text("Final Deadline Duration: " + calculateDuration(orderDate, date));
                }
            }

            function updateWriterDuration() {
                const date = getMoment($("#writerDeadline").val());

                if (date.isValid() && orderDate.isValid()) {
                    $("#writerDuration").text("Writer Deadline Duration: " + calculateDuration(orderDate, date));
                }
            }

            updateFinalDuration();
            updateWriterDuration();

            $("#finalDeadline").on("change keyup", updateFinalDuration);
            $("#writerDeadline").on("change keyup", updateWriterDuration);

            $('#finalDeadline').daterangepicker({
                singleDatePicker: true,
                timePicker: true,
                timePicker24Hour: false,
                startDate: getMoment($("#finalDeadline").val()).isValid() ?
                    getMoment($("#finalDeadline").val()) : moment(),
                minDate: moment().subtract(10, 'years'),
                locale: {
                    format: 'DD MMM YYYY hh:mm A'
                }
            }, function(start) {
                $('#finalDeadline').val(start.format('DD MMM YYYY hh:mm A')).trigger('change');
            });

            $('#writerDeadline').daterangepicker({
                singleDatePicker: true,
                timePicker: true,
                timePicker24Hour: false,
                startDate: getMoment($("#writerDeadline").val()).isValid() ?
                    getMoment($("#writerDeadline").val()) : moment(),
                minDate: moment().subtract(10, 'years'),
                locale: {
                    format: 'DD MMM YYYY hh:mm A'
                }
            }, function(start) {
                $('#writerDeadline').val(start.format('DD MMM YYYY hh:mm A')).trigger('change');
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('myForm');
            const submitButton = document.getElementById('submitBtn');

            form.addEventListener('submit', function() {
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Updating...';
            });
        });
    </script>

@endsection
