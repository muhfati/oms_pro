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
        $project_name = ""; $project_code = ""; $start_date = "";$end_date=""; $admin_hierarchy_name = ""; $proj_type_name = ""; $first_name = ""; $last_name = ""; $source_name = ""; $project_id =""; $fund_start_date = "";$fund_end_date="";$fund_source_budget=0; $vendor_name = ""; $fund_contract = ""; $vendor_contract = ""; $vendor_start_date = ""; $vendor_end_date = ""; $unit=null; $fund_upload_type =""; $vendor_upload_type ="";
        foreach($projects as $project){
            $project_id = $project->project_id;
            $project_name = $project->project_name;
            $project_code = $project->project_code;
            $proj_type_name = $project->proj_type_name;
            $start_date = $project->start_date;
            $end_date = $project->end_date;
            $admin_hierarchy_name = $project->admin_hierarchy_name;
            $full_name = $project->first_name." ".$project->last_name;
            $source_name = $project->source_name;
            $fund_start_date = $project->fund_start_date;
            $fund_end_date = $project->fund_end_date;
            $fund_source_budget = $project->fund_source_budget;
            $vendor_name = $project->vendor_name;
            $vendor_start_date = $project->vendor_start_date;
            $vendor_end_date = $project->vendor_end_date;
            $unit = $project->unit;
            $fund_contract = $project->fund_contract;
            $vendor_contract = $project->vendor_contract;
            $fund_upload_type = $project->fund_upload_type;
            $vendor_upload_type = $project->vendor_upload_type;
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
                                <li class="breadcrumb-item">Manage Project</li>
                                <li class="breadcrumb-item active"><a href="{{route('projectReport')}}">Project Report</a></li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Projects Report</h4>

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
                            <strong>Project Report: </strong> All Project Details.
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
                                            <p class="mb-1"><b>Project Name</b></p>
                                            <h3 class="page-title" style="color: #005cbf;">{{$project_name}}</h3>
                                        </div>
                                    </div>
                                </div>
                                @if(auth()->user()->can('Project Manager') || auth()->user()->can('Accountant Officer') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Director')) 
                                <div class="col-sm-3">
                                    <div class="text-center my-3 my-sm-0">
                                    <p class="mb-1"><b>Project Budget</b></p>
                                    <h3 class="page-title" style="color:rgb(19, 19, 18);">{{number_format($fund_source_budget)}} {{$unit}}</h3>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="text-center my-3 my-sm-0">
                                    <p class="mb-1"><b>Remain Budget</b></p>
                                    <?php 
                                       $count_activity = DB::select("SELECT SUM(total_budget) as total FROM project_stage_activities WHERE project_id = ? 
                                                            AND status IN (?, ?, ?,?,?)", 
                                                            [$project_id, 'APPROVED_BY_DIRECTOR', 'APPROVED_BY_DIRECTOR','ACTIVITY_REPORT_UPLOADED','MAIN_ACTIVITY_REPORT_UPLOADED',
                                                                        'PROJECT_REPORT_UPLOADED',
                                                                        'PAID_COMPLETED']
                                                        );

                                        ?>
                                    <h3 class="page-title" style="color:rgb(19, 19, 18);">{{number_format($fund_source_budget-$count_activity[0]->total)}} {{$unit}}</h3>
                                    </div>
                                </div>
                                @else
                                <div class="col-sm-3">
                                </div>
                                <div class="col-sm-3">
                                </div>
                                @endif

                                @if(auth()->user()->can('Create Project Activity') || auth()->user()->can('Fund Source') && !auth()->user()->hasRole('ROLE ADMIN'))
                                    <div class="col-sm-2">
                                        <button type="button" id="addProjectMainActivity" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#add-project-main-activity-modal" value="{{$project_id}}">
                                                    <i class="mdi mdi-download"></i> Download Report
                                        </button>
                                    </div>
                                @endif
                            </div> <!-- end row -->

                            <div class="row">
                                <div class="col-12">
                                    <h5 class="page-title" style="color:rgb(7, 7, 7);">Project Detais</h5>
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0" style="border: none;">
                                            <tbody>
                                                <tr>
                                                    <th class="text-nowrap" scope="row">Project Name :</th>
                                                    <td><code>{{$project_name}}</code></td>
                                                    <th class="text-nowrap" scope="row">Project Code :</th>
                                                    <td><code>{{$project_code}}</code></td>
                                                    <th class="text-nowrap" scope="row">Project Type :</th>
                                                    <td><code>{{$proj_type_name}}</code></td>
                                                    <th class="text-nowrap" scope="row">Department :</th>
                                                    <td><code>{{$admin_hierarchy_name}}</code></td>
                                                </tr>
                                                <tr>
                                                    <th class="text-nowrap" scope="row">Start Date :</th>
                                                    <td><code>{{$start_date}}</code></td>
                                                    <th class="text-nowrap" scope="row">End Date :</th>
                                                    <td><code>{{$end_date}}</code></td>
                                                    <th class="text-nowrap" scope="row">Project Budget :</th>
                                                    @if(auth()->user()->can('Accountant Officer') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Director')) 

                                                    <td><code>{{number_format($fund_source_budget)}}</code></td>
                                                    @else
                                                    <td><code>{{'UnAuthorized'}}</code></td>
                                                    @endif
                                                    <th class="text-nowrap" scope="row">Created By :</th>
                                                    <td><code>{{$full_name}}</code></td>
                                                </tr>
                                                @if(auth()->user()->can('Project Manager') || auth()->user()->can('Accountant Officer') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Director'))
                                                    <tr>
                                                        <th class="text-nowrap" scope="row">Fund Source :</th>
                                                        <td><code>{{$source_name}}</code></td>
                                                        <th class="text-nowrap" scope="row">Fund Start Date :</th>
                                                        <td><code>{{$fund_start_date}}</code></td>
                                                        <th class="text-nowrap" scope="row">Fund End Date :</th>
                                                        <td><code>{{$fund_end_date}}</code></td>
                                                        <th class="text-nowrap" scope="row">Fund Contract :</th>
                                                        @if(auth()->user()->can('Accountant Officer') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Director')) 
                                                            <td>
                                                                <code>
                                                                    <div class="col-auto">
                                                                        <a href="/uploads/projectDocument/{{$fund_contract}}" target="-blank" class="btn btn-link btn-sm text-primary">
                                                                            <i class="fa fa-download"></i>
                                                                        </a>
                                                                        <a href="/uploads/projectDocument/{{$fund_contract}}" target="-blank" class="text-primary fw-bold">{{$fund_upload_type}}</a>
                                                                    </div>
                                                                </code>
                                                            </td>
                                                        @else
                                                            <td><code>{{'UnAuthorized'}}</code></td>
                                                        @endif
                                                    </tr>
                                                @endif
                                                <tr>
                                                    <th class="text-nowrap" scope="row">Vendor :</th>
                                                    <td>
                                                        <code>
                                                        @if(isset($vendor_name) && $vendor_name !== null)
                                                            {{$vendor_name}}
                                                        @else
                                                            {{'Null'}}
                                                        @endif
                                                        </code>
                                                    </td>
                                                    <th class="text-nowrap" scope="row">Vendor Start Date :</th>
                                                    <td>
                                                        <code>
                                                        @if(isset($vendor_start_date) && $vendor_start_date !== null)
                                                            {{$vendor_start_date}}
                                                        @else
                                                            {{'Null'}}
                                                        @endif
                                                        </code>
                                                    </td>
                                                    <th class="text-nowrap" scope="row">Vendor End Date :</th>
                                                    <td>
                                                        <code>
                                                        @if(isset($vendor_end_date) && $vendor_end_date !== null)
                                                            {{$vendor_end_date}}
                                                        @else
                                                            {{'Null'}}
                                                        @endif
                                                        </code>
                                                    </td>
                                                    <th class="text-nowrap" scope="row">Vendor Contract :</th>
                                                    @if(auth()->user()->can('Accountant Officer') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Director')) 
                                                        <td>
                                                            <code>
                                                            @if(isset($vendor_contract) && $vendor_contract !== null)
                                                                <div class="col-auto">
                                                                    <a href="/uploads/projectDocument/{{$vendor_contract}}" target="-blank" class="btn btn-link btn-sm text-primary">
                                                                        <i class="fa fa-download"></i>
                                                                    </a>
                                                                    <a href="/uploads/projectDocument/{{$vendor_contract}}" target="-blank" class="text-primary fw-bold">{{$vendor_upload_type}}</a>
                                                                </div>
                                                            @else
                                                                {{'Null'}}
                                                            @endif
                                                            </code>
                                                        </td>
                                                    @else
                                                        <td>
                                                            <code>
                                                                {{'UnAuthorized'}}
                                                            </code>
                                                        </td>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <th class="text-nowrap" scope="row">Project Requested Path :</th>
                                                    <td colspan="7">
                                                        <code>
                                                            <?php 
                                                                $requestPath = [];
                                                                $projectRequestPaths = DB::select("SELECT permision_name FROM project_request_paths WHERE project_id = ?", [$project_id]);
                                                                foreach ($projectRequestPaths as $projectRequestPath) {
                                                                    $requestPath[] = $projectRequestPath->permision_name;
                                                                }
                                                            ?>
                                                            {{ implode(', ', $requestPath) }}
                                                        </code>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="text-nowrap" scope="row">Project Staff :</th>
                                                    <td colspan="7">
                                                        <code>
                                                            <?php 
                                                                $check = null;
                                                                $requestPath = [];

                                                                $projectStaffs = DB::select("SELECT project_activity_staffs.user_id,users.first_name,users.middle_name,users.last_name FROM project_activity_staffs INNER JOIN users ON users.id = project_activity_staffs.user_id WHERE project_id = ?", [$project_id]);

                                                                foreach ($projectStaffs as $projectStaff) {
                                                                    if($check == $projectStaff->user_id){

                                                                    }
                                                                    else{
                                                                        $staff[] = $projectStaff->first_name.' '.$projectStaff->middle_name.' '.$projectStaff->last_name;
                                                                    }
                                                                 $check = $projectStaff->user_id;
                                                                } 
                                                            ?>
                                                            {{ implode(', ', $staff) }}
                                                        </code>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="text-nowrap" scope="row">Project Quarterly Report :</th>
                                                    <td colspan="7">
                                                        <code>
                                                            <?php 
                                                                $projectAttachments = DB::select("SELECT project_attachments.file_name,upload_types.upload_name FROM project_attachments INNER JOIN upload_types ON upload_types.upload_type_id = project_attachments.upload_type_id WHERE project_id = ? AND project_attachments.upload_type_id = ?", [$project_id,19]);
                                                                foreach ($projectAttachments as $projectStaff) {
                                                                    ?>
                                                                    @if(auth()->user()->can('Accountant Officer') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Director') || auth()->user()->can('Fund Source')) 
                                                                        <a href="/uploads/projectDocument/{{$projectStaff->file_name}}" target="-blank" class="btn btn-link btn-sm text-primary">
                                                                            <i class="fa fa-download"></i>
                                                                        </a>
                                                                        <a href="/uploads/projectDocument/{{$projectStaff->file_name}}" target="-blank" class="text-primary fw-bold">{{$projectStaff->upload_name}}</a>;&nbsp;
                                                                    @else
                                                                        Unauthorized
                                                                    @endif
                                                                    <?php
                                                                } 
                                                            ?>
                                                        </code>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="text-nowrap" scope="row">Project Annual Report :</th>
                                                    <td colspan="7">
                                                        <code>
                                                            <?php 
                                                                $projectAttachments = DB::select("SELECT project_attachments.file_name,upload_types.upload_name FROM project_attachments INNER JOIN upload_types ON upload_types.upload_type_id = project_attachments.upload_type_id WHERE project_id = ? AND project_attachments.upload_type_id = ?", [$project_id,20]);
                                                                foreach ($projectAttachments as $projectStaff) {
                                                                    ?>
                                                                    @if(auth()->user()->can('Accountant Officer') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Director') || auth()->user()->can('Fund Source')) 
                                                                        <a href="/uploads/projectDocument/{{$projectStaff->file_name}}" target="-blank" class="btn btn-link btn-sm text-primary">
                                                                            <i class="fa fa-download"></i>
                                                                        </a>
                                                                        <a href="/uploads/projectDocument/{{$projectStaff->file_name}}" target="-blank" class="text-primary fw-bold">{{$projectStaff->upload_name}}</a>;&nbsp;
                                                                    @else
                                                                        Unauthorized
                                                                    @endif
                                                                    <?php
                                                                } 
                                                            ?>
                                                        </code>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-12">
                                    <h5 class="page-title" style="color:rgb(7, 7, 7);">Project Main Activity</h5>
                                    <div class="table-responsive">
                                        <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                            <thead>
                                            <tr>
                                                <th>Activity Name</th>
                                                <th>Total Budget</th>
                                                <th>Remain Budget</th>
                                                <th>Budjet Document</th>
                                                <th>Created By</th>
                                                <th class="hidden-sm">Action</th>
                                            </tr>
                                            </thead>
                                            </tbody>
                                                @foreach($projectStageActivities as $project)
                                                    @if($project->status == 'SUBMITTED')
                                                        <tr style="border-left: 3px solid rgb(243, 247, 5);">
                                                    @elseif($project->status == 'ACCOUNTANT_APPROVED')
                                                    <tr style="border-left: 3px solid rgb(7, 51, 245);">
                                                    @elseif($project->status == 'ACCOUNTANT_DENIED')
                                                    <tr style="border-left: 3px solid  rgb(248, 35, 6);">
                                                    @elseif($project->status == 'M&E_APPROVED')
                                                    <tr style="border-left: 3px solid  rgb(247, 6, 207);">  
                                                    @elseif($project->status == 'M&E_DENIED')
                                                    <tr style="border-left: 3px solid  rgb(72, 73, 31);">  
                                                    @elseif($project->status == 'DIRECTOR_APPROVED')
                                                    <tr style="border-left: 3px solid  rgb(6, 10, 247);"> 
                                                    @elseif($project->status == 'DIRECTOR_DENIED')
                                                    <tr style="border-left: 3px solid  rgb(65, 3, 3);"> 
                                                    @else
                                                        <tr style="border-left: 3px solid rgb(13, 252, 4);">
                                                    @endif
                                                        <td>{{$project->activity_name}}</td>
                                                        <td>{{number_format($project->total_budget)}} {{$unit}}</td>
                                                        <td> 
                                                            <?php 
                                                                $sum_activity = DB::select("SELECT SUM(total_budget) as total FROM project_stage_activities WHERE parent_id = ? 
                                                                AND status IN (?, ?, ?,?,?)", [$project->proj_stage_activity_id, 'APPROVED_BY_DIRECTOR', 'APPROVED_BY_DIRECTOR','ACTIVITY_REPORT_UPLOADED','MAIN_ACTIVITY_REPORT_UPLOADED',
                                                                        'PROJECT_REPORT_UPLOADED',
                                                                        'PAID_COMPLETED']
                                                                );

                                                                $remainAmount = $project->total_budget - $sum_activity[0]->total;
                                                            ?>
                                                            {{number_format($project->total_budget-$sum_activity[0]->total)}} {{$unit}}
                                                        </td>
                                                        <td>
                                                            @if(isset($project->activty_report) && $project->activty_report !== null)
                                                                <div class="col-auto">
                                                                    <a href="/uploads/projectDocument/{{$project->activty_report}}" target="-blank" class="btn btn-link btn-sm text-primary">
                                                                        <i class="fa fa-download"></i>
                                                                    </a>
                                                                    <a href="/uploads/projectDocument/{{$project->activty_report}}" target="-blank" class="text-primary fw-bold">{{$project->activity_name}}</a>
                                                                </div>
                                                            @else
                                                                {{'Null'}}
                                                            @endif
                                                        </td>
                                                        <td>{{$project->first_name}}&nbsp;&nbsp;{{$project->last_name}}</td>
                                                        <td>
                                                            <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewActivityDetailFunction('{{$project->proj_stage_activity_id}}/All')" data-bs-toggle="modal" data-bs-target="#view-activity-model" title="All Request">
                                                                <i class="mdi mdi-eye"></i>
                                                            </button>
                                                            &nbsp;&nbsp;
                                                            <button type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" value="{{$project->proj_stage_activity_id}}" id="rightSide-main-activity-details" class="btn btn-secondary waves-effect waves-light" title="Main Activity Report">
                                                                <i class="fa fa-folder-open" aria-hidden="true" ></i>
                                                            </button>
                                                        </td>
                                                    </tr>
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

        <!-- start edit user modal -->
        <div class="modal fade" id="view-activity-model" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 90vw !important; width: 90vw !important; margin-right:1%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All Sub Activity Details</h4>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
            </div>
        </div>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="card" id="showMainActivityReport">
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

            var canApproveProjectSubActivity = @json(auth()->user()->can('Approve Project Sub Activity'));
            var canDeniedProjectSubActivity = @json(auth()->user()->can('Denied Project Sub Activity'));
            var canCompleteProjectSubActivity = @json(auth()->user()->can('Complete Project Sub Activity'));

            var canProjectManager = @json(auth()->user()->can('Project Manager'));
            var canHeadOfDepartment = @json(auth()->user()->can('Head of Department'));
            var canAccountantOfficer = @json(auth()->user()->can('Accountant Officer'));
            var canChiefAccountant = @json(auth()->user()->can('Chief Accountant'));
            var canMEOfficer = @json(auth()->user()->can('M&E Officer'));
            var canDirector = @json(auth()->user()->can('Director'));
            var canStaff = @json(auth()->user()->can('Staff Officer'));
            var userID = @json(auth()->user()->id);

            const routes = {
                approved: "{{ route('getApprovedSubActivity', ':id') }}",
                inProcess: "{{ route('getInProcessSubActivity', ':id') }}",
                denied: "{{ route('getDeniedSubActivity', ':id') }}",
                all: "{{ route('getAllSubActivity', ':id') }}"
            };

            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                }
            })

            //View project sub Activity 
            function viewActivityDetailFunction(projStageActivityId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                  // Split the string by '/'
                const parts = projStageActivityId.split("/");
                var check = null;

                // Validate the parts
                if (parts.length < 2) {
                    console.error("Invalid projStageActivityId format");
                    return null;
                }

                const id = parts[0];
                const status = parts[1]?.trim(); 
                let url = null;

                switch (status) {
                    case "Approved":
                        url = routes.approved;
                        break;
                    case "InProcess":
                        url = routes.inProcess;
                        break;
                    case "Denied":
                        url = routes.denied;
                        break;
                    case "All":
                        url = routes.all;
                        break;
                    default:
                        console.error("Invalid status:", status);
                        return null;
                }
                if (url) {
                    urls = url.replace(':id', id);
                    $.ajax({
                        url: urls,
                        type: "GET",
                        dataType: 'json',
                        success: function(response){
                            console.log(response );
                            var temp = '';
                            if(response[1]['statusCode'] === 200){
                                temp +="<div class=\"modal-body\">";
                                    temp +="<div class=\"row align-items-center\" style=\"margin-bottom: 20px\">";
                                        temp +="<div class=\"col-sm-4\">";
                                            temp +="<div class=\"d-flex align-items-start\">";
                                                temp +="<div class=\"w-100\">";
                                                    temp +="<p class=\"mb-1\"><b>Project Name</b></p>";
                                                    temp +="<h3 class=\"page-title\" style=\"color: #005cbf;\">"+response[3][0]['project_name']+"</h3>";
                                                temp +="</div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-sm-4\">";
                                            temp +="<div class=\"text-center my-3 my-sm-0\">";
                                                temp +="<p class=\"mb-1\"><b>Main Activity Name</b></p>";
                                                temp +="<h3 class=\"page-title\" style=\"color:rgb(19, 19, 18);\">"+response[3][0]['activity_name']+"</h3>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-sm-4\">";
                                            temp +="<div class=\"text-center my-3 my-sm-0\">";
                                                temp +="<p class=\"mb-1\"><b>Main Activity Remain Budget</b></p>";
                                                temp +="<h3 class=\"page-title\" style=\"color:rgb(19, 19, 18);\">"+Number(response[3][0]['total_budget'] - response[5]).toLocaleString() +  " "+ response[3][0]['unit'] + "</h3>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp+="<table class=\"table\" style=\"border-collapse: collapse; border-spacing: 0; width: 100%;\">";
                                        temp+="<thead>";
                                            temp+= "<tr class=\"modalTable\">";
                                                    temp+="<th>Sub Activity</th>";
                                                    temp+="<th>Item</th>";
                                                    temp+="<th>Item Cost</th>";
                                                    temp+="<th>Participant</th>";
                                                    temp+="<th>Days</th>";
                                                    temp+="<th>Total</th>";
                                                    temp+="<th>Previus Comment</th>";
                                                    temp+="<th>Status</th>";
                                                    temp+="<th>Requester</th>";
                                                    temp+="<th>Documents</th>";
                                                    temp+="<th>Action</th>";
                                                    
                                                temp+="</tr>";
                                        temp+=" </thead>";
                                        temp+="<tbody>";
                                            $.each(response[0], function(prop, value) {
                                                if(response[0][prop]['activity_name'] === check){

                                                }
                                                else
                                                {
                                                    if(canStaff)
                                                    {
                                                        temp += "<tr>";
                                                            temp += "<td>" + response[0][prop]['activity_name'] + "</td>";

                                                            var items = '';
                                                            var itemCosts = '';
                                                            var displayedItemCombinations = [];
                                                            if (response[2] && Object.keys(response[2]).length > 0) {
                                                                Object.values(response[2]).forEach(function (entry) {

                                                                    if (entry.itemNameCost && Array.isArray(entry.itemNameCost)) {
                                                                        entry.itemNameCost.forEach(function (item) {
                                                                            if (item.proj_stage_activity_id !== response[0][prop]['proj_stage_activity_id']) {
                                                                                return; 
                                                                            }

                                                                            var itemCombination = item.item_name + '-' + item.item_cost;
                                                                            if (!displayedItemCombinations.includes(itemCombination)) {
                                                                                items += item.item_name + ', ';
                                                                                itemCosts += Number(item.item_cost).toLocaleString() + ' ' + response[0][prop]['unit'] + ', ';
                                                                                displayedItemCombinations.push(itemCombination);
                                                                            }
                                                                        });
                                                                    }
                                                                });
                                                                items = items.slice(0, -2);
                                                                itemCosts = itemCosts.slice(0, -2);
                                                            }
                                                            temp += "<td>" + items + "</td>";
                                                            temp += "<td>" + itemCosts + "</td>";
                                                            temp += "<td>" + Number(response[0][prop]['participant']).toLocaleString() +"</td>";
                                                            temp += "<td>" + Number(response[0][prop]['number_day']).toLocaleString() + "</td>"; 
                                                            temp += "<td>" + Number(response[0][prop]['total_budget']).toLocaleString() + " "+ response[0][prop]['unit'] + "</td>";

                                                            var comments = ''; 
                                                            var displayedCommentCombination = [];

                                                            if (response[4] && Object.keys(response[4]).length > 0) {
                                                                Object.values(response[4]).forEach(function (entry) {
                                                                    if (entry.activityComment && Array.isArray(entry.activityComment)) {
                                                                        entry.activityComment.forEach(function (item) {
                                                                            if (item.proj_stage_activity_id !== response[0][prop]['proj_stage_activity_id']) {
                                                                                return;
                                                                            }

                                                                            var commentCombination = item.activity_comment + ' - ' + item.title;

                                                                            if (!displayedCommentCombination.includes(commentCombination)) {
                                                                                displayedCommentCombination.push(commentCombination);
                                                                            }
                                                                        });
                                                                    }
                                                                });

                                                                comments = displayedCommentCombination.length > 0 ? displayedCommentCombination.join(', ') : '-';
                                                            }

                                                            temp += "<td>" + comments + "</td>";

                                                            temp += "<td>" + response[0][prop]['status'] + "</td>";
                                                            temp += "<td>" + response[0][prop]['first_name'] + " " + response[0][prop]['last_name'] + "</td>";
                                                            temp += "<td>";
                                                                if (response[0][prop]['request_file'] && response[0][prop]['sub_activity_comment_upload_type_id'] === 16) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['request_file'] + "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Request Document\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['payment_receipt'] && response[0][prop]['used_activity_item_upload_type_id'] === 17) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['payment_receipt'] + "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Payment Receipt\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['activty_report'] && response[0][prop]['upload_type_id'] === 11) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['activty_report'] + "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Financial Report\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['file_name'] && response[0][prop]['project_attachment_upload_type_id'] === 18) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['activty_report'] + "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Narrative Report\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                            temp += "</td>";
                                                            temp += "<td>";
                                                                temp += "<div style=\"display: flex; gap: 10px;\">";
                                                                    
                                                                    if(canCompleteProjectSubActivity)
                                                                    {
                                                                        temp += "<a class=\"btn btn-primary waves-effect waves-light\" href=\"{{ url('subActivityRequestPdfView') }}/"+response[0][prop]['proj_stage_activity_id']+"\" style=\"color:rgb(253, 254, 255)\" title=\"Preview Request\">";
                                                                            temp += "<i class=\"fa fa-print\"></i>";
                                                                        temp += "</a>";
                                                                    
                                                                        if(response[0][prop]['status'] === 'PAID_COMPLETED' && userID === response[0][prop]['created_by']){
                                                                           
                                                                        }
                                                                        else if(response[0][prop]['status'] === 'ACTIVITY_REPORT_UPLOADED' && userID === response[0][prop]['created_by']){
                                                                            
                                                                        }

                                                                        if(response[0][prop]['is_published'] === false && userID === response[0][prop]['created_by'])
                                                                        {
                                                                            
                                                                        }
                                                                    }
                                                                temp += "</div>";
                                                            temp += "</td>";
                                                        temp += "</tr>";
                                                    }
                                                    else if(response[0][prop]['status'] != 'SUBMITTED' && !canStaff){
                                                        temp += "<tr>";
                                                            temp += "<td>" + response[0][prop]['activity_name'] + "</td>";

                                                            var items = '';
                                                            var itemCosts = '';
                                                            var displayedItemCombinations = []; 
                                                            if (response[2] && Object.keys(response[2]).length > 0) {
                                                                Object.values(response[2]).forEach(function (entry) {
                                                                    
                                                                    if (entry.itemNameCost && Array.isArray(entry.itemNameCost)) {
                                                                        entry.itemNameCost.forEach(function (item) {
                                                                            if (item.proj_stage_activity_id !== response[0][prop]['proj_stage_activity_id']) {
                                                                                return;
                                                                            }
                                                                            var itemCombination = item.item_name + '-' + item.item_cost;
                                                                            if (!displayedItemCombinations.includes(itemCombination)) {
                                                                                items += item.item_name + ', ';
                                                                                itemCosts += Number(item.item_cost).toLocaleString() + ' ' + response[0][prop]['unit'] + ', ';
                                                                                displayedItemCombinations.push(itemCombination);
                                                                            }
                                                                        });
                                                                    }
                                                                });
                                                                items = items.slice(0, -2);
                                                                itemCosts = itemCosts.slice(0, -2);
                                                            }

                                                            temp += "<td>" + items + "</td>";
                                                            temp += "<td>" + itemCosts + "</td>";

                                                            temp += "<td>" + Number(response[0][prop]['participant']).toLocaleString() +"</td>";
                                                            temp += "<td>" + Number(response[0][prop]['number_day']).toLocaleString() + "</td>"; 
                                                            temp += "<td>" + Number(response[0][prop]['total_budget']).toLocaleString() + " "+ response[0][prop]['unit'] + "</td>";

                                                            var comments = ''; 
                                                            var displayedCommentCombination = [];

                                                            if (response[4] && Object.keys(response[4]).length > 0) {
                                                                Object.values(response[4]).forEach(function (entry) {
                                                                    if (entry.activityComment && Array.isArray(entry.activityComment)) {
                                                                        entry.activityComment.forEach(function (item) {
                                                                            if (item.proj_stage_activity_id !== response[0][prop]['proj_stage_activity_id']) {
                                                                                return; 
                                                                            }

                                                                            var commentCombination = item.activity_comment + ' - ' + item.title;

                                                                            if (!displayedCommentCombination.includes(commentCombination)) {
                                                                                displayedCommentCombination.push(commentCombination);
                                                                            }
                                                                        });
                                                                    }
                                                                });
                                                                comments = displayedCommentCombination.length > 0 ? displayedCommentCombination.join(', ') : '-';
                                                            }
                                                            temp += "<td>" + comments + "</td>";

                                                            temp += "<td>" + response[0][prop]['status'] + "</td>";
                                                            temp += "<td>" + response[0][prop]['first_name'] + " " + response[0][prop]['last_name'] + "</td>";
                                                            temp += "<td>";
                                                                if (response[0][prop]['request_file'] && response[0][prop]['sub_activity_comment_upload_type_id'] === 16) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['request_file'] + "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Request Document\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['payment_receipt'] && response[0][prop]['used_activity_item_upload_type_id'] === 17) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['payment_receipt'] + "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Payment Receipt\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['activty_report'] && response[0][prop]['upload_type_id'] === 11) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['activty_report'] + "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Financial Report\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['file_name'] && response[0][prop]['project_attachment_upload_type_id'] === 18) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['activty_report'] + "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Narrative Report\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                            temp += "</td>";
                                                            temp += "<td>";
                                                                temp += "<div style=\"display: flex; gap: 10px;\">";
                                                                    if(canApproveProjectSubActivity && canDeniedProjectSubActivity)
                                                                    {
                                                                        temp += "<a class=\"btn btn-primary waves-effect waves-light\" href=\"{{ url('subActivityRequestPdfView') }}/"+response[0][prop]['proj_stage_activity_id']+"\" style=\"color:rgb(253, 254, 255)\" title=\"Preview Request\">";
                                                                            temp += "<i class=\"fa fa-print\"></i>";
                                                                        temp += "</a>";

                                                                        if(response[0][prop]['is_published'] === true && response[0][prop]['permision_name'] === 'Staff Officer' && canProjectManager)
                                                                        {
                                                                            
                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && response[0][prop]['permision_name'] === 'Project Manager' && canHeadOfDepartment)
                                                                        {
                                                                            
                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && (response[0][prop]['permision_name']=== 'Head of Department' || response[0][prop]['permision_name']=== 'Project Manager') && canAccountantOfficer)
                                                                        {

                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && response[0][prop]['permision_name'] === 'Accountant Officer' && canChiefAccountant)
                                                                        {

                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && (response[0][prop]['permision_name'] === 'Chief Accountant' || response[0][prop]['permision_name'] === 'Accountant Officer') && canMEOfficer)
                                                                        {

                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && (response[0][prop]['permision_name'] === 'M&E Officer' || response[0][prop]['permision_name'] === 'Chief Accountant') && canDirector )
                                                                        {

                                                                        }
                                                                        else{

                                                                        }
                                                                    }
                                                                    if( response[0][prop]['status'] == 'APPROVED_BY_DIRECTOR' && (canChiefAccountant || canAccountantOfficer))
                                                                    {
                                                                    }
                                                                temp += "</div>";
                                                            temp += "</td>";
                                                        temp += "</tr>";
                                                    }
                                                    else{

                                                    }

                                                }
                                                
                                                check = response[0][prop]['activity_name'];
                                            });
                                        temp+= "</tbody>";
                                    temp+= "</table>";
                                    temp+= "<div class=\"text-end\">";
                                        temp+= "<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md float-left\" data-bs-dismiss=\"modal\">";
                                                temp+= "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close";
                                        temp+= "</button>";
                                    temp+= "</div>";
                                temp +="</div>";
                            }
                            else{
                                temp +="<div class=\"modal-body\">";
                                    temp +="<div class=\"row align-items-center\" style=\"margin-bottom: 20px\">";
                                        temp +="<div class=\"col-sm-12\">";
                                            temp +="<div class=\"text-center my-3 my-sm-0\">";
                                                temp +="<h3 class=\"page-title\" style=\"color:rgb(19, 19, 18);\">No Data Found </h3>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp+= "<div class=\"text-end\">";
                                        temp+= "<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md float-left\" data-bs-dismiss=\"modal\">";
                                                temp+= "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close";
                                        temp+= "</button>";
                                    temp+= "</div>";
                                temp +="</div>";
                            }
                            
                            $("div#bindModatData").html(temp);
                        },
                        error: function (response){
                        }
                    });
                }
            }


            //close and refresh Activity 
            $(document).on('click', '#closedModal', function(e){
                location.reload();
            });

            //View Main activity repport-
            $(document).on('click', '#rightSide-main-activity-details', function(e){
                e.preventDefault();
                var proj_stage_activity_id = $(this).val();
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                url: "{{ route('getMainActivityReport') }}",
                type: "POST",
                dataType: "json",
                data: {proj_stage_activity_id:proj_stage_activity_id, _token},
                success: function(response)
                {
                    if(response[0]['statusCode'] === 404)
                    {
                        var temp='';
                        temp+="<div class=\"offcanvas-header\">";
                            temp+="<h3 id=\"offcanvasRightLabel\"><span style=\"color: blue\">No Report Submited</span></h3>";
                            temp+="<button type=\"button\" class=\"btn-close text-reset\" data-bs-dismiss=\"offcanvas\" aria-label=\"Close\"></button>";
                        temp+="</div>";
                        $("div#showMainActivityReport").html(temp);
                    }
                    else{
                        var temp='';
                        temp+="<div class=\"offcanvas-header\">";
                            temp+="<h4 id=\"offcanvasRightLabel\"><span style=\"color: blue\">"+response[1]+" Report</span></h4>";
                            temp+="<button type=\"button\" class=\"btn-close text-reset\" data-bs-dismiss=\"offcanvas\" aria-label=\"Close\"></button>";
                        temp+="</div>";
                        $.each(response[2], function(prop, value) {
                            temp+="<div class=\"row align-items-center]\" style=\"margin-bottom: 20px\">";
                                temp+="<div class=\"col-sm-9\">";
                                    temp+="<div class=\"d-flex align-items-start\">";
                                        temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[2][prop]['file_name'] + "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\""+ response[2][prop]['upload_name'] +"\">";
                                            temp += "<i class=\"fa fa-download\"> "+response[2][prop]['upload_name']+ "</i>";
                                        temp += "</a>";
                                    temp+="</div>";
                                temp+="</div>";
                            temp+="</div>";
                        });
                        $("div#showMainActivityReport").html(temp);
                    }
                },
                 error: function(response) {
                        var temp='';
                        temp+="<div class=\"offcanvas-header\">";
                            temp+="<h3 id=\"offcanvasRightLabel\"><span style=\"color: blue\">No Report Submited</span></h3>";
                            temp+="<button type=\"button\" class=\"btn-close text-reset\" data-bs-dismiss=\"offcanvas\" aria-label=\"Close\"></button>";
                        temp+="</div>";
                        $("div#showMainActivityReport").html(temp);
                    }
                 });
            });
            
            
        </script>
    @endsection
