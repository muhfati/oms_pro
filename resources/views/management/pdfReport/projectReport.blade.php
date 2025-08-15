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
                        <h4 class="page-title" style="color: #005cbf;">Project Report</h4>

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
                                
                                @if(auth()->user()->can('Fund Source'))
                                    <div class="col-sm-2">
                                        <button type="button" id='addfundComment' class="btn btn-md btn-blue waves-effect waves-light" title="Project Comment"  data-bs-toggle="modal" data-bs-target="#fund-project-comment-modal" value="{{$project_id}}">
                                         <i class=mdi mdi-plus-circle"></i> Add Comment
                                        </button>
                                    </div>
                                @endif
                            </div> 
                            <div class="row">
                                <div class="col-12">
                                    <div class="card-header text-white  text-center" style="background-color:rgb(155, 159, 167);">PROJECT DETAILS:</div>
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0" style="border: none;">
                                            <tbody>
                                                <tr>
                                                    <th class="text-nowrap" scope="row">Project Name :</th>
                                                    <td colspan="3">{{$project_name}}</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-nowrap" scope="row">Project Code :</th>
                                                    <td colspan="3">{{$project_code}}</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-nowrap" scope="row">Implemented Department :</th>
                                                    <td colspan="3">{{$admin_hierarchy_name}}</td>
                                                </tr>
                                                <tr>
                                                    @php
                                                        $count_activity = DB::select("SELECT SUM(total_budget) as total FROM project_stage_activities WHERE project_id = ? AND status IN (?, ?, ?,?,?)", 
                                                        [$project_id, 'APPROVED_BY_DIRECTOR','ACTIVITY_REPORT_UPLOADED','MAIN_ACTIVITY_REPORT_UPLOADED',
                                                                        'PROJECT_REPORT_UPLOADED',
                                                                        'PAID_COMPLETED']
                                                        );

                                                    @endphp
                                                    <th class="text-nowrap" scope="row">Project Budget Before :</th>
                                                   <td>
                                                        <span class="card-header bg-primary text-white" style="padding: 5px;">
                                                            {{ number_format($fund_source_budget) }} {{ $unit }}
                                                        </span>
                                                    </td>

                                                    <th class="text-nowrap" scope="row">Spent budget : <br>
                                                    {{number_format(($count_activity[0]->total * 100) / $fund_source_budget)}}%
                                                    </th>
                                                    <td>
                                                        <?php 
                                                            
                                                        ?>
                                                        Remain Budget : <br>
                                                        {{number_format($fund_source_budget-$count_activity[0]->total)}} {{$unit}}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <th class="text-nowrap" scope="row">Start Date :</th>
                                                    <td>{{$start_date}}</td>
                                                    <th class="text-nowrap" scope="row">End Date :</th>
                                                    <td>{{$end_date}}</td>
                                                </tr>

                                                 <tr>
                                                    <th class="text-nowrap" scope="row">Project Requested Path :</th>
                                                    <td colspan="3">
                                                        <code>
                                                            @php
                                                                $activity_count = 1;
                                                                $requestPath = [];

                                                                $projectRequestPaths = DB::select("
                                                                    SELECT permision_name 
                                                                    FROM project_request_paths 
                                                                    WHERE project_id = ?
                                                                ", [$project_id]);

                                                                foreach ($projectRequestPaths as $path) {
                                                                    $requestPath[] = $path->permision_name;
                                                                }
                                                            @endphp

                                                            {{ implode(', ', $requestPath) }}
                                                        </code>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <th class="text-nowrap" scope="row">Donner :</th>
                                                    <td>
                                                        @if(isset($source_name) && $source_name !== null)
                                                            {{$source_name}}
                                                        @else
                                                            {{'Null'}}
                                                        @endif
                                                    </td>
                                                    <th class="text-nowrap" scope="row">Donner Contract:</th>
                                                    @if(auth()->user()->can('Accountant Officer') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Director')) 
                                                        <td>
                                                                <div class="col-auto">
                                                                    <a href="/uploads/projectDocument/{{$fund_contract}}" target="-blank" class="btn btn-link btn-sm text-primary">
                                                                        <i class="fa fa-download"></i>
                                                                    </a>
                                                                    <a href="/uploads/projectDocument/{{$fund_contract}}" target="-blank" class="text-primary fw-bold">{{$fund_upload_type}}</a>
                                                                </div>
                                                        </td>
                                                    @else
                                                        <td><code>{{'UnAuthorized'}}</code></td>
                                                    @endif
                                                </tr>

                                                <tr>
                                                    <th class="text-nowrap" scope="row">Project Staff :</th>
                                                    <td colspan="3">
                                                        @php
                                                            $staff = [];
                                                            $check = null;

                                                            $projectStaffs = DB::select("
                                                                SELECT project_activity_staffs.user_id, users.first_name, users.middle_name, users.last_name
                                                                FROM project_activity_staffs
                                                                INNER JOIN users ON users.id = project_activity_staffs.user_id
                                                                WHERE project_id = ?
                                                            ", [$project_id]);

                                                            foreach ($projectStaffs as $staffMember) {
                                                                if ($check !== $staffMember->user_id) {
                                                                    $fullName = trim("{$staffMember->first_name} {$staffMember->middle_name} {$staffMember->last_name}");
                                                                    $staff[] = $fullName;
                                                                    $check = $staffMember->user_id;
                                                                }
                                                            }
                                                        @endphp

                                                        {{ implode(', ', $staff) }}
                                                    </td>
                                                </tr>
                                                    <th class="text-nowrap" scope="row">Project Document :</th>
                                                    <td colspan="7">
                                                        <code>
                                                            @php
                                                                $projectAttachments = DB::select("
                                                                    SELECT project_attachments.file_name, upload_types.upload_name
                                                                    FROM project_attachments
                                                                    INNER JOIN upload_types ON upload_types.upload_type_id = project_attachments.upload_type_id
                                                                    WHERE project_attachments.project_id = ? AND project_attachments.upload_type_id = ?
                                                                ", [$project_id, 20]);
                                                                
                                                            @endphp

                                                            @foreach($projectAttachments as $attachment)
                                                                @if(auth()->user()->can('Accountant Officer') || 
                                                                    auth()->user()->can('Chief Accountant') || 
                                                                    auth()->user()->can('Director') || 
                                                                    auth()->user()->can('Fund Source'))

                                                                    @if(!is_null($attachment->file_name) && $attachment->file_name !== '')
                                                                        <div class="mb-2">
                                                                            <a href="{{ asset('uploads/projectDocument/' . $attachment->file_name) }}" 
                                                                            target="_blank" 
                                                                            class="btn btn-link btn-sm text-primary">
                                                                                <i class="fa fa-download"></i>
                                                                            </a>

                                                                            <a href="{{ asset('uploads/projectDocument/' . $attachment->file_name) }}" 
                                                                            target="_blank" 
                                                                            class="text-primary fw-bold">
                                                                                {{ $attachment->upload_name }}
                                                                            </a>
                                                                        </div>
                                                                    @else
                                                                        <span class="text-muted">No file uploaded</span>
                                                                    @endif

                                                                @else
                                                                    <span class="text-danger">Unauthorized</span>
                                                                @endif
                                                            @endforeach
                                                        </code>
                                                    </td>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                @foreach($projectStageActivities as $project)
                                    <div class="col-12">
                                        <div class="card-header text-white  text-center" style="background-color:rgb(155, 159, 167);">PROJECT IMPLEMENTED ACTIVITIES: - ({{$activity_count}})</div>
                                        <div class="table-responsive">
                                            <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                                <tbody>
                                                    <tr>
                                                        <th class="text-nowrap" scope="row">Activity Name :</th>
                                                        <td colspan="3">{{ $project->activity_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-nowrap" scope="row">Project Code :</th>
                                                        <td colspan="3">{{ $project->activity_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-nowrap" scope="row">Start Date :</th>
                                                        <td>{{ $project->created_at }}</td>
                                                        <th class="text-nowrap" scope="row">End Date :</th>
                                                        <td>{{ $project->created_at }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-nowrap" scope="row">Budjet Document :</th>
                                                        <td>
                                                            @if(!empty($project->activty_report))
                                                                <div class="col-auto">
                                                                    <a href="/uploads/projectDocument/{{ $project->activty_report }}" target="_blank" class="btn btn-link btn-sm text-primary">
                                                                        <i class="fa fa-download"></i>
                                                                    </a>
                                                                    <a href="/uploads/projectDocument/{{ $project->activty_report }}" target="_blank" class="text-primary fw-bold">{{ $project->activity_name }}</a>
                                                                </div>
                                                            @else
                                                                Null
                                                            @endif
                                                        </td>
                                                        <th class="text-nowrap" scope="row">Activity Report :</th>
                                                        @php
                                                            $project_attachments =  DB::table('project_attachments')
                                                                                    ->join('project_stage_activities', 'project_stage_activities.proj_stage_activity_id', '=', 'project_attachments.proj_stage_activity_id')
                                                                                    ->join('upload_types', 'upload_types.upload_type_id', '=', 'project_attachments.upload_type_id')
                                                                                    ->select('project_attachments.file_name','project_attachments.proj_stage_activity_id','project_attachments.project_id','upload_types.upload_name','project_stage_activities.activity_name')
                                                                                    ->where('project_attachments.proj_stage_activity_id',$project->proj_stage_activity_id)
                                                                                    ->where('project_attachments.upload_type_id','!=',18)
                                                                                    ->whereNull('project_attachments.deleted_at')
                                                                                    ->get();
                                                        @endphp
                                                        <td colspan="3">
                                                            @foreach ($project_attachments as $projectAttachment)
                                                                <div class="col-auto">
                                                                   <a href= "/uploads/projectDocument/{{$projectAttachment->file_name}}" target="_blank" class="btn btn-link btn-sm text-primary fw-bold" title="{{$projectAttachment->upload_name}}">
                                                                       <i class="fa fa-download"> {{$projectAttachment->upload_name}}</i>
                                                                   </a> &nbsp;
                                                                </div>
                                                            @endforeach
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        @php
                                                            $sum_activity = DB::select("SELECT SUM(total_budget) as total FROM project_stage_activities WHERE parent_id = ? 
                                                                AND status IN (?, ?, ?,?,?)", [
                                                                    $project->proj_stage_activity_id,
                                                                    'APPROVED_BY_DIRECTOR',
                                                                    'ACTIVITY_REPORT_UPLOADED',
                                                                    'MAIN_ACTIVITY_REPORT_UPLOADED',
                                                                    'PROJECT_REPORT_UPLOADED',
                                                                    'PAID_COMPLETED'
                                                                ]);
                                                            $totalUsed = $sum_activity[0]->total ?? 0;
                                                            $remainAmount = $project->total_budget - $totalUsed;
                                                        @endphp
                                                        <th class="text-nowrap" scope="row">Project Budget Before :</th>
                                                        <td><span class="card-header bg-primary text-white" style="padding: 5px;">{{ number_format($project->total_budget) }} {{ $unit }} </span></td>
                                                        <th class="text-nowrap" scope="row">Spent Budget :</th>
                                                        <td>{{ number_format(($totalUsed * 100 / $project->total_budget))}}%</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-nowrap" scope="row">Remain Budget :</th>
                                                        <td colspan="3">
                                                            {{ number_format($remainAmount) }} {{ $unit }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    @php
                                        $projectSubActivities = DB::table('project_stage_activities')
                                            ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                            ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                            ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                            ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')

                                            // Subquery: get the latest sub_activity_comment for each proj_stage_activity_id
                                            ->leftJoin(DB::raw("(
                                                SELECT DISTINCT ON (proj_stage_activity_id)
                                                    proj_stage_activity_id,
                                                    request_file,
                                                    upload_type_id AS sub_activity_comment_upload_type_id
                                                FROM sub_activity_comments
                                                WHERE status NOT IN ('SUBMITTED', 'PUBLISHED')
                                                ORDER BY proj_stage_activity_id, created_at DESC
                                            ) AS sub_comments"), 'sub_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')

                                            // Subquery: get the first used_activity_item
                                            ->leftJoin(DB::raw("(
                                                SELECT DISTINCT ON (proj_stage_activity_id)
                                                    proj_stage_activity_id,
                                                    payment_receipt,
                                                    upload_type_id AS used_activity_item_upload_type_id
                                                FROM used_activity_items
                                                ORDER BY proj_stage_activity_id, item_id ASC
                                            ) AS used_items"), 'used_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')

                                            // Subquery: get the first project attachment
                                            ->leftJoin(DB::raw("(
                                                SELECT DISTINCT ON (proj_stage_activity_id)
                                                    proj_stage_activity_id,
                                                    file_name,
                                                    upload_type_id AS project_attachment_upload_type_id
                                                FROM project_attachments
                                                ORDER BY proj_stage_activity_id, upload_type_id ASC
                                            ) AS attachments"), 'attachments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')

                                            ->leftJoin('upload_types', 'upload_types.upload_type_id', '=', 'sub_comments.sub_activity_comment_upload_type_id')

                                            ->select(
                                                'project_stage_activities.*',
                                                'stages.stage_name',
                                                'statuses.status_name',
                                                'users.first_name',
                                                'users.last_name',
                                                'projects.project_id',
                                                'project_stage_activities.status',
                                                'project_fund_sources.unit',

                                                // From subquery joins
                                                'sub_comments.request_file',
                                                'sub_comments.sub_activity_comment_upload_type_id',
                                                'upload_types.upload_name',

                                                'used_items.payment_receipt',
                                                'used_items.used_activity_item_upload_type_id',

                                                'attachments.file_name',
                                                'attachments.project_attachment_upload_type_id'
                                            )
                                            ->where('project_stage_activities.parent_id', $project->proj_stage_activity_id)
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->orderBy('project_stage_activities.proj_stage_activity_id')
                                            ->get();
                                    @endphp
                                    
                                    @if($projectSubActivities->isEmpty())

                                    @else
                                        <div class="col-12">
                                            <div class="card-header text-white  text-center" style="background-color:rgb(155, 159, 167);">ACTIVITY REQUISITIONS:</div>
                                            @foreach($projectSubActivities as $projectSubActivity)
                                                <div class="table-responsive">
                                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                                        <tbody>
                                                            <tr>
                                                                <td colspan="3">
                                                                    <div style="width: 300px;" title="{{ $projectSubActivity->activity_name }}">
                                                                        {{ $projectSubActivity->activity_name }}
                                                                    </div>
                                                                </td>
                                                                <td colspan="3">
                                                                    <div class="d-flex flex-wrap align-items-center">
                                                                        @if ($projectSubActivity->request_file && $projectSubActivity->sub_activity_comment_upload_type_id === 16)
                                                                            <div class="d-inline-flex align-items-center me-3" style="width: 250px;">
                                                                                <a href="/uploads/projectDocument/{{$projectSubActivity->request_file}}" target="_blank" class="btn btn-link btn-sm text-primary">
                                                                                    <i class="fa fa-download"></i>
                                                                                </a>
                                                                                <a href="/uploads/projectDocument/{{$projectSubActivity->request_file}}" target="_blank" class="text-primary fw-bold text-truncate" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                                                    {{ 'Sub Activity Request Document' }}
                                                                                </a>
                                                                            </div>
                                                                        @endif

                                                                        @if ($projectSubActivity->payment_receipt && $projectSubActivity->used_activity_item_upload_type_id === 17)
                                                                            <div class="d-inline-flex align-items-center me-3" style="width: 250px;">
                                                                                <a href="/uploads/projectDocument/{{$projectSubActivity->payment_receipt}}" target="_blank" class="btn btn-link btn-sm text-primary">
                                                                                    <i class="fa fa-download"></i>
                                                                                </a>
                                                                                <a href="/uploads/projectDocument/{{$projectSubActivity->payment_receipt}}" target="_blank" class="text-primary fw-bold text-truncate" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                                                    {{ 'Payment Receipt' }}
                                                                                </a>
                                                                            </div>
                                                                        @endif

                                                                        @if ($projectSubActivity->activty_report && $projectSubActivity->upload_type_id === 11)
                                                                            <div class="d-inline-flex align-items-center me-3" style="width: 250px;">
                                                                                <a href="/uploads/projectDocument/{{$projectSubActivity->activty_report}}" target="_blank" class="btn btn-link btn-sm text-primary">
                                                                                    <i class="fa fa-download"></i>
                                                                                </a>
                                                                                <a href="/uploads/projectDocument/{{$projectSubActivity->activty_report}}" target="_blank" class="text-primary fw-bold text-truncate" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                                                    {{ 'Sub Activity Financial Report' }}
                                                                                </a>
                                                                            </div>
                                                                        @endif

                                                                        @if ($projectSubActivity->file_name && $projectSubActivity->project_attachment_upload_type_id === 18)
                                                                            <div class="d-inline-flex align-items-center me-3" style="width: 250px;">
                                                                                <a href="/uploads/projectDocument/{{$projectSubActivity->activty_report}}" target="_blank" class="btn btn-link btn-sm text-primary">
                                                                                    <i class="fa fa-download"></i>
                                                                                </a>
                                                                                <a href="/uploads/projectDocument/{{$projectSubActivity->activty_report}}" target="_blank" class="text-primary fw-bold text-truncate" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                                                    {{ 'Sub Activity Narrative Report' }}
                                                                                </a>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                    @php 
                                        $activity_count++;
                                    @endphp
                                @endforeach
                            </div>

                            <div class="row">
                                <div class="col-12">
                                   <div class="card-header text-white d-flex justify-content-between align-items-center text-center py-2" style="background-color:rgb(155, 159, 167); font-size: 14px;">
                                    <div class="flex-grow-1 text-center">
                                        QUARTERLY PROJECT REPORT DOCUMENTS:
                                    </div>
                                    
                                    @if(auth()->user()->can('Fund Source'))
                                        <div>
                                            <button type="button" id="addfundComment" class="btn btn-sm btn-blue waves-effect waves-light" title="Project Comment" data-bs-toggle="modal" data-bs-target="#fund-project-comment-modal" value="{{$project_id}}">
                                                <i class="mdi mdi-plus-circle"></i> Add Comment
                                            </button>
                                        </div>
                                    @endif
                                </div>


                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0" style="border: none;">
                                            <tbody>
                                                <tr>
                                                    <th class="text-nowrap" scope="row">Project Quarterly Report :</th>
                                                    <td colspan="7">
                                                        <code>
                                                            @php
                                                                $projectQuarterlyAttachments = DB::select("
                                                                    SELECT project_attachments.file_name, upload_types.upload_name
                                                                    FROM project_attachments
                                                                    INNER JOIN upload_types ON upload_types.upload_type_id = project_attachments.upload_type_id
                                                                    WHERE project_attachments.project_id = ? AND project_attachments.upload_type_id = ?
                                                                ", [$project_id, 19]);
                                                            @endphp

                                                            @foreach($projectQuarterlyAttachments as $quarterlyAttachments)
                                                                @if(auth()->user()->can('Accountant Officer') || 
                                                                    auth()->user()->can('Chief Accountant') || 
                                                                    auth()->user()->can('Director') || 
                                                                    auth()->user()->can('Fund Source'))

                                                                    @if(!is_null($quarterlyAttachments->file_name) && $quarterlyAttachments->file_name !== '')
                                                                        <div class="mb-2">
                                                                            <a href="{{ asset('uploads/projectDocument/' . $quarterlyAttachments->file_name) }}" 
                                                                            target="_blank" 
                                                                            class="btn btn-link btn-sm text-primary">
                                                                                <i class="fa fa-download"></i>
                                                                            </a>

                                                                            <a href="{{ asset('uploads/projectDocument/' . $quarterlyAttachments->file_name) }}" 
                                                                            target="_blank" 
                                                                            class="text-primary fw-bold">
                                                                                {{ $quarterlyAttachments->upload_name }}
                                                                            </a>&nbsp;
                                                                        </div>
                                                                    @else
                                                                        <span class="text-muted">No file uploaded</span>
                                                                    @endif

                                                                @else
                                                                    <span class="text-danger">Unauthorized</span>
                                                                @endif
                                                            @endforeach
                                                        </code>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="table-responsive">
                                                            <p>
                                                                @php
                                                                    $fundSourceComments = DB::table('project_fund_comments')
                                                                        ->join('users', 'users.id', '=', 'project_fund_comments.created_by')
                                                                        ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_comments.fund_source_id')
                                                                        ->select('project_fund_comments.fund_source_comment', 'users.first_name','users.middle_name', 'users.last_name', 'project_fund_comments.created_at','fund_sources.source_name')
                                                                        ->where('project_fund_comments.project_id', $project_id)
                                                                        ->where('project_fund_comments.comment_type','Quarterly')
                                                                        ->orderBy('project_fund_comments.created_at', 'desc')
                                                                        ->get();
                                                                @endphp

                                                                @if($fundSourceComments->isEmpty())
                                                                    <span class="text-muted">No comments available.</span>
                                                                @else
                                                                   <div class="d-flex justify-content-between">
                                                                        <strong>Fund Source Comment:</strong>
                                                                        
                                                                        <ul class="list-unstyled mb-0">
                                                                            @foreach($fundSourceComments as $comment)
                                                                                <li class="mb-2 text-end">
                                                                                    <p class="mb-0">{{ $comment->fund_source_comment }}</p>
                                                                                    <strong>{{ $comment->first_name }} {{ $comment->middle_name }} {{ $comment->last_name }}</strong>
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    </div>
                                                                @endif
                                                            </p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                   <div class="card-header text-white d-flex justify-content-between align-items-center text-center py-2" style="background-color:rgb(155, 159, 167); font-size: 14px;">
                                        <div class="flex-grow-1 text-center">
                                            FINALLY PROJECT REPORT DOCUMENTS:
                                        </div>
                                        
                                        @if(auth()->user()->can('Fund Source'))
                                            <div>
                                                <button type="button" id="addfundCommentFinal" class="btn btn-sm btn-blue waves-effect waves-light" title="Project Comment" data-bs-toggle="modal" data-bs-target="#fund-project-comment-final-modal" value="{{$project_id}}">
                                                    <i class="mdi mdi-plus-circle"></i> Add Comment
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0" style="border: none;">
                                            <tbody>
                                                <tr>
                                                    <th class="text-nowrap" scope="row">Project Annual Report :</th>
                                                    <td colspan="7">
                                                        <code>
                                                            @php
                                                                $projectAttachments = DB::select("
                                                                    SELECT project_attachments.file_name, upload_types.upload_name
                                                                    FROM project_attachments
                                                                    INNER JOIN upload_types ON upload_types.upload_type_id = project_attachments.upload_type_id
                                                                    WHERE project_attachments.project_id = ? AND project_attachments.upload_type_id = ?
                                                                ", [$project_id, 20]);
                                                                
                                                            @endphp

                                                            @foreach($projectAttachments as $attachment)
                                                                @if(auth()->user()->can('Accountant Officer') || 
                                                                    auth()->user()->can('Chief Accountant') || 
                                                                    auth()->user()->can('Director') || 
                                                                    auth()->user()->can('Fund Source'))

                                                                    @if(!is_null($attachment->file_name) && $attachment->file_name !== '')
                                                                        <div class="mb-2">
                                                                            <a href="{{ asset('uploads/projectDocument/' . $attachment->file_name) }}" 
                                                                            target="_blank" 
                                                                            class="btn btn-link btn-sm text-primary">
                                                                                <i class="fa fa-download"></i>
                                                                            </a>

                                                                            <a href="{{ asset('uploads/projectDocument/' . $attachment->file_name) }}" 
                                                                            target="_blank" 
                                                                            class="text-primary fw-bold">
                                                                                {{ $attachment->upload_name }}
                                                                            </a>
                                                                        </div>
                                                                    @else
                                                                        <span class="text-muted">No file uploaded</span>
                                                                    @endif

                                                                @else
                                                                    <span class="text-danger">Unauthorized</span>
                                                                @endif
                                                            @endforeach
                                                        </code>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="table-responsive">
                                                            <p>
                                                                @php
                                                                    $fundSourceComments = DB::table('project_fund_comments')
                                                                        ->join('users', 'users.id', '=', 'project_fund_comments.created_by')
                                                                        ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_comments.fund_source_id')
                                                                        ->select('project_fund_comments.fund_source_comment', 'users.first_name','users.middle_name', 'users.last_name', 'project_fund_comments.created_at','fund_sources.source_name')
                                                                        ->where('project_fund_comments.project_id', $project_id)
                                                                        ->where('project_fund_comments.comment_type','Final')
                                                                        ->orderBy('project_fund_comments.created_at', 'desc')
                                                                        ->get();
                                                                @endphp

                                                                @if($fundSourceComments->isEmpty())
                                                                    <span class="text-muted">No comments available.</span>
                                                                @else
                                                                    <div class="d-flex justify-content-between">
                                                                        <strong>Fund Source Comment:</strong>
                                                                        
                                                                        <ul class="list-unstyled mb-0">
                                                                            @foreach($fundSourceComments as $comment)
                                                                                <li class="mb-2 text-end">
                                                                                    <p class="mb-0">{{ $comment->fund_source_comment }}</p>
                                                                                    <strong>{{ $comment->first_name }} {{ $comment->middle_name }} {{ $comment->last_name }}</strong>
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    </div>
                                                                @endif
                                                            </p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="row">
                                <div class="col-12">
                                    <div class="card-header text-white  text-center" style="background-color:rgb(155, 159, 167);">FUND SOURCE COMMENT:</div>
                                    <div class="table-responsive">
                                        <p>
                                            @php
                                                $fundSourceComments = DB::table('project_fund_comments')
                                                    ->join('users', 'users.id', '=', 'project_fund_comments.created_by')
                                                    ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_comments.fund_source_id')
                                                    ->select('project_fund_comments.fund_source_comment', 'users.first_name','users.middle_name', 'users.last_name', 'project_fund_comments.created_at','fund_sources.source_name')
                                                    ->where('project_fund_comments.project_id', $project_id)
                                                    ->orderBy('project_fund_comments.created_at', 'desc')
                                                    ->get();
                                            @endphp

                                            @if($fundSourceComments->isEmpty())
                                                <span class="text-muted">No comments available.</span>
                                            @else
                                                <ul class="list-unstyled">
                                                    @foreach($fundSourceComments as $comment)
                                                        <li class="mb-2">
                                                            <strong>{{ $comment->source_name }} </strong>
                                                            <span class="text-muted">({{ \Carbon\Carbon::parse($comment->created_at)->format('Y-m-d H:i') }})</span>

                                                            <p class="mb-0">{{ $comment->fund_source_comment }}</p>
                                                            <strong>{{ $comment->first_name }} {{ $comment->middle_name }} {{ $comment->last_name }}</strong>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div> -->

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="fund-project-comment-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Fund Source Comment Form</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorMsg"> <strong>
                            </div>
                        </div><hr>
                        <form role="form" id="addFundSourceCommentForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <div class="mb-3" id="hiddenProjectIdData">

                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <textarea id="fundSourceProjectComment" id="fundSourceProjectComment" name="fund_source_comment" rows="5" class="form-control" placeholder="Type your comment here..."></textarea>
                                        <div class="error" id="fundSourceProjectCommentErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="addFundCommentSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="fund-project-comment-final-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Fund Source Final Comment Form</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorMsg"> <strong>
                            </div>
                        </div><hr>
                        <form role="form" id="addFundSourceCommentFinalForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <div class="mb-3" id="hiddenProjectIdFinalData">

                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <textarea id="fundSourceProjectCommentFinal" id="fundSourceProjectCommentFinal" name="fund_source_comment" rows="5" class="form-control" placeholder="Type your comment here..."></textarea>
                                        <div class="error" id="fundSourceProjectCommentFinalErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="addFundCommentFinalSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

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
            //close and refresh Activity 
            $(document).on('click', '#closedModal', function(e){
                location.reload();
            });
            
            // View project Id and display in form
            $(document).on('click','#addfundComment',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var projectId =$(this).val();
                
                var temp = '';
                temp +="<div class=\"mb-3\">";
                    temp +="<input type=\"hidden\" value=\" "+projectId+"\" name=\"project_id\" class=\"form-control\" id=\"projectId\">";
                temp +="</div>";
                $("div#hiddenProjectIdData").html(temp);    
            });

            // View project Id and display in form
            $(document).on('click','#addfundCommentFinal',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var projectId =$(this).val();
                
                var temp = '';
                temp +="<div class=\"mb-3\">";
                    temp +="<input type=\"hidden\" value=\" "+projectId+"\" name=\"project_id\" class=\"form-control\" id=\"projectId\">";
                temp +="</div>";
                $("div#hiddenProjectIdFinalData").html(temp);    
            });

            $(document).on('change', '#fundSourceProjectCommentFinal', function(e){
                printError("fundSourceProjectCommentFinalErr", "");
            });

            $(document).on('click', '#addFundCommentSubmit', function(e){
                e.preventDefault();
                var fundSourceComment = document.getElementById("fundSourceProjectComment").value;
               
                flag1 = true;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(fundSourceComment == "")
                {
                    printError("fundSourceCommentErr", "Please Enter Comment *");
                    flag1 = false;
                }

                if(flag1 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#addFundSourceCommentForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url:  "{{ route('addFundProjectComment') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#fund-project-comment-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Commment Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 500)
                            {
                                $('#fund-project-comment-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal server error, Please contact with administrator",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#fund-project-comment-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not authorized",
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

            $(document).on('click', '#addFundCommentFinalSubmit', function(e){
                e.preventDefault();
                var fundSourceComment = document.getElementById("fundSourceProjectCommentFinal").value;
               
                flag1 = true;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(fundSourceComment == "")
                {
                    printError("fundSourceProjectCommentFinalErr", "Please Enter Comment *");
                    flag1 = false;
                }

                if(flag1 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#addFundSourceCommentFinalForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url:  "{{ route('addFundProjectCommentFinal') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#fund-project-comment-final-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Commment Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 500)
                            {
                                $('#fund-project-comment-final-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal server error, Please contact with administrator",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#fund-project-comment-final-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not authorized",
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

            CKEDITOR.replace( 'summary-ckeditor' );

        </script>
    @endsection
