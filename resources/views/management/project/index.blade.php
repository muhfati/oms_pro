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
        <!-- Start Content-->
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Project</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Project</a></li>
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
                            <strong>Project :</strong> Project Management.
                        </div>
                        <form role="form" enctype="multipart/form-data" method="POST" action="{{route('showProject')}}">
                            @csrf
                            @method('post')
                            <div class="card p-2"  style="">
                                <div class="row m-2">
                                    <div class="col-sm-5">
                                        <select  placeholder="Select Project Type" name="proj_type_id" class="form-control select2" data-toggle="select2" data-width="100%" id="projTypeId">
                                            <option value="" selected disabled >Select Project Type</option>
                                            @foreach($projectTypes as $projectType)
                                            <option value="{{$projectType->uuid}}">{{$projectType->proj_type_name}}</option>
                                            @endforeach
                                        </select>
                                        <div class="error" id="projTypeIdErr" style="color:red;"></div>
                                    </div>
                                    <div class="col-sm-5">
                                        <select  placeholder="Select Department" name="admin_hierarchy_id" class="form-control select2" data-toggle="select2" data-width="100%" id="adminHierarchyId">
                                            <option value="" selected disabled >Select Department</option>
                                            @foreach($adminHierarchies as $adminHierarchy)
                                            <option value="{{$adminHierarchy->uuid}}">{{$adminHierarchy->admin_hierarchy_name}}</option>
                                            @endforeach
                                        </select>
                                        <div class="error" id="adminHierarchyIdErr" style="color:red;"></div>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="submit" class="btn btn-md btn-blue waves-effect waves-light float-end" id="searchValidateSubmite" >
                                            <i class="fa fa-search"></i> Search Project
                                        </button>
                                    </div>
                                </div>    
                            </div>
                        </form>
                    </div>
                @endif
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            @if(auth()->user()->can('Create Project') && !auth()->user()->hasRole('ROLE ADMIN'))
                                <button type="button" id="addProject" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#project-modal">
                                    <i class="mdi mdi-plus-circle"></i> Add Project
                                </button>
                            @endif
                            <h4 class="header-title mb-4">Manage Project</h4>

                            @if($search == 0)
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Project Name</th>
                                            <th>Project Type</th>
                                            <th>Start Date</th>
                                            <th>Project Budget</th>
                                            <th>Fund Source</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($projects as $project)
                                                @if($check == $project->project_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$project->project_name}}</td>
                                                        <td>{{$project->proj_type_name}}</td>
                                                        <td>{{$project->start_date}}</td>
                                                        <td>{{number_format($project->fund_source_budget)}} {{$project->unit}}</td>
                                                        <td>{{$project->source_name}}</td>
                                                        <td>{{$project->first_name}}&nbsp;&nbsp;{{$project->last_name}}</td>
                                                        <td>
                                                            @if($project->deleted_at == null)
                                                                <!-- <div class="progress mb-0">
                                                                    <div class="progress-bar bg-success" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div> -->
                                                                Active
                                                            @else
                                                                <!-- <div class="progress mb-0">
                                                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div> -->
                                                                Not Active
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if(!auth()->user()->hasRole('ROLE ADMIN'))
                                                                @can('View Project Activity')
                                                                    <a class="btn btn-info waves-effect waves-light" href="allProjectDetails/{{$project->uuid}}"  style="color:rgb(253, 254, 255)" title="Open Project">
                                                                        <i class="mdi mdi-eye"></i>
                                                                    </a>
                                                                    &nbsp;
                                                                @endcan
                                                            @endif
                                                            @if($project->deleted_at == null && $project->status == 'SUBMITTED')
                                                                @can('Update Project')
                                                                    <button type="button" class="btn btn-primary waves-effect waves-light" onclick="projectEditFunction('{{$project->project_id}}')" data-bs-toggle="modal" data-bs-target="#edit-project-modal" title="Edit Project">
                                                                        <i class="mdi mdi-pencil"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                                @can('Delete Project')
                                                                    <button type="button" onclick="projectBlockFunction('{{$project->project_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Project"><i class="fa fa-ban" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                                @endcan
                                                                @can('Assign Vendor')
                                                                    <button type="button" id="addVendor" class="btn btn-md btn-primary waves-effect waves-light " data-bs-toggle="modal" data-bs-target="#add-vendor-modal" value="{{$project->project_id}}" title="Assign Vendor">
                                                                        <i class="mdi mdi-plus-circle"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan

                                                                @can('Delete Project')
                                                                    <button type="button" onclick="projectUnBlockFunction('{{$project->project_id}}')" id='maritalID' class="btn btn-success waves-effect waves-light" title="UnBlock Project"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>
                                                                @endcan
                                                            @else
                                                                
                                                            @endif
                                                            
                                                        </td>
                                                    </tr>
                                                @endif
                                                
                                                <?php $i = $i+1; $check = $project->project_id;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @elseif($search == 1)
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Project Name</th>
                                            <th>Project Type</th>
                                            <th>Start Date</th>
                                            <th>Project Budget</th>
                                            <th>Fund Source</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($projects as $project)
                                                @if($check == $project->project_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$project->project_name}}</td>
                                                        <td>{{$project->proj_type_name}}</td>
                                                        <td>{{$project->start_date}}</td>
                                                        <td>{{number_format($project->fund_source_budget)}} {{$project->unit}}</td>
                                                        <td>{{$project->source_name}}</td>
                                                        <td>{{$project->first_name}}&nbsp;&nbsp;{{$project->last_name}}</td>
                                                        <td>
                                                            @if($project->deleted_at == null)
                                                                <!-- <div class="progress mb-0">
                                                                    <div class="progress-bar bg-success" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div> -->
                                                                Active
                                                            @else
                                                                <!-- <div class="progress mb-0">
                                                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div> -->
                                                                Not Active
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if(!auth()->user()->hasRole('ROLE ADMIN'))
                                                                @can('View Project Activity')
                                                                    <a class="btn btn-info waves-effect waves-light" href="{{ route('allProjectDetails', ['project_id' => $project->uuid]) }}"   style="color:rgb(253, 254, 255)" title="Open Project">
                                                                        <i class="mdi mdi-eye"></i>
                                                                    </a>
                                                                    &nbsp;
                                                                @endcan
                                                            @endif
                                                            @if($project->deleted_at == null && $project->status == 'SUBMITTED')
                                                                @can('Update Project')
                                                                    <button type="button" class="btn btn-primary waves-effect waves-light" onclick="projectEditFunction('{{$project->project_id}}')" data-bs-toggle="modal" data-bs-target="#edit-project-modal" title="Edit Project">
                                                                        <i class="mdi mdi-pencil"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                                @can('Delete Project')
                                                                    <button type="button" onclick="projectBlockFunction('{{$project->project_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Project"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                                @endcan
                                                                @can('Assign Vendor')
                                                                    <button type="button" id="addVendor" class="btn btn-md btn-primary waves-effect waves-light " data-bs-toggle="modal" data-bs-target="#add-vendor-modal" value="{{$project->project_id}}" title="Assign Vendor">
                                                                        <i class="mdi mdi-plus-circle"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                            @elseif($project->deleted_at != null && $project->status == 'SUBMITTED')

                                                                @can('Delete Project')
                                                                    <button type="button" onclick="projectUnBlockFunction('{{$project->project_id}}')" id='maritalID' class="btn btn-success waves-effect waves-light" title="UnBlock Project"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>
                                                                @endcan

                                                            @else  
                                                            @endif
                                                            @if((auth()->user()->can('Chief Accountant') || auth()->user()->can('M&E Officer') || auth()->user()->can('Director') || auth()->user()->can('Project Manager')) && $project->status == 'PROJECT_REPORT_UPLOADED')
                                                                <button type="button" onclick="uploadQuarterProjectReport('{{$project->project_id}}')" id='quarterReport' class="btn btn-primary waves-effect waves-light" title="Upload Quarter Report">
                                                                    <i class="fa fa-upload" aria-hidden="true"></i>
                                                                </button>&nbsp;&nbsp;

                                                                <button type="button" onclick="uploadAnnualProjectReport('{{$project->project_id}}')" id='anuallyReport' class="btn btn-success waves-effect waves-light" title="Upload Annual Report">
                                                                    <i class="fa fa-upload" aria-hidden="true"></i>
                                                                </button>&nbsp;&nbsp;
                                                            @endif
                                                            @if(auth()->user()->can('Fund Source') && $project->status == 'PROJECT_REPORT_UPLOADED')
                                                                <button type="button" value="{{$project->project_id}}" id='addfundComment' class="btn btn-primary waves-effect waves-light" title="Project Comment"  data-bs-toggle="modal" data-bs-target="#fund-project-comment-modal">
                                                                    <i class="mdi mdi-plus-circle"></i>
                                                                </button>&nbsp;&nbsp;
                                                            @endif
                                                           
                                                        </td>
                                                    </tr>
                                                @endif
                                                
                                                <?php $i = $i+1; $check = $project->project_id;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

         <div class="modal fade" id="project-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Project</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                            <div class='row'>
                                <div class='col-12' style="color:#005cbf;font-size: 15px">
                                    <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                    <strong id="errorMsg"> <strong>
                                </div>
                            </div><hr>
                            <form role="form" id="projectForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                                <h4> Project Details</h4>
                                <div class='row'>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="project_name" class="form-label">Project Name <strong style="color:red;">*</strong></label>
                                            <input type="text" name="project_name" class="form-control" id="projectName"  placeholder="Enter Project Name">
                                            <div class="error" id="projectNameErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="project_code" class="form-label">Project Code <strong style="color:red;">*</strong></label>
                                            <input type="text" name="project_code" class="form-control" id="projectCode"  placeholder="Enter Project Code">
                                            <div class="error" id="projectCodeErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="proj_type_id" class="form-label">Project Type <strong style="color:red;">*</strong></label>
                                            <select name="proj_type_id" id="selectProjectType" class="form-control select2" data-toggle="select2" data-width="100%">

                                            </select>
                                            <div class="error" id="selectProjectTypeErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class='row'>
                                    <div class='col-6'>
                                        <div class="mb-3">
                                            <label for="start_date" class="form-label">Project Start Date <strong style="color:red;">*</strong></label>
                                            <input type="date" name="start_date" class="form-control" id="projectStartDate"  placeholder="Enter Project Start Date">
                                            <div class="error" id="projectStartDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-6'>
                                        <div class="mb-3">
                                            <label for="end_date" class="form-label">Project End Date <strong style="color:red;"></strong></label>
                                            <input type="date" name="end_date" class="form-control" id="projectEndDate"  placeholder="Enter Project End Date" min="<?php echo date('Y-m-d', strtotime('-1 days')); ?>" >
                                            <div class="error" id="projectEndDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class='row'>
                                    <div class='col-12'>
                                        <div class="mb-3">
                                            <label for="selectDepartment" class="form-label">Department Type<strong style="color:red;">*</strong></label>
                                            <select name="admin_hierarchy_id" id="selectDepartment" class="form-control select2" data-toggle="select2" data-width="100%">

                                            </select>
                                            <div class="error" id="selectDepartmentErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class='row'>
                                    <div class='col-12'>
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Select Request Path <strong style="color:red;">*</strong></label>
                                            <select id="selectRequestPath" class="form-control select2 select2-multiple" data-toggle="select2" data-width="100%" multiple="multiple" data-placeholder="Choose ..." name="permition[]">

                                            </select>
                                            <div class="error" id="selectRequestPathErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                                <h4> Fund Source Details</h4>
                                <div class='row'>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="selectFundSource" class="form-label">Fund Source<strong style="color:red;">*</strong></label>
                                            <select name="fund_source_id" id="selectFundSource" class="form-control select2" data-toggle="select2" data-width="100%">

                                            </select>
                                            <div class="error" id="selectFundSourceErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="fund_start_date" class="form-label">Fund Start Date <strong style="color:red;">*</strong></label>
                                            <input type="date" name="fund_start_date" class="form-control" id="fundStartDate"  placeholder="Enter Project Start Date">
                                            <div class="error" id="fundStartDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="fund_end_date" class="form-label">Fund End Date <strong style="color:red;"></strong></label>
                                            <input type="date" name="fund_end_date" class="form-control" id="fundEndDate"  placeholder="Enter Project End Date"  min="<?php echo date('Y-m-d', strtotime('-1 days')); ?>" >
                                            <div class="error" id="fundEndDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class='row'>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="contract_file_name" class="form-label">Contract File <strong style="color:red;"></strong></label>
                                            <input type="file" name="contract_file_name" class="form-control" id="fundContractFileName"  placeholder="Enter Fund Source Contract file">
                                            <div class="error" id="fundContractFileNameErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="fund_source_budget" class="form-label">Fund Source Budget<strong style="color:red;">*</strong></label>
                                            <input type="number" step="any" name="fund_source_budget" class="form-control" id="fundBudget"  placeholder="Enter Fund Source Investment">
                                            <div class="error" id="fundBudgetErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="si_unit" class="form-label">SI-Unit<strong style="color:red;">*</strong></label>
                                            <select name="si_unit" id="siUnit" class="form-control select2" data-toggle="select2" data-width="100%">
                                                <option value="" selected disabled >Select Unit</option>
                                                <option value="TZS">TZS</option>
                                                <option value="USD">USD</option>
                                            </select>
                                            <div class="error" id="siUnitErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                    <button class="ladda-button btn btn-success btn-md" id="projectSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="edit-project-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Project</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="add-vendor-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Vendor To Project</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorMsg"> <strong>
                            </div>
                        </div><hr>
                        <form role="form" id="addVendorForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <h3> Vendor Details</h3>
                            <div class="mb-3" id="hiddenData">

                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="selectVendor" class="form-label">Select Vendor<strong style="color:red;">*</strong></label>
                                        <select name="vendor_id" id="selectVendor" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectVendorErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="proj_fund_source_id" class="form-label">Select Fund Source<strong style="color:red;">*</strong></label>
                                        <select name="proj_fund_source_id" id="selectProjFundSourceId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectProjFundSourceIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="vendor_start_date" class="form-label">Vendor Start Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="vendor_start_date" class="form-control" id="vendorStartDate"  placeholder="Enter Vendor Start Date">
                                        <div class="error" id="vendorStartDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="vendor_end_date" class="form-label">Vendor End Date <strong style="color:red;"></strong></label>
                                        <input type="date" name="vendor_end_date" class="form-control" id="vendorEndDate"  placeholder="Enter Vendor End Date">
                                        <div class="error" id="vendorEndDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="contract_file_name" class="form-label">Vendor Contract <strong style="color:red;">*</strong></label>
                                        <input type="file" name="contract_file_name" class="form-control" id="vendorFileName"  placeholder="Enter Vendor Contract">
                                        <div class="error" id="vendorFileNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="addVendorSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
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
                                        <textarea id="message" id="fundSourceComment" name="fund_source_comment" rows="5" class="form-control" placeholder="Type your comment here..."></textarea>
                                        <div class="error" id="fundSourceCommentErr" style="color:red;"></div>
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

    @endsection
    @section('datatable-js')
        <script src="{{asset('assets/adminAssets/libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/selectize/js/standalone/selectize.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/mohithg-switchery/switchery.min.js')}}"></script>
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

            // View all employment type and display in form
            $(document).on('click','#addProject',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getDepartment",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Department</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['admin_hierarchy_id']+"\">"+ response[prop]['admin_hierarchy_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectDepartment").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all Organization and display in form
            $(document).on('click','#addProject',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getProjectType",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Project Type</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['proj_type_id']+"\">"+ response[prop]['proj_type_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectProjectType").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all permission and display in form
            $(document).on('click','#addProject',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getRequestPathPermission",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2 select2-multiple\" data-toggle=\"select2\" data-width=\"100%\" multiple=\"multiple\" data-placeholder=\"Choose ...\" name=\"permition[]\">"
                            temp +="<optgroup label=\"Select Request Path\">";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['name']+"\">"+ response[prop]['name'] +"</option>";
                                });
                            temp +="</optgroup>";
                        temp +="</select>";
                        $("select#selectRequestPath").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all Organization and display in form
            $(document).on('click','#addProject',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getFundSource",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Fund Source</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['fund_source_id']+"\">"+ response[prop]['source_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectFundSource").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all vendor and display in form
            $(document).on('click','#addVendor',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getVendor",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Vendor</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['vendor_id']+"\">"+ response[prop]['vendor_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectVendor").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all Fund Source and display in form
            $(document).on('click','#addVendor',function(){
                var projectId =$(this).val();
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('getProjFundSource',':id') }}";
                urls = url.replace(':id',projectId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Fund Source</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['proj_fund_source_id']+"\">"+ response[prop]['source_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectProjFundSourceId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View project Id and display in form
            $(document).on('click','#addVendor',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var projectId =$(this).val();
                
                var temp = '';
                temp +="<div class=\"mb-3\">";
                    temp +="<input type=\"hidden\" value=\" "+projectId+"\" name=\"project_id\" class=\"form-control\" id=\"vendoProjectId\">";
                temp +="</div>";
                $("div#hiddenData").html(temp);    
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

            $(document).on('click', '#projectName', function(e){
                printError("projectNameErr", "");
            });
            $(document).on('click', '#projectCode', function(e){
                printError("projectCodeErr", "");
            });
            $(document).on('change', '#selectRequestPath', function(e){
                printError("selectRequestPathErr", "");
            });
            $(document).on('change', '#projectStartDate', function(e){
                printError("projectStartDateErr", "");
            });
            $(document).on('click', '#projectEndDate', function(e){
                printError("projectEndDateErr", "");
            });
            $(document).on('click', '#fundStartDate', function(e){
                printError("fundStartDateErr", "");
            });
            $(document).on('click', '#fundEndDate', function(e){
                printError("fundEndDateErr", "");
            });
            $(document).on('click', '#fundBudget', function(e){
                printError("fundBudgetErr", "");
            });
            $(document).on('click', '#fundContractFileName', function(e){
                printError("fundContractFileNameErr", "");
            });
            $(document).on('change', '#selectProjectType', function(e){
                printError("selectProjectTypeErr", "");
            });
            $(document).on('change', '#selectDepartment', function(e){
                printError("selectDepartmentErr", "");
            });
            $(document).on('change', '#selectFundSource', function(e){
                printError("selectFundSourceErr", "");
            });
            $(document).on('change', '#siUnit', function(e){
                printError("siUnitErr", "");
            });
            
            // project details validation
            $(document).on('click', '#projectSubmit', function(e){
                e.preventDefault();

                var projectName = document.getElementById("projectName").value;
                var projectCode = document.getElementById("projectCode").value;
                // var projectBudget = document.getElementById("projectBudget").value;
                var projectStartDate = document.getElementById("projectStartDate").value;
                var projectEndDate = document.getElementById("projectEndDate").value;
                var selectProjectType = document.getElementById("selectProjectType").value;
                var selectDepartment = document.getElementById("selectDepartment").value;
                var selectFundSource = document.getElementById("selectFundSource").value;
                var fundStartDate = document.getElementById("fundStartDate").value;
                var fundEndDate = document.getElementById("fundEndDate").value;
                var fundContractFileName = document.getElementById("fundContractFileName").value;
                var fundBudget = document.getElementById("fundBudget").value;
                var siUnit = document.getElementById("siUnit").value;
                var selectRequestPath = document.getElementById("selectRequestPath").value;
                
                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 =
                    flag11 = flag12 = flag13 = flag14 =  true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexPdf = [".pdf", ".pdf"];

                fundContractFileNamePdf = fundContractFileName.substring(fundContractFileName.lastIndexOf('.'));

                if(projectName == "")
                {
                    printError("projectNameErr", "Please Enter Project Name *");
                    flag1 = false;
                }
                // else if(regex.test(projectName) === false)
                // {
                //     printError("projectNameErr", "Project Name Does not Contain Number *");
                //     flag1 = false;
                // }
                else if(projectCode == "")
                {
                    printError("projectCodeErr", "Please Enter Middle Name *");
                    flag2 = false;
                }
                else if(regexCode.test(projectCode) === false)
                {
                    printError("projectCodeErr", "Invalid Project Code *");
                    flag2 = false;
                }
                else if(projectStartDate == "")
                {
                    printError("projectStartDateErr", "Please Select Project Start Date *");
                    flag4 = false;
                }
                else if(projectEndDate == "")
                {
                    printError("projectEndDateErr", "Please Select Project End Date *");
                    flag5 = false;
                }
                else if(selectProjectType == "")
                {
                        printError("selectProjectTypeErr", "Please Select ype *");
                        flag6 = false;
                }
                else if(selectDepartment == "")
                {
                    printError("selectDepartmentErr", "Please Select Department *");
                        flag7 = false;
                }
                else if(selectRequestPath == "")
                {
                    printError("selectRequestPathErr", "Please Select Request Path *");
                        flag14 = false;
                }
                else if(selectFundSource == "")
                {
                    printError("selectFundSourceErr", "Please Select Fund Source *");
                        flag8 = false;
                }
                else if(fundStartDate == "")
                {
                    printError("fundStartDateErr", "Please Select fund Start Date *");
                        flag9 = false;
                }
                else if(fundEndDate == "")
                {
                    printError("fundEndDateErr", "Please Select fund End Date *");
                        flag10 = false;
                }
                else if(fundContractFileNamePdf == "")
                {
                    printError("fundContractFileNameErr", "Please Select Contract file*");
                    flag11 = false;
                }
                else if(regexPdf.indexOf(fundContractFileNamePdf) < 0)
                {
                    printError("fundContractFileNameErr", "Invalid file extension, Pleease Upload pdf file *");
                    flag11 = false;
                }
                // else if(fundContractFileNamePdf == "")
                // {
                //     printError("fundContractFileNameErr", "Please Select Contract file*");
                //     flag11 = false;
                // }
                // else if(regexPdf.indexOf(fundContractFileNamePdf) < 0)
                // {
                //     printError("fundContractFileNameErr", "Invalid file extension, Pleease Upload pdf file *");
                //     flag11 = false;
                // }
                else if(fundBudget == "")
                {
                    printError("fundBudgetErr", "Please Enter Fund Budget *");
                    flag12 = false;
                }
                else if(siUnit == "")
                {
                    printError("siUnitErr", "Please Select Standard Unit *");
                    flag13 = false;
                }
                else{
                    let files = $('#fundContractFileName')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("fundContractFileNameErr", "Uploaded file exceed maximum size 1MB "); 
                            flag11 = false;
                        }
                    } 
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true && flag8 == true && flag9 == true && flag10 == true && flag11 == true && flag12 == true && flag13 == true && flag14 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#projectForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/addProject",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#project-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Project Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 500)
                            {
                                $('#project-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal server error ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#project-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal server error ",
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

            $(document).on('change', '#selectVendor', function(e){
                printError("selectVendorErr", "");
            });
            $(document).on('change', '#selectProjFundSourceId', function(e){
                printError("selectProjFundSourceIdErr", "");
            });
            $(document).on('change', '#vendorStartDate', function(e){
                printError("vendorStartDateErr", "");
            });
            $(document).on('click', '#vendorEndDate', function(e){
                printError("vendorEndDateErr", "");
            });
            $(document).on('change', '#vendorFileName', function(e){
                printError("vendorFileNameErr", "");
            });

            //assign vendor details validation
            $(document).on('click', '#addVendorSubmit', function(e){
                e.preventDefault();

                var selectVendor = document.getElementById("selectVendor").value;
                var selectProjFundSourceId = document.getElementById("selectProjFundSourceId").value;
                var vendorStartDate = document.getElementById("vendorStartDate").value;
                var vendorEndDate = document.getElementById("vendorEndDate").value;
                var vendorFileName = document.getElementById("vendorFileName").value;
                
                flag1 = true;
                flag2 = true;
                flag3 = true;
                flag4 = true;
                flag5 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-z A-Z']{3,25}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexPdf = [".pdf", ".pdf"];

                vendorFileNamePdf = vendorFileName.substring(vendorFileName.lastIndexOf('.'));

                if(selectVendor == "")
                {
                    printError("selectVendorErr", "Please Select Vendor *");
                    flag1 = false;
                }
                else if(selectProjFundSourceId == "")
                {
                    printError("selectProjFundSourceIdErr", "Please Select Fund Source *");
                    flag2 = false;
                }
                else if(vendorStartDate == "")
                {
                    printError("vendorStartDateErr", "Please Select Project Start Date *");
                    flag3 = false;
                }
                else if(projectEndDate == "")
                {
                    printError("projectEndDateErr", "Please Select Project End Date *");
                    flag4 = false;
                }
                else if(vendorFileNamePdf == "")
                {
                    printError("vendorFileNameErr", "Please Select Contract file*");
                    flag5 = false;
                }
                else if(regexPdf.indexOf(vendorFileNamePdf) < 0)
                {
                    printError("vendorFileNameErr", "Upload file extension is Invalid, Pleease Upload pdf file*");
                    flag5 = false;
                }
                else{
                    let files = $('#vendorFileName')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("vendorFileNameErr", "Uploaded file exceed maximum size 1MB "); 
                            flag5 = false;
                        }
                    } 
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#addVendorForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/assignVendorToProject",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#add-vendor-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Assign Vendor Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 500)
                            {
                                $('#add-vendor-modal').modal('hide');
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
                                $('#add-vendor-modal').modal('hide');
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

            //add Fund Comment validation
            $(document).on('click', '#addFundCommentSubmit', function(e){
                e.preventDefault();
                var fundSourceComment = document.getElementById("fundSourceComment").value;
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
                        url: "{{ route('addFundProjectComment') }}",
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

            //project edit data
            function projectEditFunction(projectId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('editProject',':id') }}";
                urls = url.replace(':id',projectId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        // console.log(response);
                        var temp = '';
                        if(response[4]['statusCode'] === 200){
                            temp +="<div class=\"modal-body\">";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                                        temp +="<strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>";
                                        temp +="<strong id=\"errorMsg\"> <strong>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<hr>";
                                temp +="<h4> Project Details</h4>";
                                temp += "<form role=\"form\" id=\"projectEditForm\" enctype=\"multipart/form-data\" method=\"POST\" action=\"\">";
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<input type=\"hidden\" name=\"project_id\" id=\"projectId\" value=\""+response[0][0]['project_id']+"\">";
                                                temp +="<input type=\"hidden\" name=\"proj_fund_source_id\" id=\"editProjFundSourceId\" value=\""+response[0][0]['proj_fund_source_id']+"\">";

                                                temp +="<label for=\"project_name\" class=\"form-label\">First Name <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"project_name\" class=\"form-control\" id=\"editprojectName\"  placeholder=\"Enter First name\" value=\""+response[0][0]['project_name']+"\">";
                                                temp +="<div class=\"error\" id=\"editprojectNameErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"project_code\" class=\"form-label\">Middle Name <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"project_code\" class=\"form-control\" id=\"editprojectCode\"  placeholder=\"Enter Middle name\" value=\""+response[0][0]['project_code']+"\">";
                                                temp +="<div class=\"error\" id=\"editprojectCodeErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"proj_type_id\" class=\"form-label\">Project Type <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"proj_type_id\" id=\"editselectProjectType\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\""+response[0][0]['proj_type_id']+"\">"+ response[0][0]['proj_type_name'] +"</option>";
                                                    $.each(response[1], function(prop, value) {
                                                        if (value && response[0][0]['proj_type_id'] !== value['proj_type_id']) {
                                                            temp += "<option value=\""+value['proj_type_id']+"\">" + value['proj_type_name'] + "</option>";
                                                        }
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editselectProjectTypeErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"start_date\" class=\"form-label\">Start Date <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"date\" name=\"start_date\" class=\"form-control\" id=\"editprojectStartDate\"  placeholder=\"Enter Address\" value=\""+response[0][0]['start_date']+"\">";
                                                temp +="<div class=\"error\" id=\"peditrojectStartDateErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"end_date\" class=\"form-label\">End Date <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"date\" name=\"end_date\" class=\"form-control\" id=\"editprojectEndDate\"  placeholder=\"Enter End Date\" value=\""+response[0][0]['end_date']+"\">";
                                                temp +="<div class=\"error\" id=\"editprojectEndDateErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-12\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"editselectDepartment\" class=\"form-label\">Department <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"admin_hierarchy_id\" id=\"editselectDepartment\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\""+response[0][0]['admin_hierarchy_id']+"\">"+ response[0][0]['admin_hierarchy_name'] +"</option>";
                                                    $.each(response[2], function(prop, value) {
                                                        if (value && response[0][0]['admin_hierarchy_id'] !== value['admin_hierarchy_id']) {
                                                            temp += "<option value=\""+value['admin_hierarchy_id']+"\">"+value['admin_hierarchy_name']+"</option>";
                                                        }
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editselectDepartmentErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<h4> Fund Source Details</h4>";
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"fund_source_id\" class=\"form-label\">Department <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"fund_source_id\" id=\"editselectfundSource\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\""+response[0][0]['fund_source_id']+"\">"+ response[0][0]['source_name']+"</option>";
                                                    $.each(response[3], function(prop, value) {
                                                        if (value && response[0][0]['fund_source_id'] !== value['fund_source_id']) {
                                                            temp += "<option value=\""+value['fund_source_id']+"\">"+value['source_name']+"</option>";
                                                        }
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editselectfundSourceErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"fund_start_date\" class=\"form-label\">Fund Start Date<strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"fund_start_date\" class=\"form-control\" id=\"editfundStartDate\"  placeholder=\"Enter Fund Start Date\" value=\""+response[0][0]['fund_start_date']+"\">";
                                                temp +="<div class=\"error\" id=\"editfundStartDateErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"fund_end_date\" class=\"form-label\">Fund End Date <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"fund_end_date\" class=\"form-control\" id=\"editfundEndDate\"  placeholder=\"Enter Fund End Date\" value=\""+response[0][0]['fund_end_date']+"\">";
                                                temp +="<div class=\"error\" id=\"editfundEndDateErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"contract_file_name\" class=\"form-label\">Contract File <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"file\" name=\"contract_file_name\" class=\"form-control\" id=\"editcontractFileName\"  placeholder=\"Enter Contract File Name\" >";
                                                temp +="<div class=\"error\" id=\"editcontractFileNameErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"fund_source_budget\" class=\"form-label\">Fund Budget <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"fund_source_budget\" class=\"form-control\" id=\"editfundBudget\"  placeholder=\"Enter Fund Budget\" value=\""+response[0][0]['fund_source_budget']+"\">";
                                                temp +="<div class=\"error\" id=\"editfundBudgetErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"text-end\">";
                                        temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                        temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editprojectSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                    temp +="</div>";
                                temp +="</form>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                        $(".select2").select2({
                            minimumResultsForSearch: 0,
                            dropdownParent: $('#edit-project-modal') // replace with your modal ID
                        });
                    },
                    error: function (response){
                    }
                });

            }

            $(document).on('click', '#editprojectName', function(e){
                printError("editprojectNameErr", "");
            });
            $(document).on('click', '#editprojectCode', function(e){
                printError("editprojectCodeErr", "");
            });
            $(document).on('change', '#editprojectStartDate', function(e){
                printError("editprojectStartDateErr", "");
            });
            $(document).on('click', '#editprojectEndDate', function(e){
                printError("editprojectEndDateErr", "");
            });
            $(document).on('click', '#editfundStartDate', function(e){
                printError("editfundStartDateErr", "");
            });
            $(document).on('click', '#editfundEndDate', function(e){
                printError("editfundEndDateErr", "");
            });
            $(document).on('click', '#editfundBudget', function(e){
                printError("editfundBudgetErr", "");
            });
            $(document).on('click', '#editcontractFileName', function(e){
                printError("editcontractFileNameErr", "");
            });
            $(document).on('change', '#editselectProjectType', function(e){
                printError("editselectProjectTypeErr", "");
            });
            $(document).on('change', '#editselectDepartment', function(e){
                printError("editselectDepartmentErr", "");
            });
            $(document).on('change', '#editselectfundSource', function(e){
                printError("editselectfundSourceErr", "");
            });
            
            //Update User details validation
            $(document).on('click', '#editprojectSubmit', function(e){
                e.preventDefault();
                var projectName = document.getElementById("editprojectName").value;
                var projectCode = document.getElementById("editprojectCode").value;
                // var projectBudget = document.getElementById("editprojectBudget").value;
                var projectStartDate = document.getElementById("editprojectStartDate").value;
                var projectEndDate = document.getElementById("editprojectEndDate").value;
                var selectProjectType = document.getElementById("editselectProjectType").value;
                var selectDepartment = document.getElementById("editselectDepartment").value;
                var selectFundSource = document.getElementById("editselectfundSource").value;
                var fundStartDate = document.getElementById("editfundStartDate").value;
                var fundEndDate = document.getElementById("editfundEndDate").value;
                var contractFileName = document.getElementById("editcontractFileName").value;
                var fundBudget = document.getElementById("editfundBudget").value;
                
                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 =
                    flag11 = flag12 = true; 
                    
                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexPdf = [".pdf", ".pdf"];

                contractFileNamePdf = contractFileName.substring(contractFileName.lastIndexOf('.'));

                if(projectName == "")
                {
                    printError("editprojectNameErr", "Please Enter Project Name *");
                    flag1 = false;
                }
                // else if(regex.test(projectName) === false)
                // {
                //     printError("editprojectNameErr", "Project Name Does not Contain Number *");
                //     flag1 = false;
                // }
                else if(projectCode == "")
                {
                    printError("editprojectCodeErr", "Please Enter Middle Name *");
                    flag2 = false;
                }
                else if(regexCode.test(projectCode) === false)
                {
                    printError("editprojectCodeErr", "Invalid Project Code *");
                    flag2 = false;
                }
                else if(selectProjectType == "")
                {
                        printError("editselectProjectTypeErr", "Please Select ype *");
                        flag3 = false;
                }
                else if(projectStartDate == "")
                {
                    printError("editprojectStartDateErr", "Please Select Project Start Date *");
                    flag4 = false;
                }
                else if(projectEndDate == "")
                {
                    printError("editprojectEndDateErr", "Please Select Project End Date *");
                    flag5 = false;
                }
                
                else if(selectDepartment == "")
                {
                    printError("editselectDepartmentErr", "Please Select Department *");
                        flag7 = false;
                }
                else if(selectFundSource == "")
                {
                    printError("editselectFundSourceErr", "Please Select Fund Source *");
                        flag8 = false;
                }
                else if(fundStartDate == "")
                {
                    printError("editfundStartDateErr", "Please Select fund Start Date *");
                        flag9 = false;
                }
                else if(fundEndDate == "")
                {
                    printError("editfundEndDateErr", "Please Select fund End Date *");
                        flag10 = false;
                }
                else if(contractFileNamePdf == "")
                {
                    printError("editcontractFileNameErr", "Please Select Contract file*");
                    flag11 = false;
                }
                else if(regexPdf.indexOf(contractFileNamePdf) < 0)
                {
                    printError("editcontractFileNameErr", "Upload file extension is Invalid, Pleease Upload pdf file*");
                    flag11 = false;
                }
                else if(contractFileNamePdf != ""){
                    let files=$('#editcontractFileName')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("editcontractFileNameErr", "Uploaded file exceed maximum size 1MB"); 
                            flag11 = false;
                        }
                    } 
                }

                if(fundBudget == "")
                {
                    printError("editfundBudgetErr", "Please Enter Fund Budget *");
                    flag12 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true && flag8 == true && flag9 == true && flag10 == true && flag11 == true && flag12 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#projectEditForm')[0]);
                    var url= "{{ route('updateProject',':id') }}";
                    urls = url.replace(':id',projectId);
                    $.ajax({
                        url: "/updateProject",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] === 201)
                            {
                                $('#edit-project-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Project Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#edit-project-modal').modal('hide');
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
                            else if(response['statusCode'] === 401)
                            {
                                $('#edit-project-modal').modal('hide');
                                swal({
                                        title: "Unauthorizaed !",
                                        text: "You are not Authorized",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                               $('#edit-project-modal').modal('hide');
                                swal({
                                        title: "Unauthorizaed !",
                                        text: "You are not Authorized",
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

            // Block user or deleted
            function projectBlockFunction(projectID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('deleteProject',':id') }}";
                url = url.replace(':id',projectID);
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to deleterecover this imaginary file!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes, block it !",
                    cancelButtonText: "No, cancel !",
                    closeOnConfirm: false,
                    closeOnCancel: false,
                    showLoaderOnConfirm: true
                    },
                    function(isConfirm){
                        if (isConfirm) {
                            $.ajax({
                                type:'DELETE',
                                url:url,
                                dataType: 'json',
                                data:{_token, projectID:projectID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "Project Blocked Successfully !.",
                                        type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                               location.reload();
                                            }
                                        });
                                    }
                                    else{

                                        swal({
                                        title: "Error!",
                                        text: "Intertnal Server Error",
                                        type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                               location.reload();
                                            }
                                        });
                                    }
                                }
                            });

                        } else {
                            swal("Cancelled", "Your imaginary file is safe :)", "error");
                        }
                });
            }

            // UnBlock user or deleted
            function projectUnBlockFunction(projectID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('unBlockProject',':id') }}";
                url = url.replace(':id',projectID);
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to deleterecover this imaginary file!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#0275d8",
                    confirmButtonText: "Yes, Activate it !",
                    cancelButtonText: "No, cancel !",
                    closeOnConfirm: false,
                    showLoaderOnConfirm: true,
                    closeOnCancel: false
                    },
                    function(isConfirm){
                        if (isConfirm) {
                            $.ajax({
                                type:'GET',
                                url:url,
                                dataType: 'json',
                                data:{_token, projectID:projectID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "Project Activated Successfully !",
                                        type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                               location.reload();
                                            }
                                        });
                                    }
                                    else{

                                        swal({
                                        title: "Error!",
                                        text: "Intertnal Server Error.",
                                        type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                               location.reload();
                                            }
                                        });
                                    }
                                }
                            });

                        } else {
                            swal("Cancelled", "Your imaginary file is safe :)", "error");
                        }
                });
            }

            $(document).on('change', '#projTypeId', function(e){
                printError("projTypeIdErr", "");
            });
            $(document).on('change', '#adminHierarchyId', function(e){
                printError("adminHierarchyIdErr", "");
            });

            // search validation
            $(document).on('click', '#searchValidateSubmite', function(e){
                e.preventDefault();
                var projTypeId = document.getElementById("projTypeId").value;
                var adminHierarchyId = document.getElementById("adminHierarchyId").value;

                let flag1 = true;
                let flag2 = true;

                if (projTypeId == "") {
                    printError("projTypeIdErr", "Please Select Project Type *");
                    flag1 = false;
                } else {
                    printError("projTypeIdErr", "");
                }

                if (adminHierarchyId == "") {
                    printError("adminHierarchyIdErr", "Please Select Department *");
                    flag2 = false;
                } else {
                    printError("adminHierarchyIdErr", "");
                }

                if (flag1 && flag2) {
                    $(this).closest("form").submit();
                }
            });

            //upload Quarter Project Report
            function uploadQuarterProjectReport(projStageActivityId) {
                $('#view-activity-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');

                swal({
                    title: "Are you sure?",
                    text: "You want to upload quarter project report !",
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
                            title: "Upload Quarter Report File",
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
                            } else if(selectedFile.size > 1000000) {
                                swal.showInputError("Uploaded file exceeds maximum size of 1MB.");
                                return false;
                            } else {
                                let formData = new FormData();
                                formData.append('projStageActivityId', projStageActivityId);
                                formData.append('file', selectedFile);
                                formData.append('_token', _token);

                                $.ajax({
                                    url: "{{ route('uploadQuarterProjectReport') }}",
                                    type: "POST",
                                    data: formData,
                                    processData: false,
                                    contentType: false,
                                    success: function(response) {
                                        console.log(response);
                                        if (response['statusCode'] === 201) {
                                            swal({
                                                title: "Good job !",
                                                text: "Quarter report uploaded successfully !",
                                                type: "success"
                                            }, function() {
                                                location.reload();
                                            });
                                        }else if(response['statusCode'] === 400) {
                                            swal("Error", "Invalid Project id, Failed to upload quarter project report", "error");
                                        
                                        }else if(response['statusCode'] === 404) {
                                            swal("Error", "Quarter report file not present", "error");
                                        }
                                        else if(response['statusCode'] === 500) {
                                            swal("Error", "Internal server error, Failed to upload quarter project report", "error");
                                        }else{
                                            swal("Unauthorized", "You are not Authorized", "error");
                                        }
                                        
                                    },
                                    error: function() {
                                        swal("Error", "Failed to upload quarter project report", "error");
                                    }
                                });
                            }
                        });
                    }
                });
            }

            //upload Annual Project Report
            function uploadAnnualProjectReport(projStageActivityId) {
                $('#view-activity-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');

                swal({
                    title: "Are you sure?",
                    text: "You want to upload annual project report !",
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
                            title: "Upload Annual Report File",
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
                            }
                            else if(selectedFile.size > 1000000) {
                                swal.showInputError("Uploaded file exceeds maximum size of 1MB.");
                                return false;
                            } else {
                                let formData = new FormData();
                                formData.append('projStageActivityId', projStageActivityId);
                                formData.append('file', selectedFile);
                                formData.append('_token', _token);

                                $.ajax({
                                    url: "{{ route('uploadAnnualProjectReport') }}",
                                    type: "POST",
                                    data: formData,
                                    processData: false,
                                    contentType: false,
                                    success: function(response) {
                                        console.log(response);
                                        if (response['statusCode'] === 201) {
                                            swal({
                                                title: "Good job !",
                                                text: "Annual report uploaded successfully !",
                                                type: "success"
                                            }, function() {
                                                location.reload();
                                            });
                                        }else if(response['statusCode'] === 400) {
                                            swal("Error", "Invalid Project id, Failed to upload annual project report", "error");
                                        
                                        }else if(response['statusCode'] === 404) {
                                            swal("Error", "Activity report file not present", "error");
                                        }
                                        else if(response['statusCode'] === 500) {
                                            swal("Error", "Internal server error, Failed to upload annual project report", "error");
                                        }else{
                                            swal("Unauthorized", "You are not Authorized", "error");
                                        }
                                        
                                    },
                                    error: function() {
                                        swal("Error", "Failed to upload annual project report", "error");
                                    }
                                });
                            }
                        });
                    }
                });
            }
        </script>
    @endsection
