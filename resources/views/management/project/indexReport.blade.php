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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Project Report</a></li>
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
                            <strong>Project Report:</strong> Project Report Management.
                        </div>
                        <form role="form" enctype="multipart/form-data" method="POST" action="{{route('showProjectReport')}}">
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
                            <h4 class="header-title mb-4">Manage Project Report</h4>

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
                                                            @if(auth()->user()->can('Fund Source')|| auth()->user()->can('Project Manager') || auth()->user()->can('Accountant Officer') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Director'))
                                                            <a title="print" href="{{route('projectFinalReportPdf',$project->uuid)}}">
                                                                <button type="submit" class="btn btn-primary waves-light m-b-5" name="finalReport" title="Final Report">
                                                                    <i class="fa fa-file"></i>
                                                                </button>
                                                            </a>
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
                                                            @if(auth()->user()->can('Fund Source')|| auth()->user()->can('Project Manager') || auth()->user()->can('Accountant Officer') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Director'))
                                                            <a title="print" href="{{route('projectFinalReportPdf',$project->uuid)}}">
                                                                <button type="submit" class="btn btn-primary waves-light m-b-5" name="finalReport" title="Final Report">
                                                                    <i class="fa fa-file"></i>
                                                                </button>
                                                            </a>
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
        </script>
    @endsection
