@extends('layouts.admin')
    @section('datatable-css')
        <!-- third party css -->
        <link href="{{asset('assets/adminAssets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets/adminAssets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- third party css end -->

        <!-- Plugins css -->
        <link href="{{asset('assets/adminAssets/libs/mohithg-switchery/switchery.min.css')}}" rel="stylesheet" type="text/css" />
    @endsection
   @section('content')

   <?php
        $advertisement_name = ""; $advertisement_id = ""; $start_date = "";$app_status=""; $is_training = ""; $position_name = ""; $vendor_upload_type ="";
        foreach($advertisements as $project){
            $advertisement_name = $project->advertisement_name;
            $advertisement_id = $project->advertisement_id;
            $position_name = $project->position_name;
            $start_date = $project->start_date;
            $app_status = $project->app_status;
            $is_training = $project->is_training;
        }
    ?>

        <!-- Start Content-->
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('viewFilterApplicationRequest', 'SUBMITTED') }}">Application Request</a></li>
                                <li class="breadcrumb-item active">More Details</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Application Request</h4>

                    </div>
                </div>
                @if(session()->has('error'))
                    <div class="col-12" >
                        <div class="alert alert-light alert-dismissible bg-light text-dark  fade show" role="alert" style=" border-left: 3px solid red;">
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <strong style="color:red;">Error </strong> {{session()->get('error')}}
                        </div>
                    </div>
                @else
                    <div class="col-12" >
                        <div class="alert alert-light alert-dismissible bg-light text-dark  fade show" role="alert" style=" border-left: 3px solid green;">
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <strong>Application Request : </strong> All Application Request.
                        </div>
                    </div>
                @endif
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-lg-12 order-lg-1 order-2">
                    <div class="card mb-2">
                        <div class="card-body">
                            <div class="row align-items-center" style="margin-bottom: 20px">
                                <div class="col-sm-4">
                                    <div class="d-flex align-items-start">
                                        <div class="w-100">
                                            <p class="mb-1"><b>Advertisement Name</b></p>
                                            <h3 class="page-title" style="color: #005cbf;">{{$advertisement_name}}</h3>
                                        </div>
                                    </div>
                                </div>
                                @if(auth()->user()->can('Create Advertisement') || auth()->user()->can('HR Officer') || auth()->user()->can('Director')) 
                                    <div class="col-sm-3">
                                        <div class="text-center my-3 my-sm-0">
                                            <p class="mb-1"><b>Position Name</b></p>
                                            <h3 class="page-title" style="color:rgb(19, 19, 18);">{{$position_name}} </h3>
                                        </div>
                                    </div>
                                @else
                                <div class="col-sm-3">
                                </div>
                                <div class="col-sm-3">
                                </div>
                                @endif
                                @php
                                    $hasNonSubmitted = collect($app_status)->contains(function($status) {
                                        return $status === 'SUBMITTED';
                                    });
                                @endphp

                                @if($hasNonSubmitted)
                                    @can('Create Advertisement')
                                        <div class="col-sm-5">
                                            <button type="button" id="addExamSchedule" class="btn btn-md btn-blue waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#add-exam-schedule-modal" value="{{$advertisement_id}}">
                                                        <i class="mdi mdi-plus-circle"></i> Schedule Exam
                                            </button>
                                        </div>
                                    @endcan
                                @endif
                                @if($appAdverStatus === 'EXAM_COMPLETED')
                                    @can('Create Advertisement')
                                        <div class="col-sm-5">
                                            <button type="button" id="selectApplicant" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#select-applicant-modal" value="{{$advertisement_id}}">
                                                        <i class="mdi mdi-plus-circle"></i> Select Applicant
                                            </button>
                                        </div>
                                    @endcan
                                @endif
                            </div>
                            <div class="row">
                                <div class="col-12">
                                <h5 class="page-title" style="color:rgb(7, 7, 7);">Advertisement Program</h5>
                                    <div class="table-responsive">
                                        <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="advertisement-programs-table">
                                            <thead>
                                                <tr>
                                                    <th>SN</th>
                                                    <th>Program Name</th>
                                                </tr>
                                            </thead>
                                            
                                            <tbody>
                                                <?php $i =1; $check = null;?>
                                                @foreach($advertisementPrograms as $advertisementProgram)
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$advertisementProgram->program_name}}</td>
                                                    </tr>
                                                    <?php $i = $i+1; $check = $advertisementProgram->advertisement_id;?>
                                                @endforeach
                                            </tbody>
                                        </table> 
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-12">
                                    <h5 class="page-title" style="color:rgb(7, 7, 7);">All Applicant Details</h5>
                                    <div class="table-responsive">
                                        <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                            <thead>
                                                <tr>
                                                    <th>SN</th>
                                                    <th>Full Name</th>
                                                    <th>Address</th>
                                                    <th>Phone No</th>
                                                    <th>DOB</th>
                                                    <th>Program</th>
                                                    <th>Application Later</th>
                                                    <th><center>Applicant Attachment</center></th>
                                                    <th>App Status</th>
                                                    <th>App Mark</th>
                                                    <th class="hidden-sm">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $i = 1; @endphp
                                                @foreach($applicationRequest as $project)
                                                    <tr>
                                                        <td>{{ $i }}</td>
                                                        <td>{{ $project->first_name}} {{ $project->middle_name}} {{ $project->last_name}}</td>
                                                        <td>{{ $project->place_of_birth}}</td>
                                                        <td>{{ $project->phone_no}}</td>
                                                        <td>{{ $project->date_of_birth}}</td>
                                                        <td>{{ $project->program_name}}</td>
                                                        <td>
                                                            <a href="/uploads/ApplicationFile/{{ $project->app_file_name }}" target="_blank" class="btn btn-link btn-sm text-primary" title="Download Applicantion Letter">
                                                                <i class="fa fa-download"></i>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            @php
                                                                $allAttachments = DB::select("
                                                                    SELECT 
                                                                        applicant_attachments.upload_file_name,
                                                                        upload_types.upload_name
                                                                    FROM applicant_attachments
                                                                    INNER JOIN upload_types ON upload_types.upload_type_id = applicant_attachments.upload_type_id
                                                                    WHERE applicant_attachments.applicant_id = ?", [$project->applicant_id]);
                                                            @endphp

                                                            @foreach($allAttachments as $key => $attachment)
                                                                <a href="/uploads/ApplicantAttachments/{{ $attachment->upload_file_name }}" 
                                                                    target="_blank" 
                                                                    title="Download {{$attachment->upload_name}}"
                                                                    class="text-primary">
                                                                        <i class="fa fa-download"></i>
                                                                    </a>
                                                                @if (!$loop->last) &nbsp; &nbsp; @endif
                                                            @endforeach

                                                        </td>
                                                        <td>{{ $project->app_status}}</td>
                                                        <td>{{ $project->exam_remak}}</td>
                                                        <td>
                                                            @if($project->app_status === 'SCHEDULED')
                                                            <button type="button" id="addExamMark" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#add-exam-mark-modal" value="{{$project->applicant_id}}-{{$project->applicant_advert_id}}" title="Add Exam Mark">
                                                                <i class="fa fa-check"></i>
                                                            </button>
                                                            &nbsp;&nbsp;
                                                            @endif

                                                            @if($project->app_status === 'EXAM_COMPLETED')
                                                            <!-- <button type="button" class="btn btn-info waves-effect waves-light" onclick="reallocationBudgetFunction('{{ $project->applicant_id }}')" data-bs-toggle="modal" data-bs-target="#realocation-budget-model" title="Budget Reallocation">
                                                                <i class="fa fa-check"></i>
                                                            </button> -->
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @php $i++; @endphp
                                                @endforeach
                                            </tbody>
                                        </table>     
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </div>

        <div class="modal fade" id="add-exam-schedule-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Schedule Exam</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorBackMsg"> <strong>
                            </div>
                        </div><hr>
                        <form role="form" id="addExamScheduleForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <input type="hidden" name="advertisementId" class="form-control" id="advertisementId" readonly>

                                        <label for="advertisement_name" class="form-label">Advertisement Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="advertisement_name" class="form-control" id="advertisementName"  placeholder="Enter Advertisement Name" readonly>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="positionName" class="form-label">Advertisement Position <strong style="color:red;">*</strong></label>
                                        <input type="text" name="positionName" class="form-control" id="positionName"  placeholder="Enter Position Name" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="examDate" class="form-label">Exam Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="examDate" class="form-control" id="examDate"  placeholder="Enter Exam Date"  min="<?php echo date('Y-m-d', strtotime('-1 days')); ?>">
                                        <div class="error" id="examDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="examLocation" class="form-label">Exam Location <strong style="color:red;"></strong></label>
                                        <input type="text" name="examLocation" class="form-control" id="examLocation"  placeholder="Enter Exam Location">
                                        <div class="error" id="examLocationErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Select Applicant <strong style="color:red;">*</strong></label>
                                        <select id="selectStaffId" class="form-control select2 select2-multiple" data-toggle="select2" data-width="100%" multiple="multiple" data-placeholder="Choose ..." name="permition[]">

                                        </select>
                                        <div class="error" id="selectStaffIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="addExamScheduleSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="add-exam-mark-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Exam Mark</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorBackMsg"> <strong>
                            </div>
                        </div><hr>
                        <form role="form" id="addExamMarkForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <input type="hidden" name="applicantAdvertId" class="form-control" id="applicantAdvertId" readonly>
                                        <input type="hidden" name="applicantId" class="form-control" id="applicantId" readonly>
                                        <input type="hidden" name="advertisementIdMark" class="form-control" id="advertisementIdMark" readonly>

                                        <label for="advertisementNameMark" class="form-label">Advertisement Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="advertisementNameMark" class="form-control" id="advertisementNameMark"  placeholder="Enter Advertisement Name" readonly>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="positionNameMark" class="form-label">Advertisement Position <strong style="color:red;">*</strong></label>
                                        <input type="text" name="positionNameMark" class="form-control" id="positionNameMark"  placeholder="Enter Position Name" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">

                                        <label for="applicantName" class="form-label">Applicant Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="applicantName" class="form-control" id="applicantName"  placeholder="Enter Applicant Name" readonly>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="applicantPhone" class="form-label">Applicant Phone No <strong style="color:red;">*</strong></label>
                                        <input type="text" name="applicantPhone" class="form-control" id="applicantPhone"  placeholder="Enter Applicant Phone Number" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="examMark" class="form-label">Exam Mark <strong style="color:red;">*</strong></label>
                                        <input type="number" step="any" name="examMark" class="form-control" id="examMark"  placeholder="Enter Exam Mark">
                                        <div class="error" id="examMarkErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="addExamMarkSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="select-applicant-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Select Applicant</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorBackMsg"> <strong>
                            </div>
                        </div><hr>
                        <form role="form" id="selecteApplicantForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <input type="hidden" name="selectAdvertisementId" class="form-control" id="selectAdvertisementId" readonly>
                                        <input type="hidden" name="selectApplicantAdvertId" class="form-control" id="selectApplicantAdvertId" readonly>

                                        <label for="selectAdvertisementName" class="form-label">Advertisement Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="selectAdvertisementName" class="form-control" id="selectAdvertisementName"  placeholder="Enter Advertisement Name" readonly>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="selectPositionName" class="form-label">Advertisement Position <strong style="color:red;">*</strong></label>
                                        <input type="text" name="selectPositionName" class="form-control" id="selectPositionName"  placeholder="Enter Position Name" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Select Applicant <strong style="color:red;">*</strong></label>
                                        <select id="selectApplicantId" class="form-control select2 select2-multiple" data-toggle="select2" data-width="100%" multiple="multiple" data-placeholder="Choose ..." name="select_permition[]">

                                        </select>
                                        <div class="error" id="selectApplicantIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="selectApplicationSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('datatable-js')
        <script src="{{asset('assets/adminAssets/libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
        <script src="{{asset('assets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/selectize/js/standalone/selectize.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/mohithg-switchery/switchery.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/select2/js/select2.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/js/pages/form-advanced.init.js')}}"></script>
        <script src="{{asset('assets/adminAssets/js/pages/tickets.js')}}"></script>
        <script type="text/javascript">

            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                }
            })

            //close and refresh Activity 
            $(document).on('click', '#closedModal', function(e){
                location.reload();
            });

            // View all Applicant and display in Exam Schedule
            $(document).on('click','#addExamSchedule',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var advertisementId = document.getElementById("addExamSchedule").value;
                let url = "{{ route('getApplicanByAdvertisementId', ':id') }}";
                let urls = url.replace(':id', advertisementId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                   success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                            $.each(response[0], function(prop, value) {
                                temp += "<option value=\"" + value.applicant_id + "\">" 
                                    + value.first_name + " " + value.last_name + " - " + value.phone_no + "</option>";
                            });
                        temp +="</select>";
                        $('#advertisementName').val(response[1][0].advertisement_name);
                        $('#positionName').val(response[1][0].position_name);
                        $('#advertisementId').val(advertisementId); 
                        
                        $("select#selectStaffId").html(temp).trigger('change');
                    },
                    error: function (response){
                    }
                });
            });

            // View all Applicant and display in Selection Form
            $(document).on('click','#selectApplicant',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var advertisementId = document.getElementById("selectApplicant").value;
                let url = "{{ route('getSelectedApplicant', ':id') }}";
                let urls = url.replace(':id', advertisementId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                   success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                            $.each(response[0], function(prop, value) {
                                temp += "<option value=\"" + value.applicant_id + "\">" 
                                    + value.first_name + " " + value.last_name + " - " + value.exam_remak + "</option>";
                            });
                        temp +="</select>";
                        $('#selectAdvertisementName').val(response[1][0].advertisement_name);
                        $('#selectPositionName').val(response[1][0].position_name);
                        $('#selectAdvertisementId').val(advertisementId); 
                        $('#selectApplicantAdvertId').val(response[1][0].applicant_advert_id); 
                        selectApplicantAdvertId
                        
                        $("select#selectApplicantId").html(temp).trigger('change');
                    },
                    error: function (response){
                    }
                });
            });

            // View all Applicant and display in Exam Mark
            $(document).on('click','#addExamMark',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var applicantDetails = document.getElementById("addExamMark").value;
                var parts = applicantDetails.split("-");

                var applicantId = parts[0];
                var applicantAdvertId = parts[1];
                let url = "{{ route('getAppByIdAndAppAdvertId') }}";

                $.ajax({
                    url: url,
                    type: "POST",
                    dataType: "json",
                    data: {applicantId:applicantId,applicantAdvertId:applicantAdvertId,_token},
                    success: function(response){
                        var temp = '';
                        $('#advertisementNameMark').val(response[0].advertisement_name);
                        $('#positionNameMark').val(response[0].position_name);
                        $('#applicantName').val(response[0].first_name + ' ' + response[0].middle_name +' ' + response[0].last_name);
                        $('#applicantPhone').val(response[0].phone_no);
                        $('#advertisementIdMark').val(response[0].advertisement_id);
                        $('#applicantAdvertId').val(applicantAdvertId); 
                        $('#applicantId').val(applicantId); 
                         
                        
                        $("select#selectStaffId").html(temp).trigger('change');
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#examDate', function(e){
                printError("examDateErr", "");
            });
            $(document).on('click', '#examLocation', function(e){
                printError("examLocationErr", "");
            });
            $(document).on('change', '#selectStaffId', function(e){
                printError("selectStaffIdErr", "");
            });

            // add main activity details validation
            $(document).on('click', '#addExamScheduleSubmit', function(e){
                e.preventDefault();

                var examDate = document.getElementById("examDate").value;
                var examLocation = document.getElementById("examLocation").value;
                var selectStaffId = document.getElementById("selectStaffId").value;
                
                let flag1 = flag2 = flag3 = true;

                var regex = /^[a-z A-Z']{5,555}$/;

                if(examDate == "")
                {
                    printError("examDateErr", "Please Select Exam Date *");
                    flag1 = false;
                }
                else if(examLocation == "")
                {
                    printError("examLocationErr", "Please Enter Exam Location *");
                    flag2 = false;
                }
                else if(regex.test(examLocation) === false)
                {
                    printError("examLocationErr", " Exam Location Does not Contain Number *");
                    flag2 = false;
                }
                else if(selectStaffId == "")
                {
                    printError("selectStaffIdErr", "Please Select Applicant *");
                    flag3 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#addExamScheduleForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/storeExamSchedule",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#add-exam-schedule-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Exam schedule saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            window.location.href = '/viewFilterApplicationRequest/SUBMITTED';
                                        }
                                });
                            }
                            else if(response['statusCode'] === 400)
                            {
                                $('#add-exam-schedule-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Exam schedule not Saved",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#add-exam-schedule-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not authorized ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                        },
                        error: function(response) {
                        }
                    });
                    return true;
                } else {
                    return false;
                }
            });

            $(document).on('click', '#examMark', function(e){
                printError("examMarkErr", "");
            });
            // add main activity details validation
            $(document).on('click', '#addExamMarkSubmit', function(e){
                e.preventDefault();

                var examMark = document.getElementById("examMark").value;
                
                let flag1 = true;


                if(examMark == "")
                {
                    printError("examMarkErr", "Please Enter Exam Result Mark *");
                    flag1 = false;
                }

                if(flag1 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#addExamMarkForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/storeExamMark",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#add-exam-mark-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Exam result saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 400)
                            {
                                $('#add-exam-mark-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Exam result not Saved",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#add-exam-mark-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not authorized ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                        },
                        error: function(response) {
                        }
                    });
                    return true;
                } else {
                    return false;
                }
            });


            $(document).on('change', '#selectApplicantId', function(e){
                printError("selectApplicantIdErr", "");
            });
            // add main activity details validation
            $(document).on('click', '#selectApplicationSubmit', function(e){
                e.preventDefault();

                var selectStaffId = document.getElementById("selectApplicantId").value;
                
                let flag1 = true;

                var regex = /^[a-z A-Z']{5,555}$/;

                if(selectStaffId == "")
                {
                    printError("selectApplicantIdErr", "Please Select Applicant *");
                    flag1 = false;
                }

                if(flag1 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#selecteApplicantForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/storeSelectedApplicantion",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#select-applicant-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Exam schedule saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            window.location.href = '/viewFilterApplicationRequest/SUBMITTED';
                                        }
                                });
                            }
                            else if(response['statusCode'] === 400)
                            {
                                $('#select-applicant-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Exam schedule not Saved",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#select-applicant-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not authorized ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                        },
                        error: function(response) {
                        }
                    });
                    return true;
                } else {
                    return false;
                }
            });

            
            
        </script>
    @endsection
