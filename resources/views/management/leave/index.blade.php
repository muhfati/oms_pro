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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Employment</a></li>
                                 <li class="breadcrumb-item active">Leave</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Leave</h4>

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
                            <strong>Leave :</strong> Leave Management.
                        </div>
                    </div>
                @endif
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-sm-4">
                                    <h3 class="header-title mb-4">Manage Leave</h3>
                                </div>
                                @if(auth()->user()->can('Create Leave Request'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <button type="button" id="addLeave" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#leave-request-name">
                                                <i class="mdi mdi-plus-circle"></i> Add Leave
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                    <thead>
                                    <tr>
                                        <th>S/No</th>
                                        <th>Full Name</th>
                                        <th>Leave Type</th>
                                        <th>Allowance</th>
                                        <th>Days</th>
                                        <th>Comments</th>
                                        <th>Proposal Acting Staff</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($leaveRequests as $leaveRequest)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$leaveRequest->first_name}}&nbsp;{{$leaveRequest->middle_name}}&nbsp;{{$leaveRequest->last_name}}</td>
                                                <td>{{$leaveRequest->leave_type_name}}</td>
                                                <td>{{number_format($leaveRequest->leave_allowance)}} {{$leaveRequest->unit}}</td>
                                                <td>{{$leaveRequest->number_of_day}}</td>
                                                <td>
                                                    <?php 
                                                        $leaveRequestComments = DB::table('leave_comments')
                                                                                ->select('app_comment','permision_name')
                                                                                ->where('leave_request_id', $leaveRequest->leave_request_id)
                                                                                ->whereNotNull('app_comment')
                                                                                ->get();
                                                    ?>
                                                     @foreach($leaveRequestComments as $leaveRequestComment)
                                                        @if(isset($leaveRequestComment->app_comment))
                                                            {{$leaveRequestComment->app_comment}} - {{$leaveRequestComment->permision_name}};&nbsp;
                                                        @else
                                                           {{ 'No Comment' }}
                                                        @endif
                                                    @endforeach
                                                </td>
                                                <td>{{$leaveRequest->acting_first}}&nbsp;{{$leaveRequest->acting_middle}}&nbsp;{{$leaveRequest->acting_last}}</td>

                                                <td>{{$leaveRequest->status}}</td>
                                                <td>
                                                    @if($leaveRequest->deleted_at == null)

                                                        @if(auth()->user()->can('Head of Department') && $leaveRequest->status === 'SUBMITTED' && $leaveRequest->created_by != auth()->user()->id) 
                                                            @can('Approve Leave Request')
                                                                <button type="button" onclick="approvedLeaveRequest('{{$leaveRequest->leave_request_id}}')" id='leaveRequestId' class="btn btn-info waves-effect waves-light" title="Approve Leave Request">
                                                                    <i class="mdi mdi-check-circle-outline"></i>
                                                                </button>&nbsp;
                                                            @endcan
                                                            @can('Denied Leave Request')
                                                                <button type="button" onclick="denyLeaveRequest('{{$leaveRequest->leave_request_id}}')" id='leaveRequestId' class="btn btn-danger waves-effect waves-light" title="Deny Leave Request">
                                                                    <i class="fa fa-ban" aria-hidden="true"></i>
                                                                </button>&nbsp;&nbsp;
                                                            @endcan
                                                        @elseif(auth()->user()->can('HR Officer') && ($leaveRequest->status === 'APPROVED_BY_HEAD_OF_DEPARTMENT' || $leaveRequest->status === 'SUBMITTED') && $leaveRequest->created_by != auth()->user()->id)
                                                            @can('Approve Leave Request')
                                                                <button type="button" onclick="approvedLeaveRequest('{{$leaveRequest->leave_request_id}}')" id='leaveRequestId' class="btn btn-info waves-effect waves-light" title="Approve Leave Request">
                                                                    <i class="mdi mdi-check-circle-outline"></i>
                                                                </button>&nbsp;
                                                            @endcan
                                                            @can('Denied Leave Request')
                                                                <button type="button" onclick="denyLeaveRequest('{{$leaveRequest->leave_request_id}}')" id='leaveRequestId' class="btn btn-danger waves-effect waves-light" title="Deny Leave Request">
                                                                    <i class="fa fa-ban" aria-hidden="true"></i>
                                                                </button>&nbsp;&nbsp;
                                                            @endcan

                                                        @elseif(auth()->user()->can('Director') && ($leaveRequest->status === 'APPROVED_BY_HR' || $leaveRequest->status === 'SUBMITTED') && $leaveRequest->created_by != auth()->user()->id)
                                                            @can('Approve Leave Request')
                                                                <button type="button" onclick="approvedLeaveRequest('{{$leaveRequest->leave_request_id}}')" id='leaveRequestId' class="btn btn-info waves-effect waves-light" title="Approve Leave Request">
                                                                    <i class="mdi mdi-check-circle-outline"></i>
                                                                </button>&nbsp;
                                                            @endcan
                                                            @can('Denied Leave Request')
                                                                <button type="button" onclick="denyLeaveRequest('{{$leaveRequest->leave_request_id}}')" id='leaveRequestId' class="btn btn-danger waves-effect waves-light" title="Deny Leave Request">
                                                                    <i class="fa fa-ban" aria-hidden="true"></i>
                                                                </button>&nbsp;&nbsp;
                                                            @endcan
                                                        @else
                                                            @if($leaveRequest->status === 'SUBMITTED' && auth()->user()->can('Staff Officer') )
                                                                @can('Delete Leave Request')
                                                                    <button type="button" onclick="leaveRequestBlockFunction('{{$leaveRequest->leave_request_id}}')" id='leaveRequestId' class="btn btn-danger waves-effect waves-light" title="Delete Leave Request"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                                @endcan
                                                            @endif
                                                        @endif
                                                    @else
                                                       
                                                    @endif
                                                </td>
                                            </tr>
                                            <?php $i = $i+1;?>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- container -->

        <!-- start empoyer modal form -->
        <div class="modal fade" id="leave-request-name" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Leave Request Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="leaveRequestForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class='row'>
                                <div class='col-12' style="color:#005cbf;font-size: 15px">
                                    <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                    
                                </div>
                            </div><hr>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="leaveTypeId" class="form-label">Leave Type<strong style="color:red;">*</strong></label>
                                        <select name="leave_condition_id" id="leaveTypeId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="leaveTypeIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="contact_on_live" class="form-label">Contact on Leave <strong style="color:red;">*</strong></label>
                                        <input type="text" name="contact_on_live" class="form-control" id="contactOnLive"  placeholder="Enter Contact on Live">
                                        <div class="error" id="contactOnLiveErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="proposal_start_date" class="form-label">Start Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="proposal_start_date" class="form-control" id="startDate"  placeholder="Enter Start Date"  min="<?php echo date('Y-m-d', strtotime('+1 days')); ?>">
                                        <div class="error" id="startDateErr" style="color:red;"></div>
                                        
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="proposal_end_date" class="form-label">End Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="proposal_end_date" class="form-control" id="endDate"  placeholder="Enter End Date" min="<?php echo date('Y-m-d', strtotime('+2 days')); ?>">
                                        <div class="error" id="endDateErr" style="color:red;"></div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="selectStaffId" class="form-label">Select Acting Staff <strong style="color:red;">*</strong></label>
                                        <select name="selectStaffId" id="selectStaffId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectStaffIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="leaveRequestSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        <form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit user modal -->
        <div class="modal fade" id="view-leave-type-more-details-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All Leave Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="binleaveRequestModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit users modal -->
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
        <script src="{{asset('assets/adminAssets/libs/select2/js/select2.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>

        <!-- Init js-->
        <script src="{{asset('assets/adminAssets/js/pages/form-advanced.init.js')}}"></script>
        <!-- Tickets js -->
        <script src="{{asset('assets/adminAssets/js/pages/tickets.js')}}"></script>

        <script language="JavaScript" type="text/javascript">
            

            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                }
            })

            // View all leave condition and display in form
            $(document).on('click','#addLeave',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getLeaveTypeCondition",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select name=\"leave_condition_id\"class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Leave Type</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['leave_condition_id']+"\">"+ response[prop]['leave_type_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#leaveTypeId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all Organization staff and display in form
            $(document).on('click','#addLeave',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getDepartmentStaff",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        console.log(response);
                        var temp = '';
                        temp +="<select name=\"user_id\"class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Acting Staff</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['user_id']+"\">"+ response[prop]['first_name'] + " "+ response[prop]['middle_name'] + " "+ response[prop]['last_name'] +" -"+ response[prop]['phone_no'] +" -"+ response[prop]['title'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectStaffId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('change', '#leaveTypeId', function(e){
                printError("leaveTypeIdErr", "");
            });
            $(document).on('change', '#startDate', function(e){
                printError("startDateErr", "");
            });
            $(document).on('change', '#endDate', function(e){
                printError("endDateErr", "");
            });
            $(document).on('click', '#contactOnLive', function(e){
                printError("contactOnLiveErr", "");
            });

            // Leave details validation
            $(document).on('click', '#leaveRequestSubmit', function(e){
                e.preventDefault();

                var leaveTypeId = document.getElementById("leaveTypeId").value;
                var startDate = document.getElementById("startDate").value;
                var endDate = document.getElementById("endDate").value;
                var contactOnLive = document.getElementById("contactOnLive").value;

                let flag1 = flag2 = flag3 = flag4 = true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;

                if(leaveTypeId == "")
                {
                    printError("leaveTypeIdErr", "Please Select Leave Type *");
                    flag1 = false;
                }
                else if(contactOnLive == "")
                {
                    printError("contactOnLiveErr", "Please Enter Phone No *");
                    flag2 = false;
                }
                else if(regexPhone.test(contactOnLive) === false && regexPhone1.test(contactOnLive) === false) {
                    printError("contactOnLiveErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag2 = false;
                }
                else if(startDate == "")
                {
                    printError("startDateErr", "Please Enter Start Date *");
                    flag3 = false;
                }
                else if(endDate == "")
                {
                    printError("endDateErr", "Please Enter Start Date  *");
                    flag4 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#leaveRequestForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "{{ route('storeLeaveRequest') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#leave-request-name').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Leave Request Saved Successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#leave-request-name').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Inernal Server Error, Fail save leave type ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 400)
                            {
                                $('#leave-request-name').modal('hide');
                                swal({
                                        title: "Not Found !",
                                        text: "No data found",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#leave-request-name').modal('hide');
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

            // Employment Type block data
            function leaveRequestBlockFunction(leaveRequestID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('destroyLeaveRequests',':id') }}";
                url = url.replace(':id',leaveRequestID);
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to recover this imaginary file!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes, Block it !",
                    cancelButtonText: "No, cancel !",
                    closeOnConfirm: false,
                    showLoaderOnConfirm: true,
                    closeOnCancel: false
                    },
                    function(isConfirm){
                        if (isConfirm) {
                            $.ajax({
                                type:'DELETE',
                                url:url,
                                dataType: 'json',
                                data:{leaveRequestID : leaveRequestID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Leave Request Deleted Succefully !.",
                                            type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                                location.reload();
                                            }
                                        });
                                    
                                    }else{
                                        swal({
                                        title: "Error!",
                                        text: "You are not authorized.",
                                        type: "error"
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

            //Leave Request Approver
            function approvedLeaveRequest(leaveRequestId) {
                $('#view-activity-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');
                swal({
                title: "Are you sure?",
                text: "The leave reques will be approved !",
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
                            url: "{{ route('approvedLeaveRequest') }}",
                            type: "POST",
                            dataType: "html",
                            data: {leaveRequestId: leaveRequestId, comment:comment,_token},
                            success: function(response){
                                if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Approved !",
                                        text: "The leave request has been approved successfully !.",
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
                                        text: "The leave request has been approved successfully !.",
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
                                    swal("Error", "Unauthorized, Failed to approve the leave request", "error");

                                }
                            },
                            error: function(response) {
                            }
                        });
                    }
                })
            }

            //Leave Request Denied
            function denyLeaveRequest(leaveRequestId) {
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
                            url: "{{ route('denyLeaveRequest') }}",
                            type: "POST",
                            dataType: "html",
                            data: {leaveRequestId: leaveRequestId, comment:comment,_token},
                            success: function(response){
                                if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Deny !",
                                        text: "The leave request has been denied successfully !.",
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
                                        title: "Deny !",
                                        text: "The leave request has been denied successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            // window.location.href= response['route'];
                                            location.reload();
                                        }
                                    });
                                }
                                else if(response === '{"statusCode":401}')
                                {
                                    swal("Error", "Unauthorized, Failed to denied the leave request", "error");
                                }
                                else
                                {
                                    swal("Error", "Internal Server Error, Failed to denied the leave request", "error");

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
