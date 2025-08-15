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
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Setup</a></li>
                                <li class="breadcrumb-item active">Leave Types</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Leave Type</h4>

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
                            <strong>Leave Type :</strong> Leave Type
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
                                    <h3 class="header-title mb-4">Manage Leave Type</h3>
                                </div>
                                @if(auth()->user()->can('Create Leave Type'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <!-- <a href="{{asset('Leaves/template/leave_type.xlsx')}}" class="text-muted fw-bold"><i class='fa fa-upload'></i> Download Template</a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#upload-type-modal">
                                                <i class="mdi mdi-plus-circle"></i> Leave Leave Type
                                            </button>
                                            &nbsp;&nbsp; -->
                                            <button type="button" id="addLeaveType" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#leave-type-name">
                                                <i class="mdi mdi-plus-circle"></i> Add Leave Type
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
                                        <th>Leave Type Name</th>
                                        <th>Leave Type Code</th>
                                        <th>Allowance</th>
                                        <th>Number of Days</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1;  $user_id = auth()->user()->id;?>
                                        @foreach($leaveTypes as $leaveType)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$leaveType->leave_type_name}}</td>
                                                <td>{{$leaveType->leave_type_code}}</td>
                                                <td>{{number_format($leaveType->leave_allowance)}} {{$leaveType->unit}}</td>
                                                <td>{{$leaveType->number_of_day}}</td>
                                                <td>{{$leaveType->first_name}}&nbsp;{{$leaveType->last_name}}</td>
                                                <td>
                                                    @if($leaveType->deleted_at == null)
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
                                                    @if($leaveType->deleted_at == null  && $leaveType->created_by == $user_id)
                                                       
                                                        <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewLeaveTypeDetailFunction('{{$leaveType->leave_condition_id}}')" data-bs-toggle="modal" data-bs-target="#view-leave-type-more-details-model" title="View More">
                                                        <i class="mdi mdi-eye"></i></button>&nbsp;&nbsp;
                                                        @can('Delete Leave Type')
                                                            <button type="button" onclick="leaveTypeBlockFunction('{{$leaveType->leave_type_id}}')" id='leaveTypeId' class="btn btn-danger waves-effect waves-light" title="Block Upload Type" title="Edit Employment Type"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @if($leaveType->created_by == $user_id)
                                                            @can('Delete Leave Type')
                                                                <button type="button" onclick="leaveTypeUnBlockFunction('{{$leaveType->leave_type_id}}')" id='leaveTypeId' class="btn btn-success waves-effect waves-light" title="UnBlock Employment Type"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                            @endcan
                                                        @endif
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

        <!--start leaveType detail Modal -->
        <div class="modal fade" id="upload-type-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Leave Type</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="uploadLeaveTypeForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Leave Type<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="leaveType" >
                                <div class="error" id="leaveTypeErr" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="UploadLeaveTypeSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!--end leaveType detail Modal -->

         <!-- start empoyer modal form -->
         <div class="modal fade" id="leave-type-name" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Leave Type Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="leaveTypeForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class='row'>
                                <div class='col-12' style="color:#005cbf;font-size: 15px">
                                    <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                    
                                </div>
                            </div><hr>
                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="leaveTypeId" class="form-label">Leave Type<strong style="color:red;">*</strong></label>
                                        <select name="leave_type_id" id="leaveTypeId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="leaveTypeIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="leave_allowance" class="form-label">Leave Allowance <strong style="color:red;">*</strong></label>
                                        <input type="number" name="leave_allowance" class="form-control" id="leaveAllowance"  placeholder="Enter Leave Allowance">
                                        <div class="error" id="leaveAllowanceErr" style="color:red;"></div>
                                        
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
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="number_of_day" class="form-label">Number Of Day <strong style="color:red;">*</strong></label>
                                        <input type="number" name="number_of_day" class="form-control" id="numberOfDay"  placeholder="Enter Number Of Day">
                                        <div class="error" id="numberOfDayErr" style="color:red;"></div>
                                        
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Select Request Path <strong style="color:red;">*</strong></label>
                                        <select id="selectRequestPath" class="form-control select2 select2-multiple" data-toggle="select2" data-width="100%" multiple="multiple" data-placeholder="Choose ..." name="leave_path[]">

                                        </select>
                                        <div class="error" id="selectRequestPathErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="leaveTypeSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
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
                        <h4 class="modal-title" id="myCenterModalLabel">All Leave Type Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="binLeaveTypeModatData">
                                 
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

            //close and refresh Activity 
            $(document).on('click', '#closedModal', function(e){
                location.reload();
            });

            // View all permission and display in form
            $(document).on('click','#addLeaveType',function(){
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
                                    temp +="<option value=\""+response[prop]['name']+"\">"+ response[prop]['name'] +"</option>";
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
            $(document).on('click','#addLeaveType',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getLeaveType",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select name=\"leave_type_id\"class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Leave Type</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['leave_type_id']+"\">"+ response[prop]['leave_type_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#leaveTypeId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

           
            $(document).on('change', '#leaveType', function(e){
                printError("leaveTypeErr", "");
            });

            //Upload Leave Type validation
            $(document).on('click', '#UploadLeaveTypeSubmit', function(e){
                e.preventDefault();

                var leaveType = document.getElementById("leaveType").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                leaveTypeExcel = leaveType.substring(leaveType.lastIndexOf('.'));
                if(leaveType == "")
                {
                    printError("leaveTypeErr", "Please Leave Type File *");
                    flag = false;
                }
                else if(regex.indexOf(leaveTypeExcel) < 0)
                {
                    
                    printError("leaveTypeErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#uploadLeaveTypeForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-leaveType') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#upload-type-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Leave Type Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                          location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#upload-type-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Some information Already Exist",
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
                                $('#upload-type-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not Authorized",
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
            
            $(document).on('change', '#leaveTypeId', function(e){
                printError("leaveTypeIdErr", "");
            });
            $(document).on('click', '#leaveAllowance', function(e){
                printError("leaveAllowanceErr", "");
            });
            $(document).on('click', '#numberOfDay', function(e){
                printError("numberOfDayErr", "");
            });
            $(document).on('change', '#siUnit', function(e){
                printError("siUnitErr", "");
            });
            $(document).on('change', '#selectRequestPath', function(e){
                printError("selectRequestPathErr", "");
            });

            // Leave type details validation
            $(document).on('click', '#leaveTypeSubmit', function(e){
                e.preventDefault();

                var leaveTypeId = document.getElementById("leaveTypeId").value;
                var leaveAllowance = document.getElementById("leaveAllowance").value;
                var numberOfDay = document.getElementById("numberOfDay").value;
                var siUnit = document.getElementById("siUnit").value;
                var selectRequestPath = document.getElementById("selectRequestPath").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = true; 

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(leaveTypeId == "")
                {
                    printError("leaveTypeIdErr", "Please Select Leave Type *");
                    flag1 = false;
                }
                else if(leaveAllowance == "")
                {
                    printError("leaveAllowanceErr", "Please Enter Leave Allowance *");
                    flag2 = false;
                }
                else if(numberOfDay == "")
                {
                    printError("numberOfDayErr", "Please Enter Number Of Day *");
                    flag3 = false;
                }
                else if(siUnit == "")
                {
                    printError("siUnitErr", "Please Select Unit *");
                    flag4 = false;
                }
                else if(selectRequestPath == "")
                {
                    printError("selectRequestPathErr", "Please select Request Path *");
                    flag5 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#leaveTypeForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "{{ route('insert-leaveType') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#leave-type-name').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Leave Type Saved Successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                          location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#leave-type-name').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Inernal Server Error, Fail save leave type ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            // window.location.href= response['route'];
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 400)
                            {
                                $('#add-project-activity-modal').modal('hide');
                                swal({
                                        title: "Not Found !",
                                        text: "No data found",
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
                                $('#add-project-activity-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not authorized",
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

            // Employment Type block data
            function leaveTypeBlockFunction(leaveTypeID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-leaveType',':id') }}";
                url = url.replace(':id',leaveTypeID);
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
                                data:{leaveTypeID : leaveTypeID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Leave Type Blocked Succefully !.",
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

            // Employment Type unblock data
            function leaveTypeUnBlockFunction(leaveTypeID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-leaveType',':id') }}";
                urls = url.replace(':id',leaveTypeID);
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to recover this imaginary file!",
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
                                url:urls,
                                dataType: 'json',
                                data:{leaveTypeID : leaveTypeID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Leave Type Activated Succefully !.",
                                            type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                              location.reload();
                                            }
                                        });

                                    }else if(response['statusCode'] === 500){
                                        swal({
                                        title: "Error!",
                                        text: "Inertnal Server Error.",
                                        type: "error"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                              location.reload();
                                            }
                                        }); 
                                    }
                                    else
                                    {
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

             //project edit data
             function viewLeaveTypeDetailFunction(leave_condition_id) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                var url = "{{ route('getLeaveTypeDetails', ':id') }}";
                var urls = url.replace(':id', leave_condition_id);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        // console.log(response); 

                        if (response.statusCode === 200) {
                            var temp = "";

                            temp += "<div class='modal-body'>";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead><tr class='modalTable'>";
                            temp += "<th>Leave Type Name</th><th>Leave Type Code</th><th>Allowance</th><th>Number of Days</th><th>Created By</th>";
                            temp += "</tr></thead><tbody>";

                            $.each(response.leaveTypes, function(index, value) {
                                temp += "<tr>";
                                temp += "<td>" + value.leave_type_name + "</td>";
                                temp += "<td>" + value.leave_type_code + "</td>";
                                temp += "<td>" + Number(value.leave_allowance).toLocaleString() + " TZS</td>";
                                temp += "<td>" + value.number_of_day + "</td>";
                                temp += "<td>" + value.first_name + " " + value.last_name + "</td>";
                                temp += "</tr>";
                            });

                            temp += "</tbody></table></div>";

                            temp += "<div class='modal-body'>";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead><tr class='modalTable'><th>Path Name</th><th>Sequence</th></tr></thead><tbody>";

                            $.each(response.leaveRequestPaths, function(index, value) {
                                temp += "<tr><td>" + value.permision_name + "</td>";
                                temp += "<td>" + value.sequence + "</td></tr>";
                            });

                            temp += "</tbody></table></div>";
                            temp+= "<div class=\"text-end\">";
                                temp+= "<button type=\"button\" id=\"closedModal\" class=\"btn btn-md float-left\" data-bs-dismiss=\"modal\">";
                                        temp+= "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close";
                                temp+= "</button>";
                            temp+= "</div>";
                            
                            $("div#binLeaveTypeModatData").html(temp);
                        } else {
                            console.error("Unauthorized access or unexpected response:", response);
                        }
                    },
                    error: function(response) {
                        console.error("Error fetching data:", response);
                    }
                });
            }

        </script>
    @endsection
