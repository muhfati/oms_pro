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
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Employment</a></li>
                            <li class="breadcrumb-item active">Advance Salary Request</li>
                        </ol>
                    </div>
                    <h4 class="page-title" style="color: #005cbf;">Advance Salary Request</h4>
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
                            <strong>Advance Salary Request :</strong> Advance Salary Request Management.
                        </div>
                       
                            <form role="form" enctype="multipart/form-data" method="POST" action="{{route('showAdvanceSalaryRequest')}}">
                                @csrf
                                @method('post')
                                <div class="card p-2"  style="">
                                    <div class="row m-2">
                                        <div class="col-sm-10">
                                            <select  placeholder="Select Project Type" name="month" class="form-control select2" data-toggle="select2" data-width="100%" id="projTypeId">
                                                <option value="" selected disabled >Select Month</option>
                                                @foreach($months as $month)
                                                    <option value="{{ $month['month_name'] }}">{{ $month['month_name'] }}</option>
                                                @endforeach
                                            </select>
                                            <div class="error" id="projTypeIdErr" style="color:red;"></div>
                                        </div>
                                        <div class="col-sm-2">
                                            <button type="submit" class="btn btn-md btn-blue waves-effect waves-light float-end" id="searchValidateSubmite" >
                                                <i class="fa fa-search"></i> Search Request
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
                            @if(auth()->user()->can('Create Advance Salary Request') && !auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Staff Officer'))
                                <button type="button" id="addAdvanceSalaryRequest" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#advance-salary-request-modal">
                                    <i class="mdi mdi-plus-circle"></i> Add Salary Request 
                                </button>
                            @endif
                            <h4 class="header-title mb-4">Manage Advance Salary Request</h4>

                            @if($search == 0)
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Full Name</th>
                                            <th>Month</th>
                                            <th>Year</th>
                                            <th>Request Comment</th>
                                            <th>Request File</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null; $user_id = auth()->user()->id; ?>
                                            @foreach($advanceSalaryRequests as $advanceSalaryRequest)
                                                @if($check == $advanceSalaryRequest->advance_salary_request_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>
                                                            {{$advanceSalaryRequest->first_name}}&nbsp;{{$advanceSalaryRequest->middle_name}}&nbsp;{{$advanceSalaryRequest->last_name}}
                                                        </td>
                                                        <td>{{$advanceSalaryRequest->request_month}}</td>
                                                        <td>{{$advanceSalaryRequest->request_year}}</td>
                                                        <td>
                                                            <?php 
                                                                $advanceSalaryRequestComments = DB::table('advance_salary_request_comments')
                                                                                        ->select('app_comment','permision_name')
                                                                                        ->where('advance_salary_request_id', $advanceSalaryRequest->advance_salary_request_id)
                                                                                        ->whereNotNull('app_comment')
                                                                                        ->get();
                                                            ?>
                                                            @foreach($advanceSalaryRequestComments as $leaveRequestComment)
                                                                @if(isset($leaveRequestComment->app_comment))
                                                                    {{$leaveRequestComment->app_comment}} - {{$leaveRequestComment->permision_name}};&nbsp;
                                                                @else
                                                                {{ 'No Comment' }}
                                                                @endif
                                                            @endforeach
                                                        </td>
                                                        <td>
                                                            <code>
                                                                <div class="col-auto">
                                                                    <a href="/uploads/salaryRequestDocument/{{$advanceSalaryRequest->request_file}}" target="-blank" class="btn btn-link btn-sm text-primary">
                                                                        <i class="fa fa-download"></i>
                                                                    </a>
                                                                    <a href="/uploads/salaryRequestDocument/{{$advanceSalaryRequest->request_file}}" target="-blank" class="text-primary fw-bold">{{$advanceSalaryRequest->upload_name}}</a>
                                                                </div>
                                                            </code>
                                                        </td>
                                                        <td>{{$advanceSalaryRequest->status}}</td>
                                                        <td>
                                                            @if($advanceSalaryRequest->deleted_at == null && $advanceSalaryRequest->status == 'SUBMITTED')
                                                                @can('Delete Advance Salary Request')
                                                                    <button type="button" onclick="deleteAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Advance Salary"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                                @endcan
                                                            @else
                                                                
                                                            @endif
                                                            @if(auth()->user()->can('HR Officer') && $advanceSalaryRequest->status === 'SUBMITTED' && $advanceSalaryRequest->created_by == $user_id)
                                                                @can('Approve Advance Salary Request')
                                                                    <button type="button" onclick="approvedAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='leaveRequestId' class="btn btn-info waves-effect waves-light" title="Approve Advance Salary Request">
                                                                        <i class="mdi mdi-check-circle-outline"></i>
                                                                    </button>&nbsp;
                                                                @endcan
                                                                @can('Denied Advance Salary Request')
                                                                    <button type="button" onclick="denyAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='leaveRequestId' class="btn btn-danger waves-effect waves-light" title="Deny Advance Salary Request">
                                                                        <i class="fa fa-ban" aria-hidden="true"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan

                                                            @elseif(auth()->user()->can('Chief Accountant') && ($advanceSalaryRequest->status === 'APPROVED_BY_HR' || $advanceSalaryRequest->status === 'SUBMITTED') && $advanceSalaryRequest->created_by != $user_id)
                                                                @can('Approve Advance Salary Request')
                                                                    <button type="button" onclick="approvedAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='leaveRequestId' class="btn btn-info waves-effect waves-light" title="Approve Advance Salary Request">
                                                                        <i class="mdi mdi-check-circle-outline"></i>
                                                                    </button>
                                                                    &nbsp;&nbsp;
                                                                
                                                                @endcan
                                                                @can('Denied Advance Salary Request')
                                                                    <button type="button" onclick="denyAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='leaveRequestId' class="btn btn-danger waves-effect waves-light" title="Deny Advance Salary Request">
                                                                        <i class="fa fa-ban" aria-hidden="true"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                            @elseif(auth()->user()->can('Director') && ($advanceSalaryRequest->status === 'APPROVED_BY_CHIEF_ACCOUNTANT' || $advanceSalaryRequest->status === 'APPROVED_BY_HR') && $advanceSalaryRequest->created_by != $user_id)
                                                                @can('Approve Advance Salary Request')
                                                                    <button type="button" onclick="approvedAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='leaveRequestId' class="btn btn-info waves-effect waves-light" title="Approve Advance Salary Request">
                                                                        <i class="mdi mdi-check-circle-outline"></i>
                                                                    </button>&nbsp;
                                                                @endcan
                                                                @can('Denied Advance Salary Request')
                                                                    <button type="button" onclick="denyAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='leaveRequestId' class="btn btn-danger waves-effect waves-light" title="Deny Advance Salary Request">
                                                                        <i class="fa fa-ban" aria-hidden="true"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                            @else 
                                                            
                                                            @endif
                                                            @if((auth()->user()->can('HR Officer') || auth()->user()->can('Chief Accountant')) && $advanceSalaryRequest->status === 'APPROVED_BY_DIRECTOR')
                                                                <a class="btn btn-info waves-effect waves-light" 
                                                                    href="{{ route('advanceSalaryRequestPdfView', $advanceSalaryRequest->advance_salary_request_id) }}"  
                                                                    style="color: #fff;" title="Download Salary Slip">
                                                                        <i class="fa fa-print"></i>
                                                                </a>&nbsp;&nbsp;
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                                <?php $i = $i+1; $check = $advanceSalaryRequest->advance_salary_request_id;?>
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
                                            <th>Full Name</th>
                                            <th>Month</th>
                                            <th>Year</th>
                                            <th>Request Comment</th>
                                            <th>Request File</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null; $user_id = auth()->user()->id;?>
                                            @foreach($advanceSalaryRequests as $advanceSalaryRequest)
                                                @if($check == $advanceSalaryRequest->advance_salary_request_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>
                                                            {{$advanceSalaryRequest->first_name}}&nbsp;{{$advanceSalaryRequest->middle_name}}&nbsp;{{$advanceSalaryRequest->last_name}}
                                                        </td>
                                                        <td>{{$advanceSalaryRequest->request_month}}</td>
                                                        <td>{{$advanceSalaryRequest->request_year}}</td>
                                                        <td>
                                                            <?php 
                                                                $advanceSalaryRequestComments = DB::table('advance_salary_request_comments')
                                                                                        ->select('app_comment','permision_name')
                                                                                        ->where('advance_salary_request_id', $advanceSalaryRequest->advance_salary_request_id)
                                                                                        ->whereNotNull('app_comment')
                                                                                        ->get();
                                                            ?>
                                                            @foreach($advanceSalaryRequestComments as $leaveRequestComment)
                                                                @if(isset($leaveRequestComment->app_comment))
                                                                    {{$leaveRequestComment->app_comment}} - {{$leaveRequestComment->permision_name}};&nbsp;
                                                                @else
                                                                {{ 'No Comment' }}
                                                                @endif
                                                            @endforeach
                                                        </td>
                                                        <td>
                                                            <code>
                                                                <div class="col-auto">
                                                                    <a href="/uploads/salaryRequestDocument/{{$advanceSalaryRequest->request_file}}" target="-blank" class="btn btn-link btn-sm text-primary">
                                                                        <i class="fa fa-download"></i>
                                                                    </a>
                                                                    <a href="/uploads/salaryRequestDocument/{{$advanceSalaryRequest->request_file}}" target="-blank" class="text-primary fw-bold">{{$advanceSalaryRequest->upload_name}}</a>
                                                                </div>
                                                            </code>
                                                        </td>
                                                        <td>{{$advanceSalaryRequest->status}}</td>
                                                        <td>
                                                            @if($advanceSalaryRequest->deleted_at == null && $advanceSalaryRequest->status == 'SUBMITTED' && $advanceSalaryRequest->created_by == $user_id)
                                                                @can('Delete Advance Salary Request')
                                                                    <button type="button" onclick="deleteAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Advance Salary Request"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                                @endcan
                                                            @else
                                                                
                                                            @endif
                                                            @if(auth()->user()->can('HR Officer') && $advanceSalaryRequest->status === 'SUBMITTED')
                                                                @can('Approve Advance Salary Request')
                                                                    <button type="button" onclick="approvedAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='leaveRequestId' class="btn btn-info waves-effect waves-light" title="Approve Advance Salary Request">
                                                                        <i class="mdi mdi-check-circle-outline"></i>
                                                                    </button>&nbsp;
                                                                @endcan
                                                                @can('Denied Advance Salary Request')
                                                                    <button type="button" onclick="denyAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='leaveRequestId' class="btn btn-danger waves-effect waves-light" title="Deny Advance Salary Request">
                                                                        <i class="fa fa-ban" aria-hidden="true"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan

                                                            @elseif(auth()->user()->can('Chief Accountant') && $advanceSalaryRequest->status === 'APPROVED_BY_HR')
                                                                @can('Approve Advance Salary Request')
                                                                    <button type="button" onclick="approvedAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='leaveRequestId' class="btn btn-info waves-effect waves-light" title="Approve Advance Salary Request">
                                                                        <i class="mdi mdi-check-circle-outline"></i>
                                                                    </button>
                                                                    &nbsp;&nbsp;
                                                                
                                                                @endcan
                                                                @can('Denied Advance Salary Request')
                                                                    <button type="button" onclick="denyAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='leaveRequestId' class="btn btn-danger waves-effect waves-light" title="Deny Advance Salary Request">
                                                                        <i class="fa fa-ban" aria-hidden="true"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                            @elseif(auth()->user()->can('Director') && $advanceSalaryRequest->status === 'APPROVED_BY_CHIEF_ACCOUNTANT')
                                                                @can('Approve Advance Salary Request')
                                                                    <button type="button" onclick="approvedAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='leaveRequestId' class="btn btn-info waves-effect waves-light" title="Approve Advance Salary Request">
                                                                        <i class="mdi mdi-check-circle-outline"></i>
                                                                    </button>&nbsp;
                                                                @endcan
                                                                @can('Denied Advance Salary Request')
                                                                    <button type="button" onclick="denyAdvanceSalaryRequest('{{$advanceSalaryRequest->advance_salary_request_id}}')" id='leaveRequestId' class="btn btn-danger waves-effect waves-light" title="Deny Advance Salary Request">
                                                                        <i class="fa fa-ban" aria-hidden="true"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                            @else 
                                                            
                                                            @endif
                                                            @if((auth()->user()->can('HR Officer') || auth()->user()->can('Chief Accountant')) && $advanceSalaryRequest->status === 'APPROVED_BY_DIRECTOR')
                                                                <a class="btn btn-info waves-effect waves-light" 
                                                                    href="{{ route('advanceSalaryRequestPdfView', $advanceSalaryRequest->advance_salary_request_id) }}"  
                                                                    style="color: #fff;" title="Download Salary Slip">
                                                                        <i class="fa fa-print"></i>
                                                                </a>&nbsp;&nbsp;
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                                <?php $i = $i+1; $check = $advanceSalaryRequest->advance_salary_request_id;?>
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

        <div class="modal fade" id="advance-salary-request-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Advance Salary Request</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before Submitting The Form</strong>
                                <strong id="errorMsg"></strong>
                            </div>
                        </div><hr>

                        <form role="form" id="advancesalaryRequestForm" enctype="multipart/form-data" method="POST" action="">
                            @csrf
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="requestComment" class="form-label">Request Description <strong style="color:red;">*</strong></label>
                                        <textarea name="requestComment" id="requestComment" class="form-control" rows="8"></textarea>                                              

                                        <div class="error" id="requestCommentErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="request_file_name" class="form-label">Request File <strong style="color:red;">*</strong></label>
                                        <input type="file" name="request_file_name" class="form-control" id="requestFile"  placeholder="Select File">
                                        <div class="error" id="requestFileErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal">
                                    <i class="fa fa-times-circle" aria-hidden="true"></i> Close
                                </button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="advanceSalaryRequestSubmit" type="submit" dir="ltr" data-style="expand-left">
                                    <i class="fa fa-check-circle"></i> Save Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="view-advance-salary-request-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Advance Salary Request Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindAdvanceSalaryRequestModatData">
                                 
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
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js')}}"></script>

        <!-- third party js ends -->
        
        <script src="{{asset('assets/adminAssets/libs/selectize/js/standalone/selectize.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/mohithg-switchery/switchery.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>

        <!-- Init js-->
        <script src="{{asset('assets/adminAssets/js/pages/form-advanced.init.js')}}"></script>
        <!-- Tickets js -->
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

            $(document).on('click', '#requestComment', function(e){
                printError("requestCommentErr", "");
            });
            $(document).on('click', '#requestFile', function(e){
                printError("requestFileErr", "");
            });

            $(document).on('click', '#advanceSalaryRequestSubmit', function(e){
                e.preventDefault();

                let requestComment = document.getElementById("requestComment").value;
                let requestFile = document.getElementById("requestFile").value;

                let flag1 = flag2 = true;

                var regexPdf = [".pdf", ".pdf"];

                requestFilePdf = requestFile.substring(requestFile.lastIndexOf('.'));

                if (requestComment === "") {
                    printError("requestCommentErr", "Please Enter Request Comment *");
                    flag1 = false;
                }
                else if(requestFilePdf == "")
                {
                    printError("requestFileErr", "Please Upload Request file*");
                    flag2 = false;
                }
                else if(regexPdf.indexOf(requestFilePdf) < 0)
                {
                    printError("requestFileErr", "Upload file extension is Invalid, Pleease Upload pdf file*");
                    flag2 = false;
                }
                else if(requestFilePdf != ""){
                    let files=$('#requestFile')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("requestFileErr", "Uploaded file exceed maximum size 1MB"); 
                            flag2 = false;
                        }
                    } 
                }

                if (flag1 && flag2) {
                    let formData = new FormData($('#advancesalaryRequestForm')[0]);

                    $("#overlay").fadeIn(300); // optional loading screen

                    $.ajax({
                        url: "{{ route('addAdvanceSalaryRequest') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response){
                            $('#advance-salary-request-modal').modal('hide');

                            if (response.statusCode === 201) {
                                swal({
                                    title: "Good job!",
                                    text: "Advance Salary Request Saved Successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            } 
                            else if (response.statusCode === 404) {
                                $('#advance-salary-request-modal').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "No data found, Fail to save Advance Salary Request",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if (response.statusCode === 400) {
                                $('#advance-salary-request-modal').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Request Fail, You have already request advance salary for this month",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else {
                                $('#advance-salary-request-modal').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Internal server error",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response){
                            $('#advance-salary-request-modal').modal('hide');
                            swal("Error!", "Something went wrong. Please try again.", "error");
                        }
                    });
                }
            });
            
            //Delete Advance Salary Request 
            function deleteAdvanceSalaryRequest(advanceSalaryRequestId) {
                $('#view-staff-more-details-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');
                swal({
                title: "Are you sure?",
                text: "You want to deleted the Request !",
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
                            url: "{{ route('deleteAdvanceSalaryRequest') }}",
                            type: "POST",
                            dataType: "html",
                            data: {advanceSalaryRequestId:advanceSalaryRequestId, comment:comment,_token},
                            success: function(response){
                                if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Denied !",
                                        text: "The staff deduction has been deleted successfully !.",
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
                                        text: "The staff deduction has been deleted successfully.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                    });
                                }
                                else
                                {
                                    swal("Error", "Failed to deny the staff deduction", "error");
                                }
                            },
                            error: function(response) {
                            }
                        });
                    }
                })
            }

            //view salary slip detail data
            function viewPayrollDetailFunction(userId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                let url = "{{ route('salarySlipMore', ':id') }}";
                let urls = url.replace(':id', encodeURIComponent(userId));

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        if (response.statusCode === 200) {
                            let temp = "";

                            // Check if advanceSalaryRequests exist
                            if (response.advanceSalaryRequests.length === 0) {
                                $("div#bindPayrolModatData").html("<p>No payroll records found.</p>");
                                return;
                            }

                            // Begin modal content
                            temp += "<div class='modal-body'>";
                            temp += "<div class='row'>";
                            temp += "<div class='col-md-12 d-none d-lg-block pt-3 text-center'>";

                            if (response.organization[0]['organization_logo'] != null) {
                                temp += "<img alt='Organization Logo' src='/uploads/organizationDocuments/" + response.organization[0]['organization_logo'] + "' class='img-circle img-responsive' width='10%'>";
                            }

                            temp += "<center>";
                            temp += "<h3>" + response.organization[0]['organization_name'] + "</h3>";
                            temp += "<p>Address: " + response.organization[0]['organization_address'] + "</p>";
                            temp += "<p>Phone: " + response.organization[0]['organization_phone_no'] + ", Email: " + response.organization[0]['organization_email'] + "</p>";
                            temp += "</center>";
                            temp += "</div></div><hr>";

                            temp += "<h3 style='text-align: center; text-decoration: underline;'>RE: REQUEST FOR MONTH SALARY " + response.activityName.toUpperCase()  + "</h3>";
                            temp += "<h4>" + response.organization[0]['organization_name'] + " - " + response.organization[0]['org_bank_account'] + "</h4>";
                            temp += "<h5>Please pay the following staff salaries for the month of " + response.activityName + ".</h5>";
                            temp += "</div>";

                            // Table section
                            temp += "<div class='modal-body'>";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead>";
                            temp += "<tr class='modalTable'>";
                            temp += "<th>Full Name</th>";
                            temp += "<th>Account No</th>";
                            temp += "<th>Bank Name</th>";
                            temp += "<th>Salary Amount</th>";
                            temp += "</tr>";
                            temp += "</thead><tbody>";

                            $.each(response.advanceSalaryRequests, function(index, value) {
                                const salaryAmount = parseFloat(value.salary_amount) || 0;
                                const stipendPercent = parseFloat(value.stipend_percent) || 0;
                                const hsfPercent = parseFloat(value.hsf_percent) || 0;
                                const ssfPercent = parseFloat(value.ssf_percent) || 0;
                                const taxPercent = parseFloat(value.tax_percent) || 0;

                                const stipendSalary = (salaryAmount * stipendPercent / 100);
                                const hsfDeduction = (salaryAmount * hsfPercent / 100);
                                const ssfDeduction = (salaryAmount * ssfPercent / 100);
                                const taxDeduction = (salaryAmount * taxPercent / 100);
                                const afterDeduction = salaryAmount - (hsfDeduction + ssfDeduction + taxDeduction);
                                const finalySalary = afterDeduction + stipendSalary;

                                temp += "<tr>";
                                temp += "<td><code>" + value.first_name + " " + value.middle_name + " " + value.last_name + "</code></td>";
                                temp += "<td><code>" + value.bank_account_no + "</code></td>";
                                temp += "<td><code>" + value.bank_name + "</code></td>";
                                temp += "<td><code>" + Number(finalySalary.toFixed(2)).toLocaleString()  + " " + value.unit   + "</code></td>";
                                temp += "</tr>";
                            });

                            temp += "</tbody></table>";
                            temp += "</div>";

                            // Footer with close button
                            temp += "<div class='text-end'>";
                            temp += "<button type='button' id='closedModal' class='btn btn-md float-left' data-bs-dismiss='modal'>";
                            temp += "<i class='fa fa-times-circle' aria-hidden='true'></i> Close";
                            temp += "</button>";
                            temp += "</div>";

                            $("div#bindPayrolModatData").html(temp);
                        } else {
                            console.error("Unexpected response:", response);
                            $("div#bindPayrolModatData").html("<p class='text-danger'>Failed to load salary slip data.</p>");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching data:", error);
                        $("div#bindPayrolModatData").html("<p class='text-danger'>Error loading salary slip data.</p>");
                    }
                });
            }

            //Advance Salary Request Approver
            function approvedAdvanceSalaryRequest(advanceSalaryRequestId) {
                $('#view-activity-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');
                swal({
                title: "Are you sure?",
                text: "The advance salary request will be approved !",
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
                            url: "{{ route('approvedAdvanceSalaryRequest') }}",
                            type: "POST",
                            dataType: "html",
                            data: {advanceSalaryRequestId: advanceSalaryRequestId, comment:comment,_token},
                            success: function(response){
                                if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Approved !",
                                        text: "The advance salary request has been approved successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                    });
                                }else if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Approved !",
                                        text: "The advance salary request has been approved successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                    });
                                }
                                else
                                {
                                    swal("Error", "Unauthorized, Failed to approve the advance salary request", "error");
                                }
                            },
                            error: function(response) {
                            }
                        });
                    }
                })
            }

            //Advance Salary Request Denied
            function denyAdvanceSalaryRequest(advanceSalaryRequestId) {
                $('#view-activity-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');
                swal({
                title: "Are you sure?",
                text: "The leave reques will be Deny !",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, Deny !",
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
                            url: "{{ route('denyAdvanceSalaryRequest') }}",
                            type: "POST",
                            dataType: "html",
                            data: {advanceSalaryRequestId: advanceSalaryRequestId, comment:comment,_token},
                            success: function(response){
                                if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Approved !",
                                        text: "The advance salary request has been deny successfully !.",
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
                                        text: "The advance salary request has been deny successfully !.",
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
                                    swal("Error", "Unauthorized, Failed to deny the advance salary request", "error");

                                }
                            },
                            error: function(response) {
                            }
                        });
                    }
                })
            }

        </script>
    @endsection
