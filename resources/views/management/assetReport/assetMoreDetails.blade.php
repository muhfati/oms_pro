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
                                <li class="breadcrumb-item"><a href="{{route('projects')}}">Manage Project</a></li>
                                <li class="breadcrumb-item active">More Details</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Projects</h4>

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
                            <strong>Project : </strong> All Project Main & Sub Activities.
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
                                                            AND status IN (?, ?, ?)", 
                                                            [$project_id, 'APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED']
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

                                @can('Create Project Activity')
                                    <div class="col-sm-2">
                                        <button type="button" id="addProjectMainActivity" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#add-project-main-activity-modal" value="{{$project_id}}">
                                                    <i class="mdi mdi-plus-circle"></i> Add Activity
                                        </button>
                                    </div>
                                @endcan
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
                                                            <td>
                                                                <code>
                                                                    {{'UnAuthorized'}}
                                                                </code>
                                                            </td>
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
                                                <!-- <th>Stage Name</th> -->
                                                <th>Created By</th>
                                                <th class="hidden-sm">Action</th>
                                            </tr>
                                            </thead>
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
                                                        AND status IN (?, ?, ?)", [$project->proj_stage_activity_id, 'APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED']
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
                                                <!-- <td>{{$project->stage_name}}</td> -->
                                                <td>{{$project->first_name}}&nbsp;&nbsp;{{$project->last_name}}</td>
                                                <td>
                                                    <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewActivityDetailFunction('{{$project->proj_stage_activity_id}}/All')" data-bs-toggle="modal" data-bs-target="#view-activity-model" title="All Request">
                                                        <i class="mdi mdi-eye"></i>
                                                    </button>
                                                    &nbsp;&nbsp;
                                                    <button type="button" class="btn btn-warning waves-effect waves-light" onclick="viewActivityDetailFunction('{{$project->proj_stage_activity_id}}/InProcess')" data-bs-toggle="modal" data-bs-target="#view-activity-model" title="In-Progress Request">
                                                        <i class="fas fa-spinner fa-spin"></i>
                                                    </button>
                                                    &nbsp;&nbsp;
                                                    <button type="button" class="btn btn-success waves-effect waves-light" onclick="viewActivityDetailFunction('{{$project->proj_stage_activity_id}}/Approved')" data-bs-toggle="modal" data-bs-target="#view-activity-model" title="Approved Request">
                                                        <i class="fa fa-check"></i>
                                                    </button>
                                                    &nbsp;&nbsp;
                                                    <button type="button" class="btn btn-danger waves-effect waves-light" onclick="viewActivityDetailFunction('{{$project->proj_stage_activity_id}}/Denied')" data-bs-toggle="modal" data-bs-target="#view-activity-model" title="Denied Request">
                                                        <i class="fa fa-ban"></i>
                                                    </button>
                                                    &nbsp;&nbsp;
                                                    @if(auth()->user()->can('Create Project Sub Activity') || auth()->user()->can('Project Manager')) 
                                                        <button type="button" id="addProjectActivity" class="btn btn-md btn-blue waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#add-project-activity-modal" value="{{$project->proj_stage_activity_id}}" title="Add New Request">
                                                            <i class="mdi mdi-plus-circle"></i>
                                                        </button>
                                                        &nbsp;&nbsp;
                                                    @endif
                                                    @if(auth()->user()->can('Create Project Activity') && auth()->user()->can('Project Manager') && $project->status == 'SUBMITTED')  
                                                        <button type="button" onclick="deniedMainProjectActivity('{{$project->proj_stage_activity_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Delete Activity">
                                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                                        </button>
                                                        &nbsp;&nbsp;
                                                    @endif
                                                    @if((auth()->user()->can('Chief Accountant') || auth()->user()->can('Project Manager') || auth()->user()->can('M&E Officer') || auth()->user()->can('Director') ) && ($project->status == 'MAIN_ACTIVITY_REPORT_UPLOADED' || $project->status == 'IN_PROGRESS') && $remainAmount <= '50000') 
                                                        <?php
                                                            $count__sub_activity = DB::select("SELECT COUNT(proj_stage_activity_id) as total_sub_activity FROM project_stage_activities WHERE parent_id = ? AND deleted_at IS NULL", [$project->proj_stage_activity_id]);

                                                            $total_sub_activity = $count__sub_activity[0]->total_sub_activity;

                                                            $count_reported_sub_activity = DB::select("SELECT COUNT(project_stage_activities.proj_stage_activity_id) as total_reported_sub_activity FROM project_stage_activities WHERE parent_id = ? AND status IN (?) AND deleted_at IS NULL", [$project->proj_stage_activity_id, 'ACTIVITY_REPORT_UPLOADED']);

                                                            $total_reported_sub_activity =  $count_reported_sub_activity[0]->total_reported_sub_activity;
                                                        
                                                        ?>
                                                        @if($total_sub_activity == $total_reported_sub_activity)
                                                            <button type="button" onclick="completeProjectActivity('{{$project->proj_stage_activity_id}}')" id='maritalID' class="btn btn-info waves-effect waves-light" title="Upload Main Activity Report">
                                                                <i class="fa fa-upload" aria-hidden="true"></i>
                                                            </button>
                                                            &nbsp;&nbsp;
                                                        @endif
                                                            
                                                    @endif

                                                    @if(auth()->user()->can('Project Manager'))
                                                        <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewStaffSubActivityFunction('{{$project->proj_stage_activity_id}}')" data-bs-toggle="modal" data-bs-target="#view-staff-model" title="Manage Staff ">
                                                            <i class="fa fa-user"></i>
                                                        </button>&nbsp;&nbsp;
                                                    @endif
                                                    @if(auth()->user()->can('Chief Accountant') || auth()->user()->can('Accountant Officer'))
                                                        <button type="button" class="btn btn-info waves-effect waves-light" onclick="reallocationBudgetFunction('{{$project->proj_stage_activity_id}}')" data-bs-toggle="modal" data-bs-target="#realocation-budget-model" title="Budget Reallocation">
                                                        <i class="fas fa-exchange-alt"></i>
                                                        </button>&nbsp;&nbsp;
                                                    @endif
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
                    </div> <!-- end card-->
                </div>
            </div>
         
            <!-- end row -->

        </div>
        <!-- container -->

        <!-- start edit user modal -->
        <div class="modal fade" id="view-activity-model" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 90vw !important; width: 90vw !important; margin-right:1%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All Sub Activity Details</h4>
                        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button> -->
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit users modal -->

        <!-- start edit user modal -->
        <div class="modal fade" id="view-staff-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Assigned Staff Form</h4>
                        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button> -->
                    </div>
                    <div class="modal-body" id="bindStaffModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit users modal -->

        <!-- start edit user modal -->
        <div class="modal fade" id="realocation-budget-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Budget Reallocation Form</h4>
                    </div>
                    <div class="modal-body" id="bindReallocationBudgetModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit users modal -->

        <!-- start user modal -->
        <div class="modal fade" id="add-project-main-activity-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Project Main Activity</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorBackMsg"> <strong>
                            </div>
                        </div><hr>
                        <form role="form" id="addProjectMainActivityForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <h4> Project Activity Details</h4>
                            <div class="mb-3" id="hiddenMainData">

                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="activity_name" class="form-label">Activity Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="activity_name" class="form-control" id="mainActivityName"  placeholder="Enter Activity Name">
                                        <div class="error" id="mainActivityNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="stage_id" class="form-label">Select Stage<strong style="color:red;">*</strong></label>
                                        <select name="stage_id" id="selectMainStage" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectMainStageErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="total_budget" class="form-label">Activity Cost <strong style="color:red;">*</strong></label>
                                        <input type="number" name="total_budget" class="form-control" id="totalCost"  placeholder="Enter Activity Cost">
                                        <div class="error" id="totalCostErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="budjet_file_name" class="form-label">Activity Budjet File <strong style="color:red;"></strong></label>
                                        <input type="file" name="budjet_file_name" class="form-control" id="budjetFileName"  placeholder="Enter Activity Budjet file">
                                        <div class="error" id="budjetFileNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Select Activity Item <strong style="color:red;">*</strong></label>
                                        <select id="selectItemId" class="form-control select2 select2-multiple" data-toggle="select2" data-width="100%" multiple="multiple" data-placeholder="Choose ..." name="items[]">

                                        </select>
                                        <div class="error" id="selectItemIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Select Staff <strong style="color:red;">*</strong></label>
                                        <select id="selectStaffId" class="form-control select2 select2-multiple" data-toggle="select2" data-width="100%" multiple="multiple" data-placeholder="Choose ..." name="permition[]">

                                        </select>
                                        <div class="error" id="selectStaffIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="addProjectMainActivittySubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end users modal -->

        <!-- start user modal -->
        <div class="modal fade" id="add-project-activity-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:8%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Project Sub Activity</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorBackMsgs"> <strong>
                            </div>
                        </div><hr>
                        <form role="form" id="addProjectActivityForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <h4> Project Sub Activity Details</h4>
                            <div class="mb-3" id="hiddenData">

                            </div>
                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="activity_name" class="form-label">Activity Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="activity_name" class="form-control" id="activityName"  placeholder="Enter Activity Name">
                                        <div class="error" id="activityNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="selectStage" class="form-label">Select Stage<strong style="color:red;">*</strong></label>
                                        <select name="stage_id" id="selectStage" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectStageErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="status_id" class="form-label">Select Status<strong style="color:red;">*</strong></label>
                                        <select name="status_id" id="selectStatus" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectStatusErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="participant" class="form-label">Number of Participant<strong style="color:red;">*</strong></label>
                                        <input type="number" name="participant" class="form-control" id="participant"  placeholder="Enter Number of Participant">
                                        <div class="error" id="participantErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="number_day" class="form-label">Number of Day <strong style="color:red;">*</strong></label>
                                        <input type="number" name="number_day" class="form-control" id="numberDay"  placeholder="Enter Number of Day">
                                        <div class="error" id="numberDayErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="file" class="form-label">Request Document <strong style="color:red;">*</strong></label>
                                        <input type="file" name="file" class="form-control" id="requestDocument"  placeholder="Enter Request Document">
                                        <div class="error" id="requestDocumentErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3" id="bindActivityItem">
                            </div>
                            <div class="error" id="selectItemErr" style="color:red;"></div>

                            
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="addProjectActivittySubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end users modal -->

        <!-- start user modal -->
        <div class="modal fade" id="edit-project-activity-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:8%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Project Sub Activity</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindEditSubActivityModatData">
                        
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end users modal -->

        <!-- start user modal -->
        <div class="modal fade" id="add-payment-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:8%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Approve Payment</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindApprovedPaymentModatData">
                        
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end users modal -->

        <!-- View Main activity repport-->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="card" id="showMainActivityReport">
                <div class="offcanvas-header">
                    <h5 id="offcanvasRightLabel"><span style="color: red">SAID HAJI FAKI</span> : <span style="color: blue">DEPENDENCE</span></h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div> <!-- end offcanvas-header-->
                <div class="offcanvas-body">

                </div> <!-- end offcanvas-body-->
            </div>
        </div> <!-- end offcanvas-->
    @endsection

    @section('datatable-js')
        <!-- third party js -->
        <script src="{{asset('assets/adminAssets/libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
        <script src="{{asset('assets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js')}}"></script>
        <!-- third party js ends -->
        <script src="{{asset('assets/adminAssets/libs/selectize/js/standalone/selectize.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/mohithg-switchery/switchery.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/select2/js/select2.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>

        <!-- Init js-->
        <script src="{{asset('assets/adminAssets/js/pages/form-advanced.init.js')}}"></script>
        <!-- Tickets js -->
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

            // View project Id and display in form
            $(document).on('click','#addProjectMainActivity',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var projectId =$(this).val();
                var temp = '';
                temp +="<div class=\"mb-3\">";
                    temp +="<input type=\"hidden\" value=\""+projectId+"\" name=\"project_id\" class=\"form-control\" id=\"vendoProjectMainId\">";
                temp +="</div>";
                $("div#hiddenMainData").html(temp);    
            });

            // View all Stage and display in form
            $(document).on('click','#addProjectMainActivity',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getStage",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Stage</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['stage_id']+"\">"+response[prop]['stage_name']+"</option>";
                                });
                        temp +="</select>";
                        $("select#selectMainStage").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all Staff and display in form
            $(document).on('click','#addProjectMainActivity',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getProjectStaff",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2 select2-multiple\" data-toggle=\"select2\" data-width=\"100%\" multiple=\"multiple\" data-placeholder=\"Choose ...\" name=\"staffId[]\">"
                            temp +="<optgroup label=\"Select Staff\">";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['user_id']+"\">"+ response[prop]['first_name']+" " +response[prop]['last_name']+"</option>";
                                });
                            temp +="</optgroup>";
                        temp +="</select>";
                        $("select#selectStaffId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all Item and display in form
            $(document).on('click','#addProjectMainActivity',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getItems",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2 select2-multiple\" data-toggle=\"select2\" data-width=\"100%\" multiple=\"multiple\" data-placeholder=\"Choose ...\" name=\"items[]\">"
                            temp +="<optgroup label=\"Select Activity Item\">";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['item_id']+"\">"+ response[prop]['item_name']+" " +response[prop]['item_code']+"</option>";
                                });
                            temp +="</optgroup>";
                        temp +="</select>";
                        $("select#selectItemId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#mainActivityName', function(e){
                printError("mainActivityNameErr", "");
            });
            $(document).on('change', '#selectMainStage', function(e){
                printError("selectMainStageErr", "");
            });
            $(document).on('click', '#totalCost', function(e){
                printError("totalCostErr", "");
            });
            $(document).on('change', '#selectStaffId', function(e){
                printError("selectStaffIdErr", "");
            });
            $(document).on('change', '#selectItemId', function(e){
                printError("selectItemIdErr", "");
            });
            $(document).on('click', '#budjetFileName', function(e){
                printError("budjetFileNameErr", "");
            });

            // add main activity details validation
            $(document).on('click', '#addProjectMainActivittySubmit', function(e){
                e.preventDefault();

                var activityName = document.getElementById("mainActivityName").value;
                var selectStage = document.getElementById("selectMainStage").value;
                var contractFileName = document.getElementById("budjetFileName").value;
                var totalCost = document.getElementById("totalCost").value;
                var selectStaffId = document.getElementById("selectStaffId").value;
                var selectStaffId = document.getElementById("selectStaffId").value;
                
                flag1 = true;
                flag2 = true;
                flag3 = true;
                flag4 = true;
                flag5 = true;
                flag6 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexPdf = [".pdf", ".pdf"];

                contractFileNamePdf = contractFileName.substring(contractFileName.lastIndexOf('.'));

                if(activityName == "")
                {
                    printError("mainActivityNameErr", "Please Enter Activity Name *");
                    flag1 = false;
                }
                else if(regex.test(activityName) === false)
                {
                    printError("mainActivityNameErr", "Activity Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(selectStage == "")
                {
                    printError("selectMainStageErr", "Please Select Stage *");
                    flag2 = false;
                }
                else if(totalCost == "")
                {
                    printError("totalCostErr", "Please Enter Activity Cost *");
                    flag3 = false;
                }
                else if(selectStaffId == "")
                {
                    printError("selectStaffIdErr", "Please Select Staff *");
                    flag5 = false;
                }
                else if(selectStaffId == "")
                {
                    printError("selectStaffIdErr", "Please Select Activity Item *");
                    flag6 = false;
                }
                else if(contractFileNamePdf == "") {
                    printError("budjetFileNameErr", "Please Upload Activity Budget Document *");
                    flag7 = false;
                }
                else if(regexPdf.indexOf(contractFileNamePdf) < 0)
                {
                    printError("budjetFileNameErr", "Invalid file extension, Pleease Upload pdf file *");
                    flag7 = false;
                }
                else{
                    let files = $('#budjetFileName')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("budjetFileNameErr", "Uploaded file exceed maximum size 1MB "); 
                            flag7 = false;
                        }
                    } 
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#addProjectMainActivityForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/addProjectActivity",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#add-project-main-activity-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Project activity saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            // window.location.href= response['route'];
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 400)
                            {
                                $('#add-project-main-activity-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Project activity name alread exist OR Project does not have vendor",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            // window.location.href= response['route'];
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#add-project-main-activity-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not authorized ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            // window.location.href= response['route'];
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

            // View project Id and display in form
            $(document).on('click','#addProjectActivity',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var projectId =$(this).val();
                
                var temp = '';
                temp +="<div class=\"mb-3\">";
                    temp +="<input type=\"hidden\" value=\""+projectId+"\" name=\"proj_stage_activity_id\" class=\"form-control\" id=\"projStageActivityId\">";
                temp +="</div>";
                $("div#hiddenData").html(temp);    
            });

            // View all Stage and display in form
            $(document).on('click','#addProjectActivity',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getStage",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Stage</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['stage_id']+"\">"+response[prop]['stage_name']+"</option>";
                                });
                        temp +="</select>";
                        $("select#selectStage").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all Activity Item and display in form
            $(document).on('click', '#addProjectActivity', function(){
                let _token = $('meta[name="csrf-token"]').attr('content');
                var projStageActivityId = $(this).val();
                var url = "{{ route('getActivityItems', ':id') }}";
                var urls = url.replace(':id', projStageActivityId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';

                        // Initialize selected_items as an array to store the selected item IDs
                        var selected_items = [];

                        for (let i = 0; i < response.length; i++) {
                            let value1 = response[i];  // Current item
                            let value2 = response[i + 1]; // Next item (if available)

                            temp += "<div class=\"row mb-3\">";

                            // First Block (Current Item)
                            temp += "<div class=\"col-lg-2\">";
                            temp += "<label style=\"cursor:pointer;\">";
                            temp += "<input type=\"checkbox\" name=\"selected_items[]\" value=\"" + value1['item_id']+"\" class=\"selected_item\"> " + value1['item_name'];
                            temp += "</label>";
                            temp += "</div>";
                            temp += "<div class=\"col-lg-4\">";
                            temp += "<input class=\"form-control\" name=\"final_" + value1['item_id']+"\" type=\"number\" autocomplete=\"off\" placeholder=\"No of " + value1['item_name']+"\">";
                            temp += "</div>";

                            // Second Block (Next Item if available)
                            if (value2) {
                                temp += "<div class=\"col-lg-2\">";
                                temp += "<label style=\"cursor:pointer;\">";
                                temp += "<input type=\"checkbox\" name=\"selected_items[]\" value=\"" + value2['item_id']+"\" class=\"selected_item\"> " + value2['item_name'];
                                temp += "</label>";
                                temp += "</div>";
                                temp += "<div class=\"col-lg-4\">";
                                temp += "<input class=\"form-control\" name=\"final_" + value2['item_id']+ "\" type=\"number\" autocomplete=\"off\" placeholder=\"No of " + value2['item_name']+ "\">";
                                temp += "</div>";
                            } else {
                                // If no next item exists, leave it empty
                                temp += "<div class=\"col-lg-2\">  </div>";
                                temp += "<div class=\"col-lg-4\">  </div>";
                            }

                            temp += "</div>"; // Close row

                            // Increase index by 1 since we used two items per row
                            i++;  
                        }

                        $("div#bindActivityItem").html(temp);

                        // Handle the selected items dynamically
                        $(".selected_item").on('change', function() {
                            // Check all selected items
                            selected_items = [];
                            $(".selected_item:checked").each(function() {
                                selected_items.push($(this).val());
                            });

                            console.log(selected_items); // You can use this array to send it later via AJAX or form submission
                        });
                    },
                    error: function (response){
                        console.error(response);
                    }
                });
            });


            //  view status based on selected stage
            $(document).on('change','#selectStage',function(){
                var stageId =$(this).val();
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('getStatusByStageId',':id') }}";
                urls = url.replace(':id',stageId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Status</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['status_id']+"\">"+ response[prop]['status_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectStatus").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // view status based on selected stage in edit
            $(document).on('change','#editSelectStage',function(){
                var stageId =$(this).val();
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('getStatusByStageId',':id') }}";
                urls = url.replace(':id',stageId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Status</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['status_id']+"\">"+ response[prop]['status_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#editSelectStatus").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#activityName', function(e){
                printError("activityNameErr", "");
            });
            $(document).on('change', '#selectStage', function(e){
                printError("selectStageErr", "");
            });
            $(document).on('change', '#selectStatus', function(e){
                printError("selectStatusErr", "");
            });
            $(document).on('click', '#participant', function(e){
                printError("participantErr", "");
            });
            $(document).on('click', '#numberDay', function(e){
                printError("numberDayErr", "");
            });
            $(document).on('click', '#requestDocument', function(e){
                printError("requestDocumentErr", "");
            });

            // add sub activity details validation
            $(document).on('click', '#addProjectActivittySubmit', function(e){
                e.preventDefault();

                var activityName = document.getElementById("activityName").value;
                var selectStage = document.getElementById("selectStage").value;
                var selectStatus = document.getElementById("selectStatus").value;
                var participant = document.getElementById("participant").value;
                var numberDay = document.getElementById("numberDay").value;
                var requestDocument = document.getElementById("requestDocument").value;

                flag1 = true;
                flag2 = true;
                flag3 = true;
                flag4 = true;
                flag5 = true;
                flag6 = true;
                flag7 = true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexPdf = [".pdf", ".pdf"];

                requestDocumentPdf = requestDocument.substring(requestDocument.lastIndexOf('.'));

                if(activityName == "") {
                    printError("activityNameErr", "Please Enter Activity Name *");
                    flag1 = false;
                } else if(regex.test(activityName) === false) {
                    printError("activityNameErr", "Activity Name Does not Contain Numbers *");
                    flag1 = false;
                }
                else if(selectStage == "") {
                    printError("selectStageErr", "Please Select Stage *");
                    flag2 = false;
                }
                else if(selectStatus == "") {
                    printError("selectStatusErr", "Please Select Status *");
                    flag3 = false;
                }
                else if(participant == "") {
                    printError("participantErr", "Please Enter Number of Participant *");
                    flag4 = false;
                }
                else if(numberDay == "") {
                    printError("numberDayErr", "Please Enter Number of Days *");
                    flag5 = false;
                }
                else if(requestDocumentPdf == "") {
                    printError("requestDocumentErr", "Please Upload Activity Request Document *");
                    flag7 = false;
                }
                else if(regexPdf.indexOf(requestDocumentPdf) < 0)
                {
                    printError("requestDocumentErr", "Invalid file extension, Pleease Upload pdf file *");
                    flag7 = false;
                }
                else{
                    let files = $('#requestDocument')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("requestDocumentErr", "Uploaded file exceed maximum size 1MB "); 
                            flag7 = false;
                        }
                    } 
                }

                // **New Validation for Checkbox & Input Fields**
                let errorMessage = "";
                $('input[name="selected_items[]"]:checked').each(function() {
                    let itemId = $(this).val();  
                    let inputField = $('input[name="final_' + itemId + '"]'); // Adjusted to check for final input field for selected items

                    if (inputField.val().trim() === '') {
                        flag6 = false;
                        errorMessage += `Please enter a value for ${$(this).parent().text().trim()}.\n`;
                    }
                });

                if (!flag6) {
                    printError("selectItemErr", errorMessage);
                }

                if(flag1 && flag2 && flag3 && flag4 && flag5 && flag6 && flag7) {
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    let formData = new FormData($('#addProjectActivityForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/addProjectSubActivity",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response){
                            if(response['statusCode'] === 201) {
                                $('#add-project-activity-modal').modal('hide');
                                swal({
                                    title: "Good job!",
                                    text: "Project activity saved successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 404) {
                                $('#add-project-activity-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Parent activity not found, Failed to create sub activity",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 405) {
                                $('#add-project-activity-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "No assigned vendors found, Failed to create sub activity",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 408) {
                                $('#add-project-activity-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "No signature found, Please upload your signature",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 410) {
                                $('#add-project-activity-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Failed to create sub activity, You must to submite previous activity report",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 406) {
                                $('#add-project-activity-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Project request path not found, Failed to create sub activity",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 407) {
                                $('#add-project-activity-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Activity request file not present, Failed to create sub activity",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 400) {
                                $('#add-project-activity-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Insufficient Balance, Failed to create sub activity the request amount is "+ response['total_budget'] +" the remain amount is "+ response['remainAmount'],
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            } else {
                                $('#add-project-activity-modal').modal('hide');
                                swal({
                                    title: "Unauthorized!",
                                    text: "You are not authorized",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response) {
                            console.error(response);
                        }
                    });
                } else {
                    return false;
                }
            });

            //Project Activity Approver
            function approvedProjectActivity(projStageActivityId) {
                $('#view-activity-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');
                swal({
                title: "Are you sure?",
                text: "The activity will be approved !",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#0275d8",
                confirmButtonText: "Yes, Approved !",
                cancelButtonText: "No, cancel !",
                inputPlaceholder: "Reason for approved",
                closeOnConfirm: false,
                closeOnCancel: true
                },
                function(comment){
                    if (comment == "" || comment == null) {
                        swal.showInputError("You need to provide a reason for approve");
                        return false;
                    }else if (comment.length > 80) {
                        swal.showInputError("You must not exeed 80 character");
                        return false;
                    }else{
                        $.ajax({
                            url: "{{ route('approvedProjectActivity') }}",
                            type: "POST",
                            dataType: "html",
                            data: {projStageActivityId: projStageActivityId, comment:comment,_token},
                            success: function(response){
                                if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Approved !",
                                        text: "The project activity has been approved successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            // window.location.href= response['route'];
                                            location.reload();
                                        }
                                    });
                                }else if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Approved !",
                                        text: "The project activity has been approved successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            // window.location.href= response['route'];
                                            location.reload();
                                        }
                                    });
                                }
                                else if(response === '{"statusCode":408}') {
                                    $('#add-project-activity-modal').modal('hide');
                                    swal({
                                        title: "Error!",
                                        text: "No signature found, Please upload your signature",
                                        type: "error"
                                    }, function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                    });
                                }
                                else
                                {
                                    swal("Error", "Unauthorized, Failed to approve the project sub activity", "error");

                                }
                            },
                            error: function(response) {
                            }
                        });
                    }
                })
            }

            //Activity Denying
            function deniedMainProjectActivity(projStageActivityId) {
                $('#view-activity-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');
                swal({
                title: "Are you sure?",
                text: "The activity will be blocked !",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, Delete !",
                cancelButtonText: "No, cancel !",
                inputPlaceholder: "Reason for denying",
                closeOnConfirm: false,
                closeOnCancel: true
                },
                function(comment){
                    if (comment == "" || comment == null) {
                        swal.showInputError("You need to provide a reason for denying");
                        return false;
                    }else if (comment.length > 80) {
                        swal.showInputError("You must not exeed 80 character");
                        return false;
                    }else{
                        $.ajax({
                            url: "{{ route('deniedMainProjectActivity') }}",
                            type: "POST",
                            dataType: "html",
                            data: {projStageActivityId: projStageActivityId, comment:comment,_token},
                            success: function(response){
                                if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Blocked !",
                                        text: "The project activity has been blocked successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                    });
                                }else if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Denied !",
                                        text: "The project activity has been denied successfully.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            // window.location.href= response['route'];
                                            location.reload();
                                        }
                                    });
                                }
                                else
                                {
                                    swal("Error", "Failed to deny the project activity", "error");
                                }
                            },
                            error: function(response) {
                            }
                        });
                    }
                })
            }

            //Activity Denying
            function deniedProjectActivity(projStageActivityId) {
                $('#view-activity-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');
                swal({
                title: "Are you sure?",
                text: "The activity will be denied !",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, Deny !",
                cancelButtonText: "No, cancel !",
                inputPlaceholder: "Reason for denying",
                closeOnConfirm: false,
                closeOnCancel: true
                },
                function(comment){
                    if (comment == "" || comment == null) {
                        swal.showInputError("You need to provide a reason for denying");
                        return false;
                    }else if (comment.length > 80) {
                        swal.showInputError("You must not exeed 80 character");
                        return false;
                    }else{
                        $.ajax({
                            url: "{{ route('deniedProjectActivity') }}",
                            type: "POST",
                            dataType: "html",
                            data: {projStageActivityId: projStageActivityId, comment:comment,_token},
                            success: function(response){
                                if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Denied !",
                                        text: "The project activity has been denied successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                    });
                                }else if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Denied !",
                                        text: "The project activity has been denied successfully.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            // window.location.href= response['route'];
                                            location.reload();
                                        }
                                    });
                                }
                                else
                                {
                                    swal("Error", "Failed to deny the project activity", "error");
                                }
                            },
                            error: function(response) {
                            }
                        });
                    }
                })
            }

            //Complete Project Activity
            function completeProjectActivity(projStageActivityId) {
                $('#view-activity-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');

                swal({
                    title: "Are you sure?",
                    text: "You want to upload Activity report !",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#0275d8",
                    confirmButtonText: "Yes, am sure !",
                    cancelButtonText: "No, cancel!",
                    closeOnConfirm: false,
                    closeOnCancel: true
                },
                function(isConfirm) {
                    if (isConfirm) {
                        swal({
                            title: "Upload Activity Report File",
                            text: "Please select a PDF file:",
                            type: "input",
                            inputType: "file",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            inputPlaceholder: "Upload PDF file"
                        }, function() {
                            const fileInput = document.querySelector('.sweet-alert input[type="file"]');
                            const selectedFile = fileInput ? fileInput.files[0] : null;

                            if (!selectedFile) {
                                swal.showInputError("You need to upload a file.");
                                return false;
                            } else if (selectedFile.type !== "application/pdf") {
                                swal.showInputError("Invalid extension. Please upload a PDF file.");
                                return false;
                            } else {
                                let formData = new FormData();
                                formData.append('projStageActivityId', projStageActivityId);
                                formData.append('file', selectedFile);
                                formData.append('_token', _token);

                                $.ajax({
                                    url: "{{ route('completeProjectActivity') }}",
                                    type: "POST",
                                    data: formData,
                                    processData: false,
                                    contentType: false,
                                    success: function(response) {
                                        console.log(response);
                                        if (response['statusCode'] === 201) {
                                            swal({
                                                title: "Good job !",
                                                text: "Activity report uploaded successfully !",
                                                type: "success"
                                            }, function() {
                                                location.reload();
                                            });
                                        }else if(response['statusCode'] === 400) {
                                            swal("Error", "Invalid Activity id, Failed to close the project activity", "error");
                                        
                                        }else if(response['statusCode'] === 404) {
                                            swal("Error", "Activity report file not present", "error");
                                        }
                                        else if(response['statusCode'] === 500) {
                                            swal("Error", "Internal server error, Failed to close the project activity", "error");
                                        }else{
                                            swal("Unauthorized", "You are not Authorized", "error");
                                        }
                                        
                                    },
                                    error: function() {
                                        swal("Error", "Failed to close the project activity", "error");
                                    }
                                });
                            }
                        });
                    }
                });
            }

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
                const status = parts[1]?.trim(); // Trim to remove any unwanted spaces
                let url = null;

                // Determine the correct route based on the status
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
                                                    // temp+="<th>Unit Cost</th>";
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
                                                            var displayedItemCombinations = []; // To store unique combinations of item_name and item_cost

                                                            // Ensure response[2] exists and contains data
                                                            if (response[2] && Object.keys(response[2]).length > 0) {
                                                                Object.values(response[2]).forEach(function (entry) {

                                                                    if (entry.itemNameCost && Array.isArray(entry.itemNameCost)) {
                                                                        entry.itemNameCost.forEach(function (item) {
                                                                            if (item.proj_stage_activity_id !== response[0][prop]['proj_stage_activity_id']) {
                                                                                return; // Skip if IDs don't match
                                                                            }

                                                                            var itemCombination = item.item_name + '-' + item.item_cost;

                                                                            // Check if this combination has already been added
                                                                            if (!displayedItemCombinations.includes(itemCombination)) {
                                                                                items += item.item_name + ', ';
                                                                                itemCosts += Number(item.item_cost).toLocaleString() + ' ' + response[0][prop]['unit'] + ', ';
                                                                                // Add the combination to the list of displayed items
                                                                                displayedItemCombinations.push(itemCombination);
                                                                            }
                                                                        });
                                                                    }
                                                                });

                                                                // Remove the trailing commas
                                                                items = items.slice(0, -2);
                                                                itemCosts = itemCosts.slice(0, -2);
                                                            }

                                                            // Append data to the table
                                                            temp += "<td>" + items + "</td>";
                                                            temp += "<td>" + itemCosts + "</td>";

                                                            // temp += "<td>" + Number(response[0][prop]['unit_cost']).toLocaleString() + " "+ response[0][prop]['unit'] + "</td>";
                                                            temp += "<td>" + Number(response[0][prop]['participant']).toLocaleString() +"</td>";
                                                            temp += "<td>" + Number(response[0][prop]['number_day']).toLocaleString() + "</td>"; 
                                                            temp += "<td>" + Number(response[0][prop]['total_budget']).toLocaleString() + " "+ response[0][prop]['unit'] + "</td>";

                                                            // Initialize variables
                                                            var comments = ''; // Stores the final formatted comments
                                                            var displayedCommentCombination = []; // Tracks unique activity_comment-title combinations

                                                            // Ensure response[4] exists and contains data
                                                            if (response[4] && Object.keys(response[4]).length > 0) {
                                                                Object.values(response[4]).forEach(function (entry) {
                                                                    if (entry.activityComment && Array.isArray(entry.activityComment)) {
                                                                        entry.activityComment.forEach(function (item) {
                                                                            // Ensure the proj_stage_activity_id matches
                                                                            if (item.proj_stage_activity_id !== response[0][prop]['proj_stage_activity_id']) {
                                                                                return; // Skip if IDs don't match
                                                                            }

                                                                            var commentCombination = item.activity_comment + ' - ' + item.title;

                                                                            // Avoid duplicates
                                                                            if (!displayedCommentCombination.includes(commentCombination)) {
                                                                                displayedCommentCombination.push(commentCombination);
                                                                            }
                                                                        });
                                                                    }
                                                                });

                                                                // Join all unique comment combinations with commas
                                                                comments = displayedCommentCombination.length > 0 ? displayedCommentCombination.join(', ') : '-';
                                                            }

                                                            // Append the formatted comments to the table row
                                                            temp += "<td>" + comments + "</td>";

                                                            temp += "<td>" + response[0][prop]['status'] + "</td>";
                                                            temp += "<td>" + response[0][prop]['first_name'] + " " + response[0][prop]['last_name'] + "</td>";
                                                            temp += "<td>";
                                                                if (response[0][prop]['request_file'] && response[0][prop]['sub_activity_comment_upload_type_id'] === 16) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['request_file']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Request Document\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['payment_receipt'] && response[0][prop]['used_activity_item_upload_type_id'] === 17) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['payment_receipt']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Payment Receipt\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['activty_report'] && response[0][prop]['upload_type_id'] === 11) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['activty_report']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Financial Report\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['file_name'] && response[0][prop]['project_attachment_upload_type_id'] === 18) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['activty_report']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Narrative Report\">";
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
                                                                            temp += "<button type=\"button\" onclick=\"completeProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-primary waves-effect waves-light float-end\" title=\"Upload Financial Report\">";
                                                                                temp += "<i class=\"fa fa-upload\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else if(response[0][prop]['status'] === 'ACTIVITY_REPORT_UPLOADED' && userID === response[0][prop]['created_by']){
                                                                            temp += "<button type=\"button\" onclick=\"completeProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-info waves-effect waves-light float-end\" title=\"Upload Narrative Report\">";
                                                                                temp += "<i class=\"fa fa-upload\"></i>";
                                                                            temp += "</button>";
                                                                        }

                                                                        if(response[0][prop]['is_published'] === false && userID === response[0][prop]['created_by'])
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"editProjectSubActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"projectEditSubActivity\" class=\"btn btn-info waves-effect waves-light \" data-bs-toggle=\"modal\" data-bs-target=\"#edit-project-activity-modal\" title=\"Edit Request\">";
                                                                            temp += "<i class=\"mdi mdi-pencil\"></i>";
                                                                            temp += "</button>";

                                                                            temp += "<button type=\"button\" onclick=\"publishProjectSubActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-primary waves-effect waves-light \" title=\"Published Activity\">";
                                                                            temp += "<i class=\"fa fa-check\"></i>";
                                                                            temp += "</button>";

                                                                            temp += "<button type=\"button\" onclick=\"deleteProjectSubActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Delete Activity\">";
                                                                            temp += "<i class=\"fa fa-trash\"></i>";
                                                                            temp += "</button>";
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
                                                            var displayedItemCombinations = []; // To store unique combinations of item_name and item_cost

                                                            // Ensure response[2] exists and contains data
                                                            if (response[2] && Object.keys(response[2]).length > 0) {
                                                                Object.values(response[2]).forEach(function (entry) {
                                                                    
                                                                    if (entry.itemNameCost && Array.isArray(entry.itemNameCost)) {
                                                                        entry.itemNameCost.forEach(function (item) {
                                                                            if (item.proj_stage_activity_id !== response[0][prop]['proj_stage_activity_id']) {
                                                                                return; // Skip if IDs don't match
                                                                            }

                                                                            var itemCombination = item.item_name + '-' + item.item_cost;

                                                                            // Check if this combination has already been added
                                                                            if (!displayedItemCombinations.includes(itemCombination)) {
                                                                                items += item.item_name + ', ';
                                                                                itemCosts += Number(item.item_cost).toLocaleString() + ' ' + response[0][prop]['unit'] + ', ';
                                                                                // Add the combination to the list of displayed items
                                                                                displayedItemCombinations.push(itemCombination);
                                                                            }
                                                                        });
                                                                    }
                                                                });

                                                                // Remove the trailing commas
                                                                items = items.slice(0, -2);
                                                                itemCosts = itemCosts.slice(0, -2);
                                                            }

                                                            // Append data to the table
                                                            temp += "<td>" + items + "</td>";
                                                            temp += "<td>" + itemCosts + "</td>";

                                                            // temp += "<td>" + Number(response[0][prop]['unit_cost']).toLocaleString() + " "+ response[0][prop]['unit'] + "</td>";
                                                            temp += "<td>" + Number(response[0][prop]['participant']).toLocaleString() +"</td>";
                                                            temp += "<td>" + Number(response[0][prop]['number_day']).toLocaleString() + "</td>"; 
                                                            temp += "<td>" + Number(response[0][prop]['total_budget']).toLocaleString() + " "+ response[0][prop]['unit'] + "</td>";

                                                            // Initialize variables
                                                            var comments = ''; // Stores the final formatted comments
                                                            var displayedCommentCombination = []; // Tracks unique activity_comment-title combinations

                                                            // Ensure response[4] exists and contains data
                                                            if (response[4] && Object.keys(response[4]).length > 0) {
                                                                Object.values(response[4]).forEach(function (entry) {
                                                                    if (entry.activityComment && Array.isArray(entry.activityComment)) {
                                                                        entry.activityComment.forEach(function (item) {
                                                                            // Ensure the proj_stage_activity_id matches
                                                                            if (item.proj_stage_activity_id !== response[0][prop]['proj_stage_activity_id']) {
                                                                                return; // Skip if IDs don't match
                                                                            }

                                                                            var commentCombination = item.activity_comment + ' - ' + item.title;

                                                                            // Avoid duplicates
                                                                            if (!displayedCommentCombination.includes(commentCombination)) {
                                                                                displayedCommentCombination.push(commentCombination);
                                                                            }
                                                                        });
                                                                    }
                                                                });

                                                                // Join all unique comment combinations with commas
                                                                comments = displayedCommentCombination.length > 0 ? displayedCommentCombination.join(', ') : '-';
                                                            }

                                                            // Append the formatted comments to the table row
                                                            temp += "<td>" + comments + "</td>";

                                                            temp += "<td>" + response[0][prop]['status'] + "</td>";
                                                            temp += "<td>" + response[0][prop]['first_name'] + " " + response[0][prop]['last_name'] + "</td>";
                                                            temp += "<td>";
                                                                if (response[0][prop]['request_file'] && response[0][prop]['sub_activity_comment_upload_type_id'] === 16) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['request_file']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Request Document\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['payment_receipt'] && response[0][prop]['used_activity_item_upload_type_id'] === 17) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['payment_receipt']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Payment Receipt\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['activty_report'] && response[0][prop]['upload_type_id'] === 11) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['activty_report']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Financial Report\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['file_name'] && response[0][prop]['project_attachment_upload_type_id'] === 18) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['activty_report']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Narrative Report\">";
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
                                                                            temp += "<button type=\"button\" onclick=\"approvedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-success waves-effect waves-light\" title=\"Approve Activity\">";
                                                                                temp += "<i class=\"mdi mdi-check-circle-outline\"></i>";
                                                                            temp += "</button>";
                                                                        
                                                                            temp += "<button type=\"button\" onclick=\"deniedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Deny Activity\">";
                                                                                temp += "<i class=\"fa fa-ban\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && response[0][prop]['permision_name'] === 'Project Manager' && canHeadOfDepartment)
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"approvedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-success waves-effect waves-light\" title=\"Approve Activity\">";
                                                                                temp += "<i class=\"mdi mdi-check-circle-outline\"></i>";
                                                                            temp += "</button>";
                                                                        
                                                                            temp += "<button type=\"button\" onclick=\"deniedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Deny Activity\">";
                                                                                temp += "<i class=\"fa fa-ban\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && (response[0][prop]['permision_name']=== 'Head of Department' || response[0][prop]['permision_name']=== 'Project Manager') && canAccountantOfficer)
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"approvedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-success waves-effect waves-light\" title=\"Approve Activity\">";
                                                                                temp += "<i class=\"mdi mdi-check-circle-outline\"></i>";
                                                                            temp += "</button>";
                                                                        
                                                                            temp += "<button type=\"button\" onclick=\"deniedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Deny Activity\">";
                                                                                temp += "<i class=\"fa fa-ban\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && response[0][prop]['permision_name'] === 'Accountant Officer' && canChiefAccountant)
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"approvedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-success waves-effect waves-light\" title=\"Approve Activity\">";
                                                                                temp += "<i class=\"mdi mdi-check-circle-outline\"></i>";
                                                                            temp += "</button>";
                                                                        
                                                                            temp += "<button type=\"button\" onclick=\"deniedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Deny Activity\">";
                                                                                temp += "<i class=\"fa fa-ban\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && (response[0][prop]['permision_name'] === 'Chief Accountant' || response[0][prop]['permision_name'] === 'Accountant Officer') && canMEOfficer)
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"approvedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-success waves-effect waves-light\" title=\"Approve Activity\">";
                                                                                temp += "<i class=\"mdi mdi-check-circle-outline\"></i>";
                                                                            temp += "</button>";
                                                                        
                                                                            temp += "<button type=\"button\" onclick=\"deniedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Deny Activity\">";
                                                                                temp += "<i class=\"fa fa-ban\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && (response[0][prop]['permision_name'] === 'M&E Officer' || response[0][prop]['permision_name'] === 'Chief Accountant') && canDirector )
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"approvedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-success waves-effect waves-light\" title=\"Approve Activity\">";
                                                                                temp += "<i class=\"mdi mdi-check-circle-outline\"></i>";
                                                                            temp += "</button>";
                                                                        
                                                                            temp += "<button type=\"button\" onclick=\"deniedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Deny Activity\">";
                                                                                temp += "<i class=\"fa fa-ban\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else{

                                                                        }
                                                                    }
                                                                    if( response[0][prop]['status'] == 'APPROVED_BY_DIRECTOR' && (canChiefAccountant || canAccountantOfficer))
                                                                    {
                                                                        temp += "<button type=\"button\" onclick=\"paymentApproveForm('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"projectEditSubActivity\" class=\"btn btn-info waves-effect waves-light \" data-bs-toggle=\"modal\" data-bs-target=\"#add-payment-modal\" title=\"Approve Payment Request\">";
                                                                            temp += "<i class=\"fa fa-dollar-sign\"></i>";
                                                                            temp += "</button>";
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

            //View staff and sub Activity form
            function viewStaffSubActivityFunction(projStageActivityId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                let url = "/getStaffSubActivity/" + projStageActivityId;

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) 
                    {
                        if (!response || response.length < 3) {
                            console.error("Unexpected response format:", response);
                            return;
                        }

                        var temp = '';

                        if (response[0] && response[0]['statusCode'] === 200) {
                            let activityData = response[1]; // Activity details
                            let staffList = response[2]['projectActivityStaffs']; // Check if it's an array inside an array

                            if (Array.isArray(staffList) && Array.isArray(staffList[0])) {
                                staffList = staffList[0]; // Unwrap nested array
                            }

                            temp += "<div class=\"modal-body\">";
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                            temp += "<strong>Make Sure All Information Are Correct Before Submitting The Form</strong>";
                            temp += "</div>";
                            temp += "</div><hr>";

                            temp += "<form role=\"form\" id=\"assignStaffActivityForm\" enctype=\"multipart/form-data\" method=\"POST\" action=\"\">";
                            temp += "<h4>Project Activity Details</h4>";
                            temp += "<div class=\"row\">";

                            // Activity Name
                            temp += "<div class=\"col-6\">";
                            temp +="<input type=\"hidden\" name=\"proj_stage_activity_id\" id=\"projectId\" value=\""+activityData['proj_stage_activity_id']+"\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"activity_name\" class=\"form-label\">Activity Name <strong style=\"color:red;\">*</strong></label>";
                            temp += "<input type=\"text\" name=\"activity_name\" class=\"form-control\" id=\"mainActivityName\" value=\"" + activityData['activity_name']+ "\" readonly>";
                            temp += "<div class=\"error\" id=\"mainActivityNameErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";

                            // Total Budget
                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"total_budget\" class=\"form-label\">Total Budget <strong style=\"color:red;\">*</strong></label>";
                            temp += "<input type=\"text\" name=\"total_budget\" class=\"form-control\" id=\"totalBudget\" value=\"" + activityData['total_budget']+ "\" readonly>";
                            temp += "<div class=\"error\" id=\"totalBudgetErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp += "</div>"; // Close row

                            // Staff Checkbox List
                            temp += "<div class=\"row mb-3\" id=\"bindEditActivityItem\">";
                            if (Array.isArray(staffList)) {
                                for (let i = 0; i < staffList.length; i++) {
                                    let value1 = staffList[i]; // First item
                                    let value2 = staffList[i + 1]; // Next item

                                    temp += "<div class=\"row mb-3\">";

                                    // First Staff
                                    if (value1) {
                                        let isChecked1 = value1['proj_stage_activity_id'] ? "checked" : ""; // Check if not null
                                        temp += "<div class=\"col-md-2\">";
                                        temp += "<input type=\"checkbox\" name=\"selected_staff_id[]\" value=\"" + value1['user_id']+ "\" class=\"selected_staff_id\" " + isChecked1 + ">";
                                        temp += " " + value1['first_name'] + " " + (value1['middle_name'] ? value1['middle_name'].charAt(0).toUpperCase() + "." : "") + " " + value1['last_name'];
                                        temp += "</div>";
                                        temp += "<div class=\"col-md-6\"></div>";
                                    }

                                    // Second Staff (if exists)
                                    if (value2) {
                                        let isChecked2 = value2['proj_stage_activity_id'] ? "checked" : ""; // Check if not null
                                        temp += "<div class=\"col-md-2\">";
                                        temp += "<input type=\"checkbox\" name=\"selected_staff_id[]\" value=\"" + value2['user_id']+ "\" class=\"selected_staff_id\" " + isChecked2 + ">";
                                        temp += " " + value2['first_name'] + " " + (value2['middle_name'] ? value2['middle_name'].charAt(0).toUpperCase() + "." : "") + " " + value2['last_name'];
                                        temp += "</div>";
                                        temp += "<div class=\"col-md-6\"></div>";

                                        // Skip next item since we already processed it
                                        i++;
                                    } else {
                                        temp += "<div class=\"col-md-6\"></div>";
                                    }

                                    temp += "</div>"; // Close row
                                }
                            }

                            temp += "</div>"; // Close bindEditActivityItem
                            temp += "<div class=\"error\" id=\"selectStaffErr\" style=\"color:red;\"></div>";

                            temp += "<div class=\"text-end\">";
                            temp += "<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\">";
                            temp += "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                            temp += "<button class=\"ladda-button btn btn-success btn-md\" id=\"addStaffActivittySubmit\" type=\"submit\" data-style=\"expand-right\">";
                            temp += "<i class=\"fa fa-check-circle\"></i> Assign Staff</button> &nbsp; &nbsp;";

                            temp += "<button class=\"ladda-button btn btn-danger btn-md\" id=\"removeStaffActivittySubmit\" type=\"submit\" data-style=\"expand-left\">";
                            temp += "<i class=\"fa fa-ban\"></i> Remove Staff</button>";
                            temp += "</div>";

                            temp += "</form>";
                            temp += "</div>"; // Close modal-body

                            $("div#bindStaffModatData").html(temp);
                        }
                        else if(response[0] && response[0]['statusCode'] === 404){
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
                            $("div#bindStaffModatData").html(temp);

                        
                        } else {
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
                            $("div#bindStaffModatData").html(temp);
                        }
                    },
                    error: function(response) {
                        console.error("Error fetching data:", response);
                    }
                });
            }

            // add staff to activity validation
            $(document).on('click', '#addStaffActivittySubmit', function(e){
                e.preventDefault();

                flag1 = true;

                let errorMessage = "";
                if ($('input[name="selected_staff_id[]"]:checked').length === 0) {
                    flag1 = false;
                    errorMessage += "Please select at least one staff member.\n";
                }

                if (!flag1) {
                    printError("selectStaffErr", errorMessage);
                }

                if(flag1) {
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    let formData = new FormData($('#assignStaffActivityForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/addStaffToActivitty",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response){
                            if(response['statusCode'] === 201) {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Good job!",
                                    text: "Staff assigned to the activity successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            
                            } 
                            else if(response['statusCode'] === 404) {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Activity id not found , Failed to assign staff to activity",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 500) {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Internal Server Error, Failed to assign staff to activity "+ response['message'],
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Unauthorized!",
                                    text: "You are not authorized",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response) {
                            console.error(response);
                        }
                    });
                } else {
                    return false;
                }
            });

            // remove staff to activity validation
            $(document).on('click', '#removeStaffActivittySubmit', function(e){
                e.preventDefault();

                flag1 = true;

                let errorMessage = "";
                if ($('input[name="selected_staff_id[]"]:checked').length === 0) {
                    flag1 = false;
                    errorMessage += "Please select at least one staff member.\n";
                }

                if (!flag1) {
                    printError("selectStaffErr", errorMessage);
                }

                if(flag1) {
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    let formData = new FormData($('#assignStaffActivityForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/removeStaffToActivitty",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response){
                            if(response['statusCode'] === 201) {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Good job!",
                                    text: "Staff removed to the activity successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 404) {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Activity id not found , Failed to remove staff to activity",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 500) {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Internal Server Error, Failed to remove staff to activity "+ response['message'],
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Unauthorized!",
                                    text: "You are not authorized",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response) {
                            console.error(response);
                        }
                    });
                } else {
                    return false;
                }
            });

            //close and refresh Activity 
            $(document).on('click', '#closedModal', function(e){
                location.reload();
            });

            //Approve payment Form 
            function paymentApproveForm(projStageActivityId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                let url = "{{ route('getPaymentMethod', ':id') }}";
                let urls = url.replace(':id', projStageActivityId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        console.log("Full Response:", response); 

                        if (response[0]['statusCode'] === 200) {
                            let temp = "<div class=\"modal-body\">";
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                            temp += "<strong>Make Sure All Information Are Correct Before Submitting The Form</strong>";
                            temp += "<strong id=\"errorBackMsgs\"></strong>";
                            temp += "</div>";
                            temp += "</div><hr>";

                            temp += "<form role=\"form\" id=\"approvePaymentForm\" enctype=\"multipart/form-data\" method=\"POST\">";
                            temp += "<h4> Project Sub Activity Details</h4>";
                            temp += "<div class=\"row\">";

                            temp +="<input type=\"hidden\" name=\"proj_stage_activity_id\" id=\"projectId\" value=\""+response[1]['proj_stage_activity_id']+"\">";

                            temp += "<div class=\"col-4\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"activity_name\" class=\"form-label\">Activity Name <strong style=\"color:red;\">*</strong></label>";
                            temp += "<input type=\"text\" name=\"activity_name\" value=\""+response[1]['activity_name']+"\" class=\"form-control\" id=\"editActivityName\" placeholder=\"Enter Activity Name\" readonly>";
                            temp += "<div class=\"error\" id=\"editActivityNameErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"col-4\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"activity_name\" class=\"form-label\">Activity Budget <strong style=\"color:red;\">*</strong></label>";
                            temp += "<input type=\"text\" name=\"activity_name\" value=\""+Number(response[1]['total_budget']).toLocaleString()+"\" class=\"form-control\" id=\"editActivityName\" placeholder=\"Enter Activity Name\" readonly>";
                            temp += "<div class=\"error\" id=\"editActivityNameErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"col-4\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"activity_name\" class=\"form-label\">Activity Status <strong style=\"color:red;\">*</strong></label>";
                            temp += "<input type=\"text\" name=\"activity_name\" value=\""+response[1]['status']+"\" class=\"form-control\" id=\"editActivityName\" placeholder=\"Enter Activity Name\" readonly>";
                            temp += "<div class=\"error\" id=\"editActivityNameErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"row\">";

                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"selectStage\" class=\"form-label\">Select Payment Method<strong style=\"color:red;\">*</strong></label>";
                            temp += "<select name=\"payment_type_id\" id=\"selectPaymentType\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                            temp +="<option value=\"\" selected disabled >Select Payment Method</option>";
                                $.each(response[2], function(prop, value) {
                                    temp +="<option value=\""+response[2][prop]['payment_type_id']+"\">"+response[2][prop]['payment_type_name']+"</option>";
                                    
                                });
                            temp +="</select>";
                            temp += "<div class=\"error\" id=\"selectPaymentTypeErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"file\" class=\"form-label\">Request Document <strong style=\"color:red;\">*</strong></label>";
                            temp += "<input type=\"file\" name=\"file\" class=\"form-control\" id=\"paymentDocument\">";
                            temp += "<div class=\"error\" id=\"paymentDocumentErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp += "</div>";

                            temp += "<div class=\"text-end\">";
                            temp += "<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\">";
                            temp += "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> ";
                            temp += "<button class=\"ladda-button btn btn-success btn-md\" id=\"paymentApproveFormSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\">";
                            temp += "<i class=\"fa fa-check-circle\"></i> Save Data</button>";
                            temp += "</div>";

                            temp += "</form>";
                            temp += "</div>";

                            $("div#bindApprovedPaymentModatData").html(temp);
                            $(".select2").select2({
                                minimumResultsForSearch: 0,
                                dropdownParent: $('#add-payment-modal') // replace with your modal ID
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", xhr.responseText);
                    }
                });
            }

            //edit project sub Activity 
            function editProjectSubActivity(projStageActivityId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                let url = "{{ route('getEditProjectSubActivity', ':id') }}";
                let urls = url.replace(':id', projStageActivityId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        console.log("Full Response:", response); 

                        if (response[0]['statusCode'] === 200) {
                            let temp = "<div class=\"modal-body\">";
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                            temp += "<strong>Make Sure All Information Are Correct Before Submitting The Form</strong>";
                            temp += "<strong id=\"errorBackMsgs\"></strong>";
                            temp += "</div>";
                            temp += "</div><hr>";

                            temp += "<form role=\"form\" id=\"editProjectActivityForm\" enctype=\"multipart/form-data\" method=\"POST\">";
                            temp += "<h4> Project Sub Activity Details</h4>";
                            temp += "<div class=\"row\">";

                            temp +="<input type=\"hidden\" name=\"proj_stage_activity_id\" id=\"projectId\" value=\""+response[1]['proj_stage_activity_id']+"\">";

                            temp += "<div class=\"col-4\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"activity_name\" class=\"form-label\">Activity Name <strong style=\"color:red;\">*</strong></label>";
                            temp += "<input type=\"text\" name=\"activity_name\" value=\""+response[1]['activity_name']+"\" class=\"form-control\" id=\"editActivityName\" placeholder=\"Enter Activity Name\">";
                            temp += "<div class=\"error\" id=\"editActivityNameErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"col-4\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"selectStage\" class=\"form-label\">Select Stage<strong style=\"color:red;\">*</strong></label>";
                            temp += "<select name=\"stage_id\" id=\"editSelectStage\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                temp +="<option value=\""+response[1]['stage_id']+"\">"+response[1]['stage_name']+"</option>";
                                $.each(response[2], function(prop, value) {
                                    if(response[2][prop]['stage_id'] !== response[1]['stage_id']){
                                        temp +="<option value=\""+response[2][prop]['stage_id']+"\">"+response[2][prop]['stage_name']+"</option>";
                                    }
                                });
                            temp +="</select>";
                            temp += "<div class=\"error\" id=\"editSelectStageErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"col-4\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"status_id\" class=\"form-label\">Select Status<strong style=\"color:red;\">*</strong></label>";
                            temp += "<select name=\"status_id\" id=\"editSelectStatus\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                            temp +="<option value=\""+response[1]['stage_id']+"\">"+response[1]['stage_name']+"</option>";
                                $.each(response[3], function(prop, value) {
                                    if(response[3][prop]['stage_id'] !== response[1]['stage_id']){
                                        temp +="<option value=\""+response[3][prop]['status_id']+"\">"+ response[3][prop]['status_name'] +"</option>";
                                    }
                                });
                            temp +="</select>";
                            temp += "<div class=\"error\" id=\"editSelectStatusErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"row\">";

                            temp += "<div class=\"col-4\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"participant\" class=\"form-label\">Number of Participants<strong style=\"color:red;\">*</strong></label>";
                            temp += "<input type=\"number\" name=\"participant\" value=\""+response[1]['participant']+"\" class=\"form-control\" id=\"editParticipant\" placeholder=\"Enter Number of Participants\">";
                            temp += "<div class=\"error\" id=\"editParticipantErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"col-4\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"number_day\" class=\"form-label\">Number of Days <strong style=\"color:red;\">*</strong></label>";
                            temp += "<input type=\"number\" name=\"number_day\" value=\""+response[1]['number_day']+"\"  class=\"form-control\" id=\"editNumberDay\" placeholder=\"Enter Number of Days\">";
                            temp += "<div class=\"error\" id=\"editNumberDayErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"col-4\">";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"file\" class=\"form-label\">Request Document <strong style=\"color:red;\">*</strong></label>";
                            temp += "<input type=\"file\" name=\"file\" class=\"form-control\" id=\"editRequestDocument\">";
                            temp += "<div class=\"error\" id=\"editRequestDocumentErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp += "</div>";

                            temp += "<div class=\"row mb-3\" id=\"bindEditActivityItem\">";
                                // Initialize selected_items as an array to store the selected item IDs
                                var selected_items = [];

                                // Make sure that response[4] is an array and contains items
                                if (Array.isArray(response[4])) {
                                    for (let i = 0; i < response[4].length; i++) {
                                        let value1 = response[4][i];  // Current item
                                        let value2 = response[4][i + 1]; // Next item (if available)

                                        if (value1) {
                                            temp += "<div class=\"row mb-3\">";
                                            
                                            // First Block (Current Item)
                                            temp += "<div class=\"col-lg-2\"> <input type=\"checkbox\"  name=\"selected_items[]\" value=\"" + value1['item_id']+ "\" class=\"edit_selected_item\" checked>  " + value1['item_name'] + "</div>";
                                            temp += "<div class=\"col-lg-4\">";
                                            temp += "<input class=\"form-control\" value=\""+ value1['item_cost']+"\" name=\"final_" + value1['item_id']+ "\" type=\"number\" autocomplete=\"off\" placeholder=\"No of " + value1['item_name']+ "\">";
                                            temp += "</div>";

                                            // Second Block (Next Item if available)
                                            if (value2) {
                                                temp += "<div class=\"col-lg-2\"> <input type=\"checkbox\"  name=\"selected_items[]\" value=\"" + value2['item_id']+ "\" class=\"edit_selected_item\" checked>  " + value2['item_name'] + "</div>";
                                                temp += "<div class=\"col-lg-4\">";
                                                temp += "<input class=\"form-control\" value=\""+ value2['item_cost']+"\" name=\"final_" + value2['item_id']+ "\" type=\"number\" autocomplete=\"off\" placeholder=\"No of " + value2['item_name']+ "\">";
                                                temp += "</div>";
                                            } else {
                                                // If no next item exists, leave it empty
                                                temp += "<div class=\"col-lg-2\">  </div>";
                                                temp += "<div class=\"col-lg-4\">  </div>";
                                            }

                                            temp += "</div>"; // Close row
                                        }

                                        // Increase index by 1 since we used two items per row
                                        i++;  
                                    }
                                }
                            temp += "</div>";
                            temp += "<div class=\"error\" id=\"editSelectItemErr\" style=\"color:red;\"></div>";

                            temp += "<div class=\"text-end\">";
                            temp += "<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\">";
                            temp += "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> ";
                            temp += "<button class=\"ladda-button btn btn-success btn-md\" id=\"editProjectActivittySubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\">";
                            temp += "<i class=\"fa fa-check-circle\"></i> Save Data</button>";
                            temp += "</div>";

                            temp += "</form>";
                            temp += "</div>";

                            // Append the content into the modal or designated element
                            $("div#bindEditSubActivityModatData").html(temp);

                            $(".select2").select2({
                                minimumResultsForSearch: 0,
                                dropdownParent: $('#edit-project-activity-modal') // replace with your modal ID
                            });

                            $(".edit_selected_item").on('change', function() {
                                // Check all selected items
                                selected_items = [];
                                $(".edit_selected_item:checked").each(function() {
                                    selected_items.push($(this).val());
                                });

                                console.log(selected_items); // You can use this array to send it later via AJAX or form submission
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", xhr.responseText);
                    }
                });
            }

            $(document).on('click', '#editActivityName', function(e){
                printError("editActivityNameErr", "");
            });
            $(document).on('change', '#editSelectStage', function(e){
                printError("editSelectStageErr", "");
            });
            $(document).on('change', '#editSelectStatus', function(e){
                printError("editSelectStatusErr", "");
            });
            $(document).on('click', '#editParticipant', function(e){
                printError("editParticipantErr", "");
            });
            $(document).on('click', '#editNumberDay', function(e){
                printError("editNumberDayErr", "");
            });
            $(document).on('click', '#editRequestDocument', function(e){
                printError("editRequestDocumentErr", "");
            });
            $(document).on('click', '#editSelectItem', function(e){
                printError("editSelectItemErr", "");
            });

            // update sub activity validation
            $(document).on('click', '#editProjectActivittySubmit', function(e){
                e.preventDefault();

                var activityName = document.getElementById("editActivityName").value;
                var selectStage = document.getElementById("editSelectStage").value;
                var selectStatus = document.getElementById("editSelectStatus").value;
                var participant = document.getElementById("editParticipant").value;
                var numberDay = document.getElementById("editNumberDay").value;
                var requestDocument = document.getElementById("editRequestDocument").value;

                flag1 = true;
                flag2 = true;
                flag3 = true;
                flag4 = true;
                flag5 = true;
                flag6 = true;
                flag7 = true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexPdf = [".pdf", ".pdf"];

                requestDocumentPdf = requestDocument.substring(requestDocument.lastIndexOf('.'));

                if(activityName == "") {
                    printError("editActivityNameErr", "Please Enter Activity Name *");
                    flag1 = false;
                } else if(regex.test(activityName) === false) {
                    printError("editActivityNameErr", "Activity Name Does not Contain Numbers *");
                    flag1 = false;
                }
                else if(selectStage == "") {
                    printError("editSelectStageErr", "Please Select Stage *");
                    flag2 = false;
                }
                else if(selectStatus == "") {
                    printError("editSelectStatusErr", "Please Select Status *");
                    flag3 = false;
                }
                else if(participant == "") {
                    printError("editParticipantErr", "Please Enter Number of Participant *");
                    flag4 = false;
                }
                else if(numberDay == "") {
                    printError("editNumberDayErr", "Please Enter Number of Days *");
                    flag5 = false;
                }
                else if(requestDocumentPdf == "") {
                    printError("editRequestDocumentErr", "Please Upload Activity Request Document *");
                    flag7 = false;
                }
                else if(regexPdf.indexOf(requestDocumentPdf) < 0)
                {
                    printError("editRequestDocumentErr", "Invalid file extension, Pleease Upload pdf file *");
                    flag7 = false;
                }
                else{
                    let files = $('#editRequestDocument')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("editRequestDocumentErr", "Uploaded file exceed maximum size 1MB "); 
                            flag7 = false;
                        }
                    } 
                }

                // **New Validation for Checkbox & Input Fields**
                let errorMessage = "";
                $('input[name="selected_items[]"]:checked').each(function() {
                    let itemId = $(this).val();  
                    let inputField = $('input[name="final_' + itemId + '"]'); // Adjusted to check for final input field for selected items

                    if (inputField.val().trim() === '') {
                        flag6 = false;
                        errorMessage += `Please enter a value for ${$(this).parent().text().trim()}.\n`;
                    }
                });

                if (!flag6) {
                    printError("editSelectItemErr", errorMessage);
                }

                if(flag1 && flag2 && flag3 && flag4 && flag5 && flag6 && flag7) {
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    let formData = new FormData($('#editProjectActivityForm')[0]);
                    // alert(formData);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url:"{{ route('updateProjectSubActivity') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response){
                            if(response['statusCode'] === 201) {
                                $('#edit-project-activity-modal').modal('hide');
                                swal({
                                    title: "Good job!",
                                    text: "Project activity updated successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 404) {
                                $('#edit-project-activity-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Parent activity not found, Failed to create sub activity",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 405) {
                                $('#edit-project-activity-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "No assigned vendors found, Failed to create sub activity",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 406) {
                                $('#edit-project-activity-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Project request path not found, Failed to create sub activity",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 407) {
                                $('#edit-project-activity-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Activity request file not present, Failed to create sub activity",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 400) {
                                $('#edit-project-activity-modal').modal('hide');
                                console.log('total '+response['total_budget']);
                                console.log('remain '+response['remainAmount']);
                                console.log('used '+response['usedAmount']);
                                swal({
                                    title: "Error!",
                                    text: "Failed to update sub activity, "+ response['total_budget'],
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            } else {
                                $('#edit-project-activity-modal').modal('hide');
                                swal({
                                    title: "Unauthorized!",
                                    text: "You are not authorized",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response) {
                            $('#edit-project-activity-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Insufficient Balance, Failed to create sub activity the spend amount is "+ response['error'] +"the remain amount is "+ response['remainAmount'],
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                        }
                    });
                } else {
                    return false;
                }
            });

            $(document).on('change', '#selectPaymentType', function(e){
                printError("selectPaymentTypeErr", "");
            });
            $(document).on('click', '#paymentDocument', function(e){
                printError("paymentDocumentErr", "");
            });

            // approve sub activity validation
            $(document).on('click', '#paymentApproveFormSubmit', function(e){
                e.preventDefault();

                var selectPaymentType = document.getElementById("selectPaymentType").value;
                var requestDocument = document.getElementById("paymentDocument").value;

                flag1 = true;
                flag2 = true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexPdf = [".pdf", ".pdf"];

                requestDocumentPdf = requestDocument.substring(requestDocument.lastIndexOf('.'));

                if(selectPaymentType == "") {
                    printError("selectPaymentTypeErr", "Please Select Payment Method *");
                    flag1 = false;
                }
                else if(requestDocumentPdf == "") {
                    printError("paymentDocumentErr", "Please Upload Payment Receipt *");
                    flag2 = false;
                }
                else if(regexPdf.indexOf(requestDocumentPdf) < 0)
                {
                    printError("paymentDocumentErr", "Invalid file extension, Pleease Upload pdf file *");
                    flag2 = false;
                }

                if(flag1 && flag2) {
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    let formData = new FormData($('#approvePaymentForm')[0]);
                    // alert(formData);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url:"{{ route('storePaymentApproval') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response){
                            if(response['statusCode'] === 201) {
                                $('#add-payment-modal').modal('hide');
                                swal({
                                    title: "Good job!",
                                    text: "Activity payment approved successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 404) {
                                $('#add-payment-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Failed to approved sub activity payment",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 500) {
                                $('#add-payment-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Internal Server Error, Something went wrong",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            } else {
                                $('#add-payment-modal').modal('hide');
                                swal({
                                    title: "Unauthorized!",
                                    text: "You are not authorized",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response) {
                            $('#edit-project-activity-modal').modal('hide');
                            swal({
                                    title: "Error!",
                                    text: "Internal Server Error, Something went wrong",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                            });
                        }
                    });
                } else {
                    return false;
                }
            });

            // Published Activity
            function publishProjectSubActivity(projStageActivityId) {
                $('#view-activity-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');
                swal({
                title: "Are you sure?",
                text: "The activity will be published !",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#0275d8",
                confirmButtonText: "Yes, Published !",
                cancelButtonText: "No, cancel !",
                inputPlaceholder: "Reason for published",
                closeOnConfirm: false,
                closeOnCancel: true
                },
                function(comment){
                    if (comment == "" || comment == null) {
                        swal.showInputError("You need to provide a reason for denying");
                        return false;
                    }else if (comment.length > 80) {
                        swal.showInputError("You must not exeed 80 character");
                        return false;
                    }else{
                        $.ajax({
                            url: "{{ route('publishProjectSubActivity') }}",
                            type: "POST",
                            dataType: "html",
                            data: {projStageActivityId: projStageActivityId, comment:comment,_token},
                            success: function(response){
                                if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Published !",
                                        text: "The project activity has been published successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                    });
                                }else if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Published !",
                                        text: "The project activity has been published successfully.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            // window.location.href= response['route'];
                                            location.reload();
                                        }
                                    });
                                }
                                else
                                {
                                    swal("Error", "Failed to publish the project activity", "error");
                                }
                            },
                            error: function(response) {
                            }
                        });
                    }
                })
            }

            //Activity Denying
            function deleteProjectSubActivity(projStageActivityId) {
                $('#view-activity-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');
                swal({
                title: "Are you sure?",
                text: "The activity will be deleted !",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, Delete !",
                cancelButtonText: "No, cancel !",
                inputPlaceholder: "Reason for Delete",
                closeOnConfirm: false,
                closeOnCancel: true
                },
                function(comment){
                    if (comment == "" || comment == null) {
                        swal.showInputError("You need to provide a reason for denying");
                        return false;
                    }else if (comment.length > 80) {
                        swal.showInputError("You must not exeed 80 character");
                        return false;
                    }else{
                        $.ajax({
                            url: "{{ route('deleteProjectSubActivity') }}",
                            type: "POST",
                            dataType: "html",
                            data: {projStageActivityId: projStageActivityId, comment:comment,_token},
                            success: function(response){
                                if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Denied !",
                                        text: "The project activity has been deleted successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                    });
                                }else if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Denied !",
                                        text: "The project activity has been deleted successfully.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            // window.location.href= response['route'];
                                            location.reload();
                                        }
                                    });
                                }
                                else
                                {
                                    swal("Error", "Failed to deny the project activity", "error");
                                }
                            },
                            error: function(response) {
                            }
                        });
                    }
                })
            }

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
                                        temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[2][prop]['file_name']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\""+ response[2][prop]['upload_name']+"\">";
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

            //Reallocation budget form
            function reallocationBudgetFunction(projStageActivityId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                let url = "/getReallocationBudget/" + projStageActivityId;

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) 
                    {
                        var temp = '';

                        if (response[0] && response[0]['statusCode'] === 200) {
                            let activityData = response[1]; 
                            let projectList = response[2];

                            temp += "<div class=\"modal-body\">";
                                temp += "<div class=\"row\">";
                                    temp += "<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                                        temp += "<strong>Make Sure All Information Are Correct Before Submitting The Form</strong>";
                                    temp += "</div>";
                                temp += "</div><hr>";

                                temp += "<form role=\"form\" id=\"reallocationBudgetSubmitForm\" enctype=\"multipart/form-data\" method=\"POST\" action=\"\">";
                                    temp += "<h4>Main Activity Details</h4>";

                                    temp += "<div class=\"row\">";
                                        temp += "<div class=\"col-6\">";
                                            temp +="<input type=\"hidden\" name=\"proj_stage_activity_id\" id=\"projectStageActivityId\" value=\""+activityData['proj_stage_activity_id']+"\">";
                                            temp +="<input type=\"hidden\" name=\"project_id\" id=\"projectId\" value=\""+activityData['project_id']+"\">";
                                            temp += "<div class=\"mb-3\">";
                                                temp += "<label for=\"project_name\" class=\"form-label\">Project Name <strong style=\"color:red;\">*</strong></label>";
                                                temp += "<input type=\"text\" name=\"project_name\" class=\"form-control\" id=\"projectName\" value=\"" + activityData['project_name']+ "\" readonly>";
                                                temp += "<div class=\"error\" id=\"projectNameErr\" style=\"color:red;\"></div>";
                                            temp += "</div>";
                                        temp += "</div>";
                                    
                                        temp += "<div class=\"col-6\">";
                                            temp += "<div class=\"mb-3\">";
                                                temp += "<label for=\"activity_name\" class=\"form-label\">Main Activity Name <strong style=\"color:red;\">*</strong></label>";
                                                temp += "<input type=\"text\" name=\"activity_name\" class=\"form-control\" id=\"activityName\" value=\"" + activityData['activity_name']+ "\" readonly>";
                                                temp += "<div class=\"error\" id=\"activityNameErr\" style=\"color:red;\"></div>";
                                            temp += "</div>";
                                        temp += "</div>";
                                    temp += "</div>";

                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"proj_type_id\" class=\"form-label\">Select Project<strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"proj_type_id\" id=\"selectProject\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\"\" selected disabled >Select Project</option>";
                                                    $.each(response[2], function(prop, value) {
                                                        temp +="<option value=\""+response[2][prop]['project_id']+"\">"+response[2][prop]['project_name']+"</option>";
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"selectProjectErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";

                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"realocate_proj_stage_activity_id\" class=\"form-label\">Select Main Activity<strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"realocate_proj_stage_activity_id\" id=\"projectManActivity\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";

                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"projectManActivityErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";

                                    temp += "<div class=\"row\">";
                                        temp += "<div class=\"col-6\">";
                                            temp += "<div class=\"mb-3\">";
                                                temp += "<label for=\"remain_main_activity_budget\" class=\"form-label\">Remain Main Activity Budget <strong style=\"color:red;\">*</strong></label>";
                                                temp += "<input type=\"text\" name=\"remain_main_activity_budget\" class=\"form-control\" id=\"mainActivityBudget\" value=\"" + Number(response[3]).toLocaleString()+ "\" readonly>";
                                                temp += "<div class=\"error\" id=\"mainActivityBudgetErr\" style=\"color:red;\"></div>";
                                            temp += "</div>";
                                        temp += "</div>";
                                    
                                        temp += "<div class=\"col-6\">";
                                            temp += "<div class=\"mb-3\">";
                                                temp += "<label for=\"new_budget\" class=\"form-label\">Reallocation Budget <strong style=\"color:red;\">*</strong></label>";
                                                temp += "<input type=\"number\" name=\"new_budget\" class=\"form-control\" id=\"newBudget\">";
                                                temp += "<div class=\"error\" id=\"newBudgetErr\" style=\"color:red;\"></div>";
                                            temp += "</div>";
                                        temp += "</div>";
                                    temp += "</div>";

                                    temp += "<div class=\"row\">";
                                        temp += "<div class=\"col-12\">";
                                            temp += "<div class=\"mb-3\">";
                                                temp += "<label for=\"remain_main_activity_budget\" class=\"form-label\">Reallocation Comment <strong style=\"color:red;\">*</strong></label>";
                                                temp += "<textarea name=\"reallocation_comment\" id=\"reallocationComment\" class=\"form-control\" rows=\"4\"></textarea>";                                               
                                                temp += "<div class=\"error\" id=\"reallocationCommentErr\" style=\"color:red;\"></div>";
                                            temp += "</div>";
                                        temp += "</div>";
                                    temp += "</div>";

                                    temp += "<div class=\"text-end\">";
                                    temp += "<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\">";
                                    temp += "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp += "<button class=\"ladda-button btn btn-success btn-md\" id=\"reallocationBudgetSubmit\" type=\"submit\" data-style=\"expand-right\">";
                                    temp += "<i class=\"fa fa-check-circle\"></i> Reallocate Budget</button> &nbsp; &nbsp;";
                                    temp += "</div>";

                                temp += "</form>";
                            temp += "</div>"; // Close modal-body
                            
                            $("div#bindReallocationBudgetModatData").html(temp);
                            $(".select2").select2({
                                minimumResultsForSearch: 0,
                                dropdownParent: $('#realocation-budget-model') // replace with your modal ID
                            });
                        }
                        else if(response[0] && response[0]['statusCode'] === 404)
                        {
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
                            $("div#bindReallocationBudgetModatData").html(temp);
                        } else 
                        {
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
                            $("div#bindReallocationBudgetModatData").html(temp);
                        }
                    },
                    error: function(response) {
                        console.error("Error fetching data:", response);
                    }
                });
            }

            // view main activity based on selected project in reallocation form
            $(document).on('change','#selectProject',function(){
                var projectId =$(this).val();
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('getProjectMainActivity',':id') }}";
                urls = url.replace(':id',projectId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '<option value="" selected disabled>Select Main Activity</option>';
                        $.each(response, function(prop, value) {
                            temp +="<option value=\""+response[prop]['proj_stage_activity_id']+"\">"+ response[prop]['activity_name'] +"</option>";
                        });
                        
                        // Bind the options to the existing select element
                        $("#projectManActivity").html(temp);
                    },
                    error: function (response){
                        console.error("Error fetching data", response);
                    }
                });
            });

            $(document).on('change', '#projectManActivity', function(e){
                printError("projectManActivityErr", "");
            });
            $(document).on('click', '#newBudget', function(e){
                printError("newBudgetErr", "");
            });
            $(document).on('click', '#reallocationComment', function(e){
                printError("reallocationCommentErr", "");
            });

            //Reallocation budget form validation
            $(document).on('click', '#reallocationBudgetSubmit', function(e){
                e.preventDefault();

                var reallocationComment = document.getElementById("reallocationComment").value;
                var projectManActivity = document.getElementById("projectManActivity").value;
                var newBudget = document.getElementById("newBudget").value;

                flag1 = true;
                flag2 = true;
                flag3 = true;


                if(projectManActivity == "") {
                    printError("projectManActivityErr", "Please Select Main Activity *");
                    flag1 = false;
                } 
                else if(mainActivityBudget == "") {
                    printError("mainActivityBudgetErr", "Please Enter Reallocation Amount *");
                    flag2 = false;
                }
                else if(reallocationComment == "") {
                    printError("reallocationCommentErr", "Please Enter Reallocation Comment *");
                    flag3 = false;
                }

                if(flag1 && flag2 && flag3) {
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    let formData = new FormData($('#reallocationBudgetSubmitForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/reallocationBudget",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response){
                            if(response['statusCode'] === 201) {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Good job!",
                                    text: "Budget Reallocation complete successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            
                            } 
                            else if(response['statusCode'] === 403) {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Reallocation Fail, The reallocation amount is greater than remain amount ",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 404) {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Main activity not found , Failed to reallocate budget to activity",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 500) {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Internal Server Error, Failed to reallocate budget to activity "+ response['message'],
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else {
                                $('#view-staff-model').modal('hide');
                                swal({
                                    title: "Unauthorized!",
                                    text: "You are not authorized",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response) {
                            console.error(response);
                        }
                    });
                } else {
                    return false;
                }
            });
            
        </script>
    @endsection
