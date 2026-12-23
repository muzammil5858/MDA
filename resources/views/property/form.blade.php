<x-app-layout>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';</script>
    <style>
        p { color: grey }
        .select2-container{
            width:100% !important;
            margin-bottom:15px;
        }
        .select2-container--default .select2-selection--single{
            background:#ECEFF1 !important;
            border:1px solid #ccc !important;
            border-radius:0 !important;
            height:42px !important;
            padding:0 15px;
            display:flex;
            align-items:center;
        }
        .required-star {
            color: red;
            font-weight: bold;
            margin-left: 2px;
        }
        .select2-container--default .select2-selection__rendered{
            color:#2C3E50 !important;
            line-height:40px !important;
            padding-left:0 !important;
            font-size:16px;
            letter-spacing:1px;
        }
        .select2-container--default .select2-selection__arrow{
            height:40px !important;
            right:10px !important;
        }
        .select2-container--default.select2-container--focus .select2-selection--single{
            border:1px solid #03346E !important;
            box-shadow:none !important;
        }
        .select2-dropdown{
            border:1px solid #03346E !important;
        }
        .select2-search__field{
            border:none !important;
            outline:none !important;
            box-shadow:none !important;
        }
        #heading {
            text-transform: uppercase;
            color: #03346E;
            font-weight: bolder;
            font-size: 1.5rem;
        }
        #msform { text-align: center; position: relative; margin-top: 20px }
        #msform fieldset {
            background: white;
            border: 0 none;
            border-radius: 0.5rem;
            box-sizing: border-box;
            width: 100%;
            margin: 0;
            padding-bottom: 20px;
            position: relative
        }
        .form-card { text-align: left }
        #msform fieldset:not(:first-of-type) { display: none }
        #msform input,
        #msform textarea,
        #msform select {
            padding: 8px 15px 8px 15px;
            border: 1px solid #ccc;
            border-radius: 0px;
            margin-bottom: 15px;
            margin-top: 2px;
            width: 100%;
            box-sizing: border-box;
            font-family: montserrat;
            color: #2C3E50;
            background-color: #ECEFF1;
            font-size: 16px;
            letter-spacing: 1px
        }
        #msform input:focus,
        #msform textarea:focus {
            -moz-box-shadow: none !important;
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
            border: 1px solid #03346E;
            outline-width: 0
        }
        #msform .action-button {
            width: 100px;
            background: #03346E;
            font-weight: bold;
            color: white;
            border: 0 none;
            border-radius: 0px;
            cursor: pointer;
            padding: 10px 5px;
            margin: 10px 0px 10px 5px;
            float: right
        }
        #msform .action-button:hover,
        #msform .action-button:focus { background-color: #311B92 }
        #msform .action-button:disabled {
            background-color: #9aa5b1;
            cursor: not-allowed;
        }
        #msform .action-button-previous {
            width: 100px;
            background: #616161;
            font-weight: bold;
            color: white;
            border: 0 none;
            border-radius: 0px;
            cursor: pointer;
            padding: 10px 5px;
            margin: 10px 5px 10px 0px;
            float: right
        }
        #msform .action-button-previous:hover,
        #msform .action-button-previous:focus { background-color: #000000 }
        .card { z-index: 0; border: none; position: relative }
        .fs-title {
            font-size: 25px;
            color: #03346E;
            margin-bottom: 15px;
            font-weight: normal;
            text-align: left
        }
        .steps {
            font-size: 25px;
            color: gray;
            margin-bottom: 10px;
            font-weight: normal;
            text-align: right
        }
        #progressbar { margin-bottom: 30px; overflow: hidden; color: lightgrey }
        #progressbar .active { color: #03346E }
        #progressbar li {
            list-style-type: none;
            font-size: 14px;
            width: 25%;
            float: left;
            position: relative;
            font-weight: 400;
            cursor: pointer;
        }
        #progressbar li:before {
            width: 50px;
            height: 50px;
            line-height: 45px;
            display: block;
            font-size: 20px;
            color: #ffffff;
            background: lightgray;
            border-radius: 50%;
            margin: 0 auto 10px auto;
            padding: 2px
        }
        #progressbar #detail:before { content: "1"; font-family: FontAwesome; }
        #progressbar #price:before { content: "2"; font-family: FontAwesome; }
        #progressbar #transferees:before { content: "3"; font-family: FontAwesome; }
        #progressbar #attachments:before { content: "4"; font-family: FontAwesome; }
        #progressbar li:after {
            content: '';
            width: 100%;
            height: 2px;
            background: lightgray;
            position: absolute;
            left: 0;
            top: 25px;
            z-index: -1
        }
        #progressbar li.active:before,
        #progressbar li.active:after { background: #03346E }
        .progress { height: 20px }
        .progress-bar { background-color: #03346E }

        .transferee-block, .current-owner-block {
            border: 1px dashed #03346E;
            border-radius: 6px;
            padding: 20px;
            margin-bottom: 20px;
            position: relative;
            background-color: #f8f9fa;
        }

        .remove-transferee, .remove-owner {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 9999;
            background: #c0392b !important;
            color: #fff !important;
            border: none !important;
            border-radius: 4px;
            padding: 8px 15px !important;
            cursor: pointer !important;
            font-size: 14px !important;
            display: block !important;
            width: auto !important;
        }

        .remove-transferee:hover, .remove-owner:hover {
            background: #e74c3c !important;
        }

        #add-transferee, #add-owner {
            background: #03346E;
            color: #fff;
            border: none;
            border-radius: 4px;
            padding: 8px 18px;
            cursor: pointer;
            margin-bottom: 20px;
            width: auto;
        }

        #add-transferee:hover, #add-owner:hover {
            background: #021a3a;
        }

        .file-hint { font-size: 12px; color: #888; margin-top: -10px; margin-bottom: 15px; }
        #form-alert-box {
            display: none;
            text-align: left;
        }
        #upload-progress-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 99999;
    justify-content: center;
    align-items: center;
}
#upload-progress-card {
    background: #fff;
    border-radius: 10px;
    padding: 30px 40px;
    text-align: center;
    width: 320px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.3);
}
#upload-progress-card h4 {
    color: #03346E;
    margin-bottom: 15px;
    font-weight: bold;
}
#upload-progress-card .progress {
    height: 22px;
    border-radius: 20px;
    background: #ECEFF1;
}
#upload-progress-card .progress-bar {
    background-color: #03346E;
    font-weight: bold;
    font-size: 13px;
    line-height: 22px;
}
#upload-progress-percent {
    margin-top: 10px;
    font-size: 15px;
    color: #2C3E50;
}
    </style>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-10 col-md-10 text-center p-0 mt-3 mb-2">
                <div class="card px-4 pt-4 pb-0 mt-3 mb-3">
                    <h2 id="heading">MirPur Development Authority - Property Allotment</h2>
                    <p>Fill all form's fields to go to next step</p>
                    <form id="msform" action="{{ route('formSubmission') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- progressbar -->
                        <ul id="progressbar">
                            <li class="active" id="detail"><strong>Property Detail</strong></li>
                            <li id="price"><strong>Payment</strong></li>
                            <li id="transferees"><strong>Plot History</strong></li>
                            <li id="attachments"><strong>Attachments</strong></li>
                        </ul>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-12">
                                <div id="form-alert-box" class="alert"></div>

                                @if(session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif
                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- ===================== STEP 1 : PROPERTY DETAIL ===================== --}}
                        <fieldset id="step-1">
                            <div class="form-card">
                                <div class="row">
                                    <div class="col-7"><h2 class="fs-title">Property Detail:</h2></div>
                                    <div class="col-5"><h2 class="steps">Step 1 - 4</h2></div>
                                </div>

                                <div class="form-row">
                                    <div class="col-md-3">
                                        <div class="form-row mx-1">
                                            <div class="col-6 px-0">
                                                <label>Application No.</label>
                                                <input type="text" class="form-control" name="application_no"
                                                    placeholder="Application No."
                                                    value="{{ $property->application_no ?? '' }}">
                                            </div>
                                            <div class="col-6 px-0">
                                                <label>Application Date</label>
                                                <input type="date" class="form-control datepicker" name="application_date"
                                                    placeholder="Select Date"
                                                    value="{{ $property->application_date ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Plot No. <span class="required-star">*</span></label>
                                        <input type="text" class="form-control" name="plot_no"
                                            placeholder="Plot No."
                                            value="{{ $property->plot_no ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Sector <span class="required-star">*</span></label>
                                        <select name="sector_id" id="sector" class="form-control">
                                            <option value="">Select Sector</option>
                                            @foreach($sectors as $sector)
                                                <option value="{{ $sector->id }}"
                                                    {{ old('sector_id', $property->sector_id ?? '') == $sector->id ? 'selected' : '' }}>
                                                    {{ $sector->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Block <span class="required-star">*</span></label>
                                        <select name="block_id" id="block" class="form-control">
                                            <option value="">Select Block</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Sub Block</label>
                                        <select name="sub_block_id" id="sub_block" class="form-control">
                                            <option value="">Select Sub Block</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="row mx-0">
                                            <div class="col-4 px-0">
                                                <label>Kanal</label>
                                                <input type="number" class="form-control" name="kanal"
                                                min="0"
                                                    placeholder="Kanal" value="{{ $property->kanal ?? '' }}">
                                            </div>
                                            <div class="col-4 px-0">
                                                <label>Marla</label>
                                                <input type="number" class="form-control" name="marla"  min="0"
                                                    placeholder="Marla" value="{{ $property->marla ?? '' }}">
                                            </div>
                                            <div class="col-4 px-0">
                                                <label>Sq Ft</label>
                                                <input type="number" class="form-control" name="sqrft"  min="0"
                                                    placeholder="Sq Ft" value="{{ $property->sqrft ?? '' }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <label>Size</label>
                                        <input type="text" class="form-control" name="size"
                                            placeholder="Enter Size" value="{{ $property->size ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Form_no.</label>
                                        <input type="text" class="form-control" name="form_no"
                                            placeholder="Enter Form_no." value="{{ $property->form_no ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Initial Draft Number</label>
                                        <input type="text" class="form-control" name="initial_draft_number"
                                            placeholder="Initial Draft Number" value="{{ $property->initial_draft_number ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Draft Amount/Down Payment</label>
                                        <input type="number" class="form-control" name="initial_draft_amount"  min="0"
                                            placeholder="Draft Amount/Down Payment" value="{{ $property->initial_draft_amount ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Initial Draft Date</label>
                                        <input type="date" class="form-control datepicker" name="initial_draft_date"
                                            placeholder="Select Date" value="{{ $property->initial_draft_date ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Initial Notice No. (Allotment Letter)</label>
                                        <input type="text" class="form-control" name="initial_notice_no"
                                            placeholder="Initial Notice No." value="{{ $property->payment->initial_notice_no ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Initial Notice Date</label>
                                        <input type="date" class="form-control datepicker" placeholder="Select Date"
                                            name="initial_notice_date" value="{{ $property->payment->initial_notice_date ?? '' }}">
                                    </div>
                                </div>





                                <div class="form-row">
                                    <div class="col-md-3">
                                        <label for="name">Property Category</label>
                                        <select name="category" id="" class="form-control">
                                            <option value="">Select Category</option>
                                            <option {{ $property && $property->category == 'House' ? 'selected' : '' }} value="House">House</option>
                                            <option {{ $property && $property->category == 'Commercial' ? 'selected' : '' }} value="Commercial">Commercial</option>
                                            <option {{ $property && $property->category == 'Plot' ? 'selected' : '' }} value="Plot">Plot</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="approved_scheme">Mode of Allottment</label>
                                        <select name="mode_allottment" id="mode_allottment" class="form-control">
                                            <option value="">Select Allottment</option>
                                            <option value="Balloting" {{ old('mode_allottment', $property->mode_allottment ?? '') == 'Balloting' ? 'selected' : '' }}>Balloting</option>
                                            <option value="Auction" {{ old('mode_allottment', $property->mode_allottment ?? '') == 'Auction' ? 'selected' : '' }}>Auction</option>
                                            <option value="By_Chairman" {{ old('mode_allottment', $property->mode_allottment ?? '') == 'By_Chairman' ? 'selected' : '' }}>By Chairman</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label>Serial No of Balloting</label>
                                        <input type="text" class="form-control" name="balloting_serial_no"
                                            placeholder="Serial No of Balloting" value="{{ $property->balloting_serial_no ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Transfer Count</label>
                                        <input type="number" class="form-control" name="transfer_count"
                                            id="transfer_count" placeholder="Number of Transfers" min="0"
                                            value="{{ old('transfer_count', $property->transfer_count ?? '') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Ownership Type</label>
                                        <select name="ownership_type" id="ownership_type" class="form-control">
                                            <option value="">Select Ownership Type</option>
                                            <option value="single" {{ old('ownership_type', $property->ownership_type ?? '') == 'single' ? 'selected' : '' }}>Single Owner</option>
                                            <option value="multiple" {{ old('ownership_type', $property->ownership_type ?? '') == 'multiple' ? 'selected' : '' }}>Multiple Owner</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Allotment Type</label>
                                        <select name="allotment_type" id="allotment_type" class="form-control">
                                            <option value="">Select Allotment</option>
                                            <option value="original" {{ old('allotment_type', $property->allotment_type ?? '') == 'original' ? 'selected' : '' }}>Original Allottee</option>
                                            <option value="transferee" {{ old('allotment_type', $property->allotment_type ?? '') == 'transferee' ? 'selected' : '' }}>Transferee</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Adjacent Allotment Section --}}
                                <div class="row mt-4">
                                    <div class="col-12"><h2 class="fs-title">Adjacent Allotment:</h2></div>
                                </div>
                                <div class="form-row">
                                    <div class="col-md-3">
                                        <label>Has Adjacent Area?</label>
                                        <select name="has_adjacent_area" id="has_adjacent_area" class="form-control">
                                            <option value="">Select Option</option>
                                            <option value="yes" {{ old('has_adjacent_area', $property->has_adjacent_area ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                                            <option value="no" {{ old('has_adjacent_area', $property->has_adjacent_area ?? '') == 'no' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row" id="adjacent_fields_div" style="display: {{ old('has_adjacent_area', $property->has_adjacent_area ?? '') == 'yes' ? 'flex' : 'none' }};">
                                    <div class="col-md-3">
                                        <label>Adjacent Area / Size</label>
                                        <input type="text" class="form-control" name="adjacent_area"
                                            placeholder="Adjacent Area" value="{{ $property->adjacent_area ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Original Size</label>
                                        <input type="text" class="form-control" name="original_size"
                                            placeholder="Original Size" value="{{ $property->original_size ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Adjacent Price</label>
                                        <input type="number" class="form-control" name="adjacent_price" min="0" step="0.01"
                                            placeholder="Adjacent Price" value="{{ $property->adjacent_price ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Adjacent Allotment No.</label>
                                        <input type="text" class="form-control" name="adjacent_allotment_no"
                                            placeholder="Adjacent Allotment No" value="{{ $property->adjacent_allotment_no ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Adjacent Allotment Date</label>
                                        <input type="date" class="form-control datepicker" name="adjacent_allotment_date"
                                            placeholder="Select Date" value="{{ $property->adjacent_allotment_date ?? '' }}">
                                    </div>
                                </div>

                                {{-- Revising Notice Section --}}
                                <div class="row mt-4">
                                    <div class="col-12"><h2 class="fs-title">Revising Notice:</h2></div>
                                </div>
                                <div class="form-row">
                                    <div class="col-md-3">
                                        <label>Revising Notice No.</label>
                                        <input type="text" class="form-control" name="revising_notice_no"
                                            placeholder="Revising Notice No" value="{{ $property->revising_notice_no ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Revising Notice Date</label>
                                        <input type="date" class="form-control datepicker" name="revising_notice_date"
                                            placeholder="Select Date" value="{{ $property->revising_notice_date ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Revising Notice Status</label>
                                        <select name="revising_notice_status" id="revising_notice_status" class="form-control">
                                            <option value="">Select Status</option>
                                            <option value="canceled" {{ old('revising_notice_status', $property->revising_notice_status ?? '') == 'canceled' ? 'selected' : '' }}>Canceled</option>
                                            <option value="restored" {{ old('revising_notice_status', $property->revising_notice_status ?? '') == 'restored' ? 'selected' : '' }}>Restored</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3" id="revising_penalty_div" style="display: {{ old('revising_notice_status', $property->revising_notice_status ?? '') == 'restored' ? 'block' : 'none' }};">
                                        <label>Penalty Amount</label>
                                        <input type="number" class="form-control" name="revising_penalty_amount" min="0" step="0.01"
                                            placeholder="Penalty Amount" value="{{ $property->revising_penalty_amount ?? '' }}">
                                    </div>
                                </div>

                                {{-- Allottee Section --}}
                                <div class="row mt-4">
                                    <div class="col-7"><h2 class="fs-title">Allottee Details:</h2></div>
                                </div>
                                <div class="form-row">
                                    <div class="col-md-3">
                                        <label>Allottee Name</label>
                                        <input type="text" class="form-control" name="applicant_name"
                                            placeholder="Allottee Name" value="{{ $property->applicant_name ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Father/Husband Name</label>
                                        <input type="text" class="form-control" name="father_husband_name"
                                            placeholder="Father/Husband Name" value="{{ $property->father_husband_name ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Old NIC</label>
                                        <input type="text" class="form-control cnic-input" name="old_nic"
                                              maxlength="15"  oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                            placeholder="Old NIC without dashes" value="{{ $property->old_nic ?? '' }}">
                                    </div>
                               <div class="col-md-3">
    <label>CNIC</label>
    <input type="text" class="form-control cnic-input" name="cnic"
          maxlength="15"  oninput="this.value = this.value.replace(/[^0-9]/g, '');"
        placeholder="CNIC" value="{{ $property->cnic ?? '' }}">
</div>
                                </div>
                                <div class="form-row">
                                    <div class="col-md-4">
                                        <label>Address (Temporary)</label>
                                        <textarea class="form-control" placeholder="Address (Temporary)"
                                            name="address_temporary" rows="1">{{ $property->address_temporary ?? '' }}</textarea>
                                    </div>
                                    <div class="col-md-4">
                                        <label>Address (Permanent)</label>
                                        <textarea class="form-control" placeholder="Address (Permanent)"
                                            name="address_permanent" rows="1">{{ $property->address_permanent ?? '' }}</textarea>
                                    </div>
                                    <div class="col-md-4">
                                        <label>Allottee Category</label>
                                        <select name="allottee_category" class="form-control">
                                            <option value="">Select Allottee Category</option>
                                            <option value="Lawyer" {{ old('allottee_category', $property->allottee_category ?? '') == 'Lawyer' ? 'selected' : '' }}>Lawyer</option>
                                            <option value="Overseas" {{ old('allottee_category', $property->allottee_category ?? '') == 'Overseas' ? 'selected' : '' }}>Overseas</option>
                                            <option value="Permanent Employee" {{ old('allottee_category', $property->allottee_category ?? '') == 'Permanent Employee' ? 'selected' : '' }}>Permanent Employee</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Current Owner Section --}}
                                <div class="row mt-4">
                                    <div class="col-7"><h2 class="fs-title">Current Owner:</h2></div>
                                </div>

                                <div id="current-owners-wrapper">
                                    @if(isset($property) && $property->currentOwners && $property->currentOwners->count() > 0)
                                        @foreach($property->currentOwners as $index => $owner)
                                            <div class="current-owner-block" data-index="{{ $index }}">
                                                @if($index > 0)
                                                    <button type="button" class="btn btn-danger remove-owner" onclick="removeOwner(this)">Remove</button>
                                                @endif
                                                <div class="form-row">
                                                    <div class="col-md-3">
                                                        <label>Name</label>
                                                        <input type="text" class="form-control" name="current_owners[{{ $index }}][applicant_name]"
                                                            placeholder="Name" value="{{ $owner->applicant_name }}">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Father Name</label>
                                                        <input type="text" class="form-control" name="current_owners[{{ $index }}][father_husband_name]"
                                                            placeholder="Father Name" value="{{ $owner->father_husband_name }}">
                                                    </div>
                                                    <div class="col-md-3">
                                                                <label>CNIC</label>
                                                                <input type="text" class="form-control cnic-input" name="current_owners[{{ $index }}][cnic]"
                                                                      maxlength="15"  oninput="this.value = this.value.replace(/[^0-9]/g, '');"

                                                                    placeholder="CNIC" value="{{ $owner->cnic }}">
                                                            </div>

                                                    <div class="col-md-3">
                                                        <label>Date of Transfer</label>
                                                        <input type="date" class="form-control datepicker" name="current_owners[{{ $index }}][date_of_transfer]"
                                                            placeholder="Date of Transfer" value="{{ $owner->date_of_transfer ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="col-md-6">
                                                        <label>Address</label>
                                                        <textarea class="form-control" placeholder="Address"
                                                            name="current_owners[{{ $index }}][address_temporary]" rows="1">{{ $owner->address_temporary }}</textarea>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Transfer/Allotment Order No</label>
                                                        <input type="text" class="form-control" name="current_owners[{{ $index }}][transfer_order_no]"
                                                            placeholder="Transfer/Allotment Order No" value="{{ $owner->transfer_order_no ?? '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="current-owner-block" data-index="0">
                                            <div class="form-row">
                                                <div class="col-md-3">
                                                    <label>Name</label>
                                                    <input type="text" class="form-control" name="current_owners[0][applicant_name]"
                                                        placeholder="Name">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Father Name</label>
                                                    <input type="text" class="form-control" name="current_owners[0][father_husband_name]"
                                                        placeholder="Father Name">
                                                </div>
   <div class="col-md-3">
    <label>CNIC</label>
    <input type="text" class="form-control cnic-input" name="current_owners[0][cnic]"
          maxlength="15"  oninput="this.value = this.value.replace(/[^0-9]/g, '');"
        placeholder="CNIC">
</div>
                                                <div class="col-md-3">
                                                    <label>Date of Transfer</label>
                                                    <input type="date" class="form-control datepicker" name="current_owners[0][date_of_transfer]"
                                                        placeholder="Date of Transfer">
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="col-md-6">
                                                    <label>Address</label>
                                                    <textarea class="form-control" placeholder="Address"
                                                        name="current_owners[0][address_temporary]" rows="1"></textarea>
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Transfer/Allotment Order No</label>
                                                    <input type="text" class="form-control" name="current_owners[0][transfer_order_no]"
                                                        placeholder="Transfer/Allotment Order No">
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <button type="button" id="add-owner" onclick="addOwner()">+ Add Current Owner</button>

                                <div class="form-row col-md-12">
                                    <label>Remarks</label>
                                    <textarea class="form-control" name="remarks" rows="3"
                                        placeholder="Enter Remarks">{{ old('remarks', $property->remarks ?? '') }}</textarea>
                                </div>

                                <input type="button" class="next action-button" value="Next">
                            </div>
                        </fieldset>

                        {{-- ===================== STEP 2 : PRICE ===================== --}}
                        <fieldset id="step-2">
                            <div class="form-card">
                                <div class="row">
                                    <div class="col-7"><h2 class="fs-title">Payment Detail:</h2></div>
                                    <div class="col-5"><h2 class="steps">Step 2 - 4</h2></div>
                                </div>

                                <div class="form-row">
                                    <div class="col-md-3">
                                        <label>Price</label>
                                        <input type="number" class="form-control" placeholder="Enter Price"  min="0"
                                            name="total_price" value="{{ $property->payment->total_price ?? ''}}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Recieved Amount</label>
                                        <input type="number" class="form-control" placeholder="Enter Amount"  min="0"
                                            name="amount_deposited" value="{{ $property->payment->amount_deposited ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Recievable Amount</label>
                                        <input type="number" class="form-control" placeholder="Enter Amount"  min="0"
                                            name="remaining_amount" value="{{ $property->payment->remaining_amount ?? '' }}">
                                    </div>

                                    <div class="col-md-3">
                                        <label>Total Received Amount</label>
                                        <input type="number" class="form-control" placeholder="Total Received Amount"  min="0"
                                            name="total_received_amount" value="{{ $property->payment->total_received_amount ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Received Amount Date</label>
                                        <input type="text" class="form-control datepicker" placeholder="Select Date"
                                            name="received_amount_date" value="{{ $property->payment->received_amount_date ?? '' }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-7"><h2 class="fs-title">Allotment / Possession:</h2></div>
                                </div>

                                <div class="form-row">
                                    <div class="col-md-3">
                                        <label>Allotment Chit No.</label>
                                        <input type="text" class="form-control" placeholder="Enter Chit No."
                                            name="allotment_order_no" value="{{ $property->payment->allotment_order_no ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Allotment Chit Date</label>
                                        <input type="date" class="form-control datepicker" placeholder="Select Date"
                                            name="allotment_order_date" value="{{ $property->payment->allotment_order_date ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Qabza Chit No.</label>
                                        <input type="text" class="form-control" placeholder="Enter Chit No."
                                            name="possession_slip_no" value="{{ $property->payment->possession_slip_no ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Qabza Chit Date</label>
                                        <input type="date" class="form-control datepicker" placeholder="Select Date"
                                            name="possession_slip_date" value="{{ $property->payment->possession_slip_date ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Approval of Boundary Wall</label>
                                        <input type="text" class="form-control" name="boundary_wall_approval"
                                            placeholder="Approval of Boundary Wall" value="{{ $property->payment->boundary_wall_approval ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Approval Date of Maps</label>
                                        <input type="date" class="form-control datepicker" name="map_approval_date"
                                            placeholder="Approval Date of Maps" value="{{ $property->payment->map_approval_date ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Map Approval Number</label>
                                        <input type="text" class="form-control" placeholder="Map Approval Number"
                                            name="map_approval_number" value="{{ $property->payment->map_approval_number ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Map Approval Category</label>
                                        <select name="map_approval_category" class="form-control">
                                            <option value="">Select Category</option>
                                            <option value="Commercial" {{ old('map_approval_category', $property->payment->map_approval_category ?? '') == 'Commercial' ? 'selected' : '' }}>Commercial</option>
                                            <option value="Residential" {{ old('map_approval_category', $property->payment->map_approval_category ?? '') == 'Residential' ? 'selected' : '' }}>Residential</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <input type="button" class="next action-button" value="Next">
                            <input type="button" class="previous action-button-previous" value="Previous">
                        </fieldset>

                        {{-- ===================== STEP 3 : DETAIL OF TRANSFEREES ===================== --}}
                        <fieldset id="step-3">
                            <div class="form-card">
                                <div class="row">
                                    <div class="col-7"><h2 class="fs-title">Detail of Transferees:</h2></div>
                                    <div class="col-5"><h2 class="steps">Step 3 - 4</h2></div>
                                </div>

                                <div id="transferees-wrapper">
                                    <div class="transferee-block" data-index="0">
                                        <div class="form-row">
                                            <div class="col-md-3">
                                                <label>Transferee Name</label>
                                                <input type="text" class="form-control" placeholder="Transferee Name"
                                                    name="transferees[0][name]">
                                            </div>
                                            <div class="col-md-3">
                                                <label>Father Name</label>
                                                <input type="text" class="form-control" placeholder="Father Name"
                                                    name="transferees[0][father_name]">
                                            </div>

                                            <div class="col-md-3">
                                                 <label>ID Card</label>
                                                        <input type="text" class="form-control cnic-input"  name="transferees[0][id_card]"
                                                              maxlength="15"  oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                                        placeholder="12345-1234567-1">
                                                    </div>

                                        </div>





                                        <div class="form-row">
                                            <div class="col-md-6">
                                                <label>Address</label>
                                                <input type="text" class="form-control" placeholder="Address"
                                                    name="transferees[0][address]">
                                            </div>
                                            <div class="col-md-3">
                                                <label>Allottee Date</label>
                                                <input type="date" class="form-control datepicker"  placeholder="Allottee Date"
                                                    name="transferees[0][allottee_date]">
                                            </div>
                                            <div class="col-md-3">
                                                <label>Transfer/Allotment Order No</label>
                                                <input type="text" class="form-control" placeholder="Transfer/Allotment Order No"
                                                    name="transferees[0][transfer_order_no]">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button type="button" id="add-transferee" onclick="addTransferee()">+ Add Transferee</button>
                            </div>
                            <input type="button" class="next action-button" value="Next">
                            <input type="button" class="previous action-button-previous" value="Previous">
                        </fieldset>

                        {{-- ===================== STEP 4 : ATTACHMENTS ===================== --}}
                        <fieldset id="step-4">
                            <div class="row">
                                <div class="col-7"><h2 class="fs-title">Attachments:</h2></div>
                                <div class="col-5"><h2 class="steps">Step 4 - 4</h2></div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-4 text-left">
                                    <label for="complete_file_pages">Complete File Pages</label>
                                    <input type="number" min="1" step="1" class="form-control mb-3" name="complete_file_pages" id="complete_file_pages" value="{{ old('complete_file_pages') }}" placeholder="Auto-counted; editable">
                                    <label>Property Document <span class="required-star">*</span></label>
                                    <div class="input-group mb-2">
                                        <button type="button" class="btn btn-outline-primary lfm-picker" data-input="property_document_path" data-preview="property_document_preview">Choose File</button>
                                    </div>
                                    <input type="text" id="property_document_path" name="property_document_path" value="{{ old('property_document_path') }}" class="form-control" placeholder="Selected library file path" readonly>
                                    <div id="property_document_preview" class="small text-muted mt-2"></div>
                                </div>
                                <div class="col-md-4 text-left">
                                    <label>Noting File</label>
                                    <div class="input-group mb-2">
                                        <button type="button" class="btn btn-outline-primary lfm-picker" data-input="noting_file_path" data-preview="noting_file_preview">Choose File</button>
                                    </div>
                                    <input type="text" id="noting_file_path" name="noting_file_path" value="{{ old('noting_file_path') }}" class="form-control" placeholder="Selected library file path" readonly>
                                    <div id="noting_file_preview" class="small text-muted mt-2"></div>
                                </div>

                                <div class="col-md-4 text-left">
                                    <label>Allotment Order</label>
                                    <input type="file" name="allotment_order">
                                </div>
                                <div class="col-md-4 text-left">
                                    <label>Decision of Courts Against Plot</label>
                                    <input type="file" name="decision_courts">
                                </div>
                                <div class="col-md-4 text-left">
                                    <label>Decision of Allotment Committee</label>
                                    <input type="file" name="decision_allotment_committee">
                                </div>
                                <div class="col-md-4 text-left">
                                    <label>Decision of MDA Board</label>
                                    <input type="file" name="decision_mda_board">
                                </div>
                                <div class="col-md-4 text-left">
                                    <label>Decision of Revising Authority (Cancel/Restore etc)</label>
                                    <input type="file" name="decision_revising_authority">
                                </div>
                                 <div class="col-md-4 text-left">
                                    <label>Adjacent Area Allotment</label>
                                    <input type="file" name="adjacent_area_allotment">
                                </div>
                                <div class="col-md-4 text-left">
                                    <label>CNIC (front-side)</label>
                                    <input type="file" name="cnic_front">
                                </div>
                            </div>

                            <button type="submit" id="submit-btn" class="action-button">Submit</button>
                            <input type="button" class="previous action-button-previous" value="Previous">
                        </fieldset>
                    </form>
                    <div id="upload-progress-overlay">
    <div id="upload-progress-card">
        <h4>Uploading, please wait...</h4>
        <div class="progress">
            <div id="upload-progress-bar" class="progress-bar" role="progressbar" style="width:0%">0%</div>
        </div>
        <div id="upload-progress-percent">Preparing upload...</div>
    </div>
</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global variables
var ownerIndex = 0;
        var transfereeIndex = 1;

        // Add Current Owner
        function addOwner() {
                // existing blocks ka max data-index nikal kar +1
    var maxIndex = -1;
    document.querySelectorAll('#current-owners-wrapper .current-owner-block').forEach(function (el) {
        var i = parseInt(el.getAttribute('data-index'), 10);
        if (!isNaN(i) && i > maxIndex) maxIndex = i;
    });
    ownerIndex = maxIndex + 1;
            var block = `
                <div class="current-owner-block" data-index="${ownerIndex}">
                    <button type="button" class="btn btn-danger remove-owner" onclick="removeOwner(this)">Remove</button>
                    <div class="form-row">
                        <div class="col-md-3">
                            <label>Name</label>
                            <input type="text" class="form-control" name="current_owners[${ownerIndex}][applicant_name]" placeholder="Name">
                        </div>
                        <div class="col-md-3">
                            <label>Father Name</label>
                            <input type="text" class="form-control" name="current_owners[${ownerIndex}][father_husband_name]" placeholder="Father Name">
                        </div>
                        <div class="col-md-3">
    <label>CNIC</label>
    <input type="text" class="form-control cnic-input" name="current_owners[${ownerIndex}][cnic]"
          maxlength="15"  oninput="this.value = this.value.replace(/[^0-9]/g, '');"
    placeholder="CNIC">
</div>
                        <div class="col-md-3">
                            <label>Date of Transfer</label>
                            <input type="date" class="form-control datepicker" name="current_owners[${ownerIndex}][date_of_transfer]" placeholder="Date of Transfer">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6">
                            <label>Address</label>
                            <textarea class="form-control" placeholder="Address" name="current_owners[${ownerIndex}][address_temporary]" rows="1"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label>Transfer/Allotment Order No</label>
                            <input type="text" class="form-control" name="current_owners[${ownerIndex}][transfer_order_no]" placeholder="Transfer/Allotment Order No">
                        </div>
                    </div>
                </div>`;

            document.getElementById('current-owners-wrapper').insertAdjacentHTML('beforeend', block);
           $('.datepicker').flatpickr({ dateFormat: "Y-m-d" });
            // ownerIndex++;
        }

        // Remove Current Owner
        function removeOwner(btn) {
            var block = btn.closest('.current-owner-block');
            if (block) {
                block.remove();
            }
        }

        // Add Transferee
        function addTransferee() {
            var block = `
                <div class="transferee-block" data-index="${transfereeIndex}">
                    <button type="button" class="btn btn-danger remove-transferee" onclick="removeTransferee(this)">Remove</button>
                    <div class="form-row">
                        <div class="col-md-3">
                            <label>Transferees Name</label>
                            <input type="text" class="form-control" placeholder="Transferees Name" name="transferees[${transfereeIndex}][name]">
                        </div>
                        <div class="col-md-3">
                            <label>Father Name</label>
                            <input type="text" class="form-control" placeholder="Father Name" name="transferees[${transfereeIndex}][father_name]">
                        </div>
                        <div class="col-md-3">
                            <label>ID Card</label>
                            <input type="text" placeholder="ID Card" class="form-control" name="transferees[${transfereeIndex}][id_card]"
                            maxlength="15" placeholder="12345-1234567-1">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6">
                            <label>Address</label>
                            <input type="text" class="form-control" placeholder="Address" name="transferees[${transfereeIndex}][address]">
                        </div>
                        <div class="col-md-3">
                            <label>Allottee Date</label>
                            <input type="date" class="form-control datepicker" placeholder="Allottee Date" name="transferees[${transfereeIndex}][allottee_date]">
                        </div>
                        <div class="col-md-3">
                            <label>Transfer/Allotment Order No</label>
                            <input type="text" class="form-control" placeholder="Transfer/Allotment Order No" name="transferees[${transfereeIndex}][transfer_order_no]">
                        </div>
                    </div>
                </div>`;

            document.getElementById('transferees-wrapper').insertAdjacentHTML('beforeend', block);
            transfereeIndex++;
        }

        // Remove Transferee
        function removeTransferee(btn) {
            var block = btn.closest('.transferee-block');
            if (block) {
                block.remove();
            }
        }

        $(document).ready(function () {
            $('.datepicker').flatpickr({ dateFormat: "Y-m-d" });

            $('#sector').select2({
                placeholder: "Select Sector",
                allowClear: true,
                width: "100%"
            });

            $('#block').select2({
                placeholder: "Select Block",
                allowClear: true,
                width: "100%"
            });

            // When sector changes, load blocks
            $('#sector').on('change', function() {
                var sectorId = $(this).val();
                var blockSelect = $('#block');
                var subBlockSelect = $('#sub_block');

                blockSelect.empty().append('<option value="">Select Block</option>');
                subBlockSelect.empty().append('<option value="">Select Sub Block</option>');
                blockSelect.val('').trigger('change');
                subBlockSelect.val('').trigger('change');

                if (!sectorId) {
                    blockSelect.prop('disabled', true);
                    return;
                }

                blockSelect.prop('disabled', false);

                $.ajax({
                    url: '/get-blocks/' + sectorId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(blocks) {
                        if (blocks.length > 0) {
                            $.each(blocks, function(index, block) {
                                blockSelect.append('<option value="' + block.id + '">' + block.name + '</option>');
                            });
                        } else {
                            blockSelect.append('<option value="">No blocks available</option>');
                        }
                        blockSelect.trigger('change');
                    },
                    error: function(xhr) {
                        console.error('Error fetching blocks:', xhr);
                        blockSelect.append('<option value="">Error loading blocks</option>');
                    }
                });
            });

            // When block changes, load sub-blocks
            $('#block').on('change', function() {
                var blockId = $(this).val();
                var subBlockSelect = $('#sub_block');
                subBlockSelect.empty().append('<option value="">Select Sub Block</option>');
                subBlockSelect.val('').trigger('change');

                if (!blockId) {
                    subBlockSelect.prop('disabled', true);
                    return;
                }

                subBlockSelect.prop('disabled', false);

                $.ajax({
                    url: '/get-sub-blocks/' + blockId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(subBlocks) {
                        if (subBlocks.length > 0) {
                            $.each(subBlocks, function(index, subBlock) {
                                subBlockSelect.append('<option value="' + subBlock.id + '">' + subBlock.name + '</option>');
                            });
                        } else {
                            subBlockSelect.append('<option value="">No sub blocks available</option>');
                        }
                        subBlockSelect.trigger('change');
                    },
                    error: function(xhr) {
                        console.error('Error fetching sub blocks:', xhr);
                        subBlockSelect.append('<option value="">Error loading sub blocks</option>');
                    }
                });
            });

            // If there's already a selected sector (for edit mode), trigger load
            var initialSector = $('#sector').val();
            if (initialSector) {
                $('#sector').trigger('change');
                var selectedBlock = '{{ old('block_id', $property->block_id ?? '') }}';
                var selectedSubBlock = '{{ old('sub_block_id', $property->sub_block_id ?? '') }}';

                if (selectedBlock) {
                    setTimeout(function() {
                        $('#block').val(selectedBlock).trigger('change');

                        if (selectedSubBlock) {
                            setTimeout(function() {
                                $('#sub_block').val(selectedSubBlock).trigger('change');
                            }, 500);
                        }
                    }, 500);
                }
            }

            // Explicit step order
            var stepIds = ['#step-1', '#step-2', '#step-3', '#step-4'];
            var current = 0;

            function setProgressBar(stepIndex) {
                var percent = (100 / stepIds.length) * (stepIndex + 1);
                $('.progress-bar').css('width', percent.toFixed() + '%');
            }

            function goToStep(index) {
                if (index < 0 || index >= stepIds.length) return;

                var current_fs = $(stepIds[current]);
                var target_fs = $(stepIds[index]);

                $('#progressbar li').removeClass('active');
                $('#progressbar li').each(function (i) {
                    if (i <= index) {
                        $(this).addClass('active');
                    }
                });

                current_fs.hide();
                target_fs.show();

                current = index;
                setProgressBar(current);
            }

            // Revising Notice Status Toggle
            $('#revising_notice_status').on('change', function() {
                if ($(this).val() === 'restored') {
                    $('#revising_penalty_div').slideDown();
                } else {
                    $('#revising_penalty_div').slideUp();
                    $('input[name="revising_penalty_amount"]').val('');
                }
            });

            // Has Adjacent Area Toggle
            $('#has_adjacent_area').on('change', function() {
                if ($(this).val() === 'yes') {
                    $('#adjacent_fields_div').css('display', 'flex').hide().slideDown();
                } else {
                    $('#adjacent_fields_div').slideUp(function() {
                        $(this).find('input').val('');
                    });
                }
            });

            // Next button
            $(document).off('click', '.next').on('click', '.next', function (e) {
                e.preventDefault();
                goToStep(current + 1);
            });

            // Previous button
            $(document).off('click', '.previous').on('click', '.previous', function (e) {
                e.preventDefault();
                goToStep(current - 1);
            });

            // Progressbar item click
            $('#progressbar li').on('click', function () {
                var index = $('#progressbar li').index(this);
                goToStep(index);
            });

            // CNIC / NIC formatting (No Dashes)
            $(document).on('input', '.cnic-input', function () {
                let value = $(this).val().replace(/\D/g, '');
                $(this).val(value);
            });

            // Textarea auto-resize
            $(document).on('input', 'textarea', function() {
                this.style.height = 'auto';
                this.style.height = this.scrollHeight + 'px';
            });

            // ===================== SUBMIT (AJAX) =====================
            function showAlert(type, message) {
                var box = $('#form-alert-box');
                box.removeClass('alert-success alert-danger').addClass('alert-' + type);
                box.html(message);
                box.show();
                $('html, body').animate({ scrollTop: box.offset().top - 100 }, 300);
            }

$('#msform').on('submit', function (e) {
    e.preventDefault();

    // Remove dashes from CNIC fields before submit
    $('.cnic-input').each(function() {
        $(this).val($(this).val().replace(/-/g, ''));
    });

    var form = this;
    var formData = new FormData(form);
    var $submitBtn = $('#submit-btn');

    // Disable button + show overlay card
    $submitBtn.prop('disabled', true).text('Saving...');
    $('#form-alert-box').hide();
    $('#upload-progress-bar').css('width', '0%').text('0%');
    $('#upload-progress-percent').text('Preparing upload...');
    $('#upload-progress-overlay').css('display', 'flex');

    $.ajax({
        url: $(form).attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        xhr: function () {
            var xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener('progress', function (evt) {
                if (evt.lengthComputable) {
                    var percent = Math.round((evt.loaded / evt.total) * 100);
                    $('#upload-progress-bar').css('width', percent + '%').text(percent + '%');
                    $('#upload-progress-percent').text('Uploaded ' + percent + '%');
                }
            }, false);
            return xhr;
        },
        success: function (response) {
            $('#upload-progress-bar').css('width', '100%').text('100%');
            $('#upload-progress-percent').text('Upload complete!');

            setTimeout(function () {
                $('#upload-progress-overlay').hide();
                showAlert('success', response.message || 'Data saved successfully.');
                if (response.redirect) {
                    setTimeout(function () {
                        window.location.href = response.redirect;
                    }, 1000);
                } else {
                    form.reset();
                    goToStep(0);
                }
            }, 400);
        },
        error: function (xhr) {
            $('#upload-progress-overlay').hide();

            var message = 'Something went wrong. Please try again.';
            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                var errors = xhr.responseJSON.errors;
                var list = '<ul class="mb-0">';
                $.each(errors, function (field, messages) {
                    list += '<li>' + messages[0] + '</li>';
                });
                list += '</ul>';
                message = list;
            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
            showAlert('danger', message);
        },
        complete: function () {
            $submitBtn.prop('disabled', false).text('Submit');
        }
    });
});
        });
    </script>

    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script>
        (function ($) {
            $.fn.filemanager = function (type, options) {
                type = type || 'file';

                this.on('click', function (e) {
                    e.preventDefault();

                    var route_prefix = (options && options.prefix) ? options.prefix : '/filemanager';
                    var target_input = $('#' + $(this).data('input'));
                    var target_preview = $('#' + $(this).data('preview'));

                    window.open(route_prefix + '?type=' + type, 'FileManager', 'width=900,height=600');

                    window.SetUrl = function (items) {
                        var file_path = items.map(function (item) {
                            return item.url;
                        }).join(',');

                        file_path = file_path
                            .replace(/^https?:\/\/[^/]+/i, '')
                            .replace(/^\/+/, '')
                            .replace(/^storage\//i, '');

                        target_input.val('').val(file_path).trigger('change');
                        target_preview.html('');
                        target_preview.trigger('change');
                    };
                });

                return this;
            };
        })(jQuery);

        $('.lfm-picker').filemanager('file', { prefix: '{{ url(config('lfm.url_prefix', 'filemanager')) }}' });
    </script>
    @include('property.document-page-counter')
</x-app-layout>
