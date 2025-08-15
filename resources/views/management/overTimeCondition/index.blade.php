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
                                <li class="breadcrumb-item active">Over Time Conditions</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Over Time Condition</h4>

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
                            <strong>Over Time Condition :</strong> Over Time Condition Management.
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
                                    <h3 class="header-title mb-4">Manage Over Time Condition</h3>
                                </div>
                                @if(auth()->user()->can('Create Over Time Condition'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <a href="{{asset('uploads/template/over_time_condition.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Download Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#upload-type-modal">
                                                <i class='fa fa-upload'></i> Upload Over Time Condition
                                            </button>
                                            &nbsp;&nbsp;
                                            <button type="button" id="addOverTimeCondition" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#upload-type-name">
                                                <i class="mdi mdi-plus-circle"></i> Add Over Time Condition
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
                                        <th>Over Time Code</th>
                                        <th>Over Time Percentage </th>
                                        <th>Over Time hour </th>
                                        <th>Organization Name</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1;  $user_id = auth()->user()->id;?>
                                        @foreach($overTimeConditions as $overTimeCondition)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$overTimeCondition->over_time_code}}</td>
                                                <td>{{$overTimeCondition->over_time_percentage}}</td>
                                                <td>{{$overTimeCondition->over_time_hour}}</td>
                                                <td>{{$overTimeCondition->organization_name}}</td>
                                                <td>{{$overTimeCondition->first_name}}&nbsp;{{$overTimeCondition->last_name}}</td>
                                                <td>
                                                    @if($overTimeCondition->deleted_at == null)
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
                                                    @if($overTimeCondition->deleted_at == null && $overTimeCondition->created_by == $user_id)
                                                        @can('Update Over Time Condition')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" onclick="overTimeConditionEditFunction('{{$overTimeCondition->over_time_condition_id}}')" data-bs-toggle="modal" data-bs-target="#edit-upload-type-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Over Time Condition')
                                                            <button type="button" onclick="overTimeConditionBlockFunction('{{$overTimeCondition->over_time_condition_id}}')" id='overTimeConditionId' class="btn btn-danger waves-effect waves-light" title="Block Over Time Condition" title="Edit Employment Type"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @if($leaveoverTimeConditionType->created_by == $user_id)
                                                            @can('Delete Over Time Condition')
                                                                <button type="button" onclick="overTimeConditionUnBlockFunction('{{$overTimeCondition->over_time_condition_id}}')" id='overTimeConditionId' class="btn btn-success waves-effect waves-light" title="UnBlock Employment Type"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

        <!--start overTimeCondition detail Modal -->
        <div class="modal fade" id="upload-type-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Over Time Condition</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="overTimeConditionForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Over Time Condition<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="overTimeCondition" >
                                <div class="error" id="overTimeConditionErr" style="color:red;"></div>
                                <div class="error" id="backendError" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="overTimeConditionSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!--end overTimeCondition detail Modal -->

         <!-- start empoyer modal form -->
         <div class="modal fade" id="upload-type-name" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Over Time Condition Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                
                            </div>
                        </div><hr>
                        <div class='row'>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="over_time_code" class="form-label">Over Time Code <strong style="color:red;">*</strong></label>
                                    <input type="text" name="over_time_code" class="form-control" id="overTimeCode"  placeholder="Enter Over Time Code">
                                    <div class="error" id="overTimeCodeErr" style="color:red;"></div>
                                    <div class="error" id="backEndError" style="color:red;"></div>
                                    
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="over_time_percentage" class="form-label">Over Time Amount <strong style="color:red;">*</strong></label>
                                    <input type="numberAmount" name="over_time_percentage" class="form-control" id="overTimePercentage"  placeholder="Enter Over Time Amount">
                                    <div class="error" id="overTimePercentageErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="over_time_hour" class="form-label">Over Time Hour <strong style="color:red;">*</strong></label>
                                    <input type="text" name="over_time_hour" class="form-control" id="overTimeHour"  placeholder="Enter Over Time Hour">
                                    <div class="error" id="overTimeHourErr" style="color:red;"></div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="saveOverTimeConditionSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit overTimeCondition modal -->
        <div class="modal fade" id="edit-upload-type-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Employment Type</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit overTimeCondition modal -->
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

            $(document).on('click', '#overTimeConditionSubmit', function(e){
                printError("backEndError", "");
            });

            //Upload Over Time Condition validation
            $(document).on('click', '#overTimeConditionSubmit', function(e){
                e.preventDefault();

                var overTimeCondition = document.getElementById("overTimeCondition").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                overTimeConditionExcel = overTimeCondition.substring(overTimeCondition.lastIndexOf('.'));
                if(overTimeCondition == "")
                {
                    printError("overTimeConditionErr", "Please Over Time Condition File *");
                    flag = false;
                }
                else if(regex.indexOf(overTimeConditionExcel) < 0)
                {
                    
                    printError("overTimeConditionErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#overTimeConditionForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-overTimeCondition') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#admin-hierarchy-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Over Time Condition Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="Internal Server Error, Some Over Time Condition Already Exist, Check Uploaded Excel File Data";
                                temp+="</div>";
                                $("#backendError").html(temp);
                            }
                            else
                            {
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="You are not authorized";
                                temp+="</div>";
                                $("#backendError").html(temp);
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

            $(document).on('click', '#overTimeCode', function(e){
                printError("overTimeCodeErr", "");
            });

            $(document).on('click', '#overTimePercentage', function(e){
                printError("overTimePercentageErr", "");
            });
            $(document).on('click', '#overTimeHour', function(e){
                printError("overTimeHourErr", "");
            });

            // Over Time Condition details validation
            $(document).on('click', '#saveOverTimeConditionSubmit', function(e){
                e.preventDefault();

                var overTimeCode = document.getElementById("overTimeCode").value;
                var overTimePercentage = document.getElementById("overTimePercentage").value;
                var overTimeHour = document.getElementById("overTimeHour").value;

                let flag1 = flag2 = flag3 =  true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regextin = /^([0-9]{2})$/;


                if(overTimeCode == "")
                {
                    printError("overTimeCodeErr", "Please Enter Over Time Code *");
                    flag1 = false;
                }
                // else if(regexCode.test(overTimeCode) === false)
                // {
                //     printError("overTimeCodeErr", "Over Time Code Does not Contain Number *");
                //     flag1 = false;
                // }
                else if(overTimePercentage == "")
                {
                    printError("overTimePercentageErr", "Please Enter Over Time Percentage *");
                    flag2 = false;
                }
                else if(regextin.test(overTimePercentage) === false && regextin.test(overTimePercentage) === false)
                {
                    printError("overTimePercentageErr", "Invalid over Time Percentage *");
                    flag2 = false;
                }
                else if(overTimeHour == "")
                {
                    printError("overTimeHourErr", "Please Enter Over Time Hour *");
                    flag3 = false;
                }
                else if(regextin.test(overTimeHour) === false && regextin.test(overTimeHour) === false)
                {
                    printError("overTimeHourErr", "Invalid over Time Hour *");
                    flag3 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');

                    $.ajax({
                        url: "{{ route('insert-overTimeCondition') }}",
                        type: "POST",
                        dataType: "json",
                        data: {overTimeHour:overTimeHour,overTimePercentage:overTimePercentage,overTimeCode:overTimeCode,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#upload-type-name').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Over Time Condition Saved Successfuly !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="Internal Server Error, Invalid Data Input";
                                temp+="</div>";
                                $("#backEndError").html(temp);
                            }
                            else if(response['statusCode'] === 400)
                            {
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="Internal Server Error, Over Time Condition Name Already Exist";
                                temp+="</div>";
                                $("#backEndError").html(temp);
                            }
                            else
                            {
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="You are not Authorized";
                                temp+="</div>";
                                $("#backEndError").html(temp);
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

            //Over Time Condition edit data
            function overTimeConditionEditFunction(overTimeConditionId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let organization_id = null;
                var url= "{{ route('edit-overTimeCondition',':id') }}";
                urls = url.replace(':id',overTimeConditionId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        if(response[1]['statusCode'] == 200){
                            temp +="<div class=\"modal-body\">";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                                        temp +="<strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>";
                                        
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<hr>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<input type=\"hidden\" name=\"over_time_condition_id\" id=\"editoverTimeConditionId\" value=\""+response[0][0]['over_time_condition_id'] +"\">";
                                            temp +="<label for=\"over_time_code\" class=\"form-label\">Over Time Code <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"over_time_code\" class=\"form-control\" id=\"editoverTimeCode\"  placeholder=\"Enter Over Time Code\" value=\""+response[0][0]['over_time_code'] +"\">";
                                            temp +="<div class=\"error\" id=\"editoverTimeCodeErr\" style=\"color:red;\"></div>";
                                            temp +="<div class=\"error\" id=\"backendError\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"over_time_percentage\" class=\"form-label\">Over Time Amount <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"number\" name=\"over_time_percentage\" class=\"form-control\" id=\"editoverTimePercentage\"  placeholder=\"Enter Over Time Amount\" value=\""+response[0][0]['over_time_percentage'] +"\">";
                                            temp +="<div class=\"error\" id=\"editoverTimePercentageErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"over_time_hour\" class=\"form-label\">Enter Over Time Hour <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"over_time_hour\" class=\"form-control\" id=\"editoverTimeHour\"  placeholder=\"Enter Over Time Hour\" value=\""+response[0][0]['over_time_hour'] +"\">";
                                            temp +="<div class=\"error\" id=\"editoverTimeHourErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editoverTimeConditionSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                    },
                    error: function (response){
                    }
                });

            }

            $(document).on('click', '#editoverTimeCode', function(e){
                printError("editoverTimeCodeErr", "");
            });

            $(document).on('click', '#editoverTimePercentage', function(e){
                printError("editoverTimePercentageErr", "");
            });
            $(document).on('click', '#editoverTimeHour', function(e){
                printError("editoverTimeHourErr", "");
            });

            //Update Over Time Condition validation
            $(document).on('click', '#editoverTimeConditionSubmit', function(e){
                e.preventDefault();
                var overTimeConditionId = document.getElementById("editoverTimeConditionId").value;
                var overTimeCode = document.getElementById("editoverTimeCode").value;
                var overTimePercentage = document.getElementById("editoverTimePercentage").value;
                var overTimeHour = document.getElementById("editoverTimeHour").value;

                flag1 = true;
                flag2 = true;
                flag3 = true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regextin = /^([0-9]{2})$/;


                if(overTimeCode == "")
                {
                    printError("editoverTimeCodeErr", "Please Enter Over Time Code *");
                    flag1 = false;
                }
                // else if(regexCode.test(overTimeCode) === false)
                // {
                //     printError("editoverTimeCodeErr", "Over Time Code Does not Contain Number *");
                //     flag1 = false;
                // }
                else if(overTimePercentage == "")
                {
                    printError("editoverTimePercentageErr", "Please Enter Over Time Percentage *");
                    flag2 = false;
                }
                else if(regextin.test(overTimePercentage) === false && regextin.test(overTimePercentage) === false)
                {
                    printError("editoverTimePercentageErr", "Invalid over Time Percentage *");
                    flag2 = false;
                }
                else if(overTimeHour == "")
                {
                    printError("editoverTimeHourErr", "Please Enter Over Time Hour *");
                    flag3 = false;
                }
                else if(regextin.test(overTimeHour) === false && regextin.test(overTimeHour) === false)
                {
                    printError("overTimeHourErr", "Invalid over Time Hour *");
                    flag3 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true) 
                {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    
                    var url= "{{ route('update-overTimeCondition',':id') }}";
                    urls = url.replace(':id',overTimeConditionId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {overTimeConditionId:overTimeConditionId,overTimeHour:overTimeHour,overTimePercentage:overTimePercentage,overTimeCode:overTimeCode,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-users-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Over Time Condition Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="Internal Server Error, Some thing went wrong";
                                temp+="</div>";
                                $("#backendError").html(temp);
                            }
                            else
                            {
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="You are not authorized";
                                temp+="</div>";
                                $("#backendError").html(temp);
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
            function overTimeConditionBlockFunction(overTimeConditionID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-overTimeCondition',':id') }}";
                url = url.replace(':id',overTimeConditionID);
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
                                data:{overTimeConditionID : overTimeConditionID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Over Time Condition Blocked Succefully !.",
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
            function overTimeConditionUnBlockFunction(overTimeConditionID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-overTimeCondition',':id') }}";
                urls = url.replace(':id',overTimeConditionID);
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
                                data:{overTimeConditionID : overTimeConditionID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Over Time Condition Activated Succefully !.",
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
        </script>
    @endsection
