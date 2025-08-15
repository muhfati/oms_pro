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
                                <li class="breadcrumb-item active">Condition</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Condition</h4>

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
                            <strong>Condition: </strong>Condition Management.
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
                                    <h3 class="header-title mb-4">Manage Condition</h3>
                                </div>
                                @if(auth()->user()->can('Create Condition'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <button type="button" id="addcondition" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#condition-modal">
                                                <i class="mdi mdi-plus-circle"></i> Add Condition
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
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($conditions as $condition)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$condition->condition_name}}</td>
                                                <td>{{$condition->condition_code}}</td>
                                                <td>{{$condition->first_name}}&nbsp;{{$condition->last_name}}</td>
                                                <td>
                                                    @if($condition->deleted_at == null)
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
                                                    @if($condition->deleted_at == null)
                                                        @can('Update Condition')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" onclick="conditionEditFunction('{{$condition->condition_id}}')" data-bs-toggle="modal" data-bs-target="#edit-condition-modal" title="Edit Condition">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Condition')
                                                            <button type="button" onclick="conditionBlockFunction('{{$condition->condition_id}}')" id='conditionId' class="btn btn-danger waves-effect waves-light" title="Block Condition" title="Edit Condition"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @can('Delete Condition')
                                                            <button type="button" onclick="conditionUnBlockFunction('{{$condition->condition_id}}')" id='conditionId' class="btn btn-success waves-effect waves-light" title="UnBlock Condition"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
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
         <div class="modal fade" id="condition-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Condition Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                
                            </div>
                        </div><hr>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="asset_condition_name" class="form-label">Condition Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="asset_condition_name" class="form-control" id="conditionName"  placeholder="Enter Condition Name">
                                    <div class="error" id="conditionNameErr" style="color:red;"></div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="condition_code" class="form-label">Condition Code<strong style="color:red;">*</strong></label>
                                    <input type="text" name="condition_code" class="form-control" id="conditionCode"  placeholder="Enter Condition Code">
                                    <div class="error" id="conditionCodeErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="conditionUsed">Is Software Condition <strong style="color:red;">*</strong></label>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-check">
                                        <input type="radio" name="conditionUsed" id="yesUsed" value="Yes" class="form-check-input">
                                        <label class="form-check-label" for="yesUsed">Yes, It is</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input type="radio" name="conditionUsed" id="noNotUsed" value="No" class="form-check-input">
                                        <label class="form-check-label" for="noNotUsed">No, Is Not</label>
                                    </div>
                                </div>
                            </div>
                            <div class="error" id="conditionUsedErr" style="color:red;"></div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="conditionSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit condition modal -->
        <div class="modal fade" id="edit-condition-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Condition</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="editBindCondition">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit condition modal -->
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

            $(document).on('click', '#conditionName', function(e){
                printError("conditionNameErr", "");
            });

            $(document).on('click', '#conditionCode', function(e){
                printError("conditionCodeErr", "");
            });
            $(document).on('click', '#yesUsed', function(e){
                printError("conditionUsedErr", "");
            });
            $(document).on('click', '#noNotUsed', function(e){
                printError("conditionUsedErr", "");
            });

            // Condition details validation
            $(document).on('click', '#conditionSubmit', function(e){
                e.preventDefault();

                var conditionName = document.getElementById("conditionName").value;
                var conditionCode = document.getElementById("conditionCode").value;
                const conditionUsed = $('input[name="conditionUsed"]:checked').val();
                    

                let flag1 = flag2 = flag3 = true;

                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(conditionName == "")
                {
                    printError("conditionNameErr", "Please Enter Condition Name *");
                    flag1 = false;
                }
                else if(regex.test(conditionName) === false)
                {
                    printError("conditionNameErr", "Condition Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(conditionCode == "")
                {
                    printError("conditionCodeErr", "Please Enter Condition Code *");
                    flag2 = false;
                }
                if (!conditionUsed) {
                    printError("conditionUsedErr", "Please indicate if it used as Software condition *");
                    flag3 = false;
                }
                
                if(flag1 == true && flag2 == true && flag3 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');

                    $.ajax({
                        url: "{{ route('insert-condition') }}",
                        type: "POST",
                        dataType: "json",
                        data: {conditionName:conditionName,conditionCode:conditionCode,conditionUsed:conditionUsed,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#condition-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Condition Saved Successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#condition-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Invalid Data Input",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 400)
                            {
                                $('#condition-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Condition Name Already Exist",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#condition-modal').modal('hide');
                                swal({
                                        title: "Error !",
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

            //Condition edit data
            function conditionEditFunction(conditionId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let organization_id = null;
                var url= "{{ route('edit-condition',':id') }}";
                urls = url.replace(':id',conditionId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        console.log(response[0][0]['condition_name']);
                        if(response[1]['statusCode'] == 200){
                            temp +="<div class=\"modal-body\">";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                                        temp +="<strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>";
                                        
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<hr>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-12\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<input type=\"hidden\" name=\"condition_id\" id=\"editconditionId\" value=\""+response[0][0]['condition_id'] +"\">";
                                            temp +="<label for=\"condition_name\" class=\"form-label\">Condition Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"condition_name\" class=\"form-control\" id=\"editConditionName\"  placeholder=\"Enter Condition Name\" value=\""+response[0][0]['condition_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editConditionNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-12\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"condition_code\" class=\"form-label\">Condition Code <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"condition_code\" class=\"form-control\" id=\"editConditionCode\"  placeholder=\"Enter Condition Code\" value=\""+response[0][0]['condition_code'] +"\">";
                                            temp +="<div class=\"error\" id=\"editConditionCodeErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";

                                let isSoftwareUsed = response[0][0]['for_software']; // true or false
                                temp += "<div class=\"mb-3\">";
                                temp += "<label class=\"form-label\" for=\"editConditionUsed\">Is Software Condition <strong style=\"color:red;\">*</strong></label>";
                                temp += "<div class=\"row\">";

                                temp += "<div class=\"col-6\">";
                                temp += "<div class=\"form-check\">";
                                temp += "<input type=\"radio\" name=\"editConditionUsed\" id=\"editYesUsed\" value=\"Yes\" class=\"form-check-input\" " + (isSoftwareUsed ? "checked" : "") + ">";
                                temp += "<label class=\"form-check-label\" for=\"editYesUsed\">Yes, It is</label>";
                                temp += "</div>";
                                temp += "</div>";

                                temp += "<div class=\"col-6\">";
                                temp += "<div class=\"form-check\">";
                                temp += "<input type=\"radio\" name=\"editConditionUsed\" id=\"editNoNotUsed\" value=\"No\" class=\"form-check-input\" " + (!isSoftwareUsed ? "checked" : "") + ">";
                                temp += "<label class=\"form-check-label\" for=\"editNoNotUsed\">No, Is Not</label>";
                                temp += "</div>";
                                temp += "</div>";

                                temp += "</div>";
                                temp += "<div class=\"error\" id=\"editConditionUsedErr\" style=\"color:red;\"></div>";
                                temp += "</div>";

                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editConditionSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
        
                        $("div#editBindCondition").html(temp);
                        
                    },
                    error: function (response){
                    }
                });
            }

            $(document).on('click', '#editConditionName', function(e){
                printError("editConditionNameErr", "");
            });
            $(document).on('click', '#editConditionCode', function(e){
                printError("editConditionCodeErr", "");
            });
              $(document).on('click', '#editYesUsed', function(e){
                printError("editConditionUsedErr", "");
            });
            $(document).on('click', '#editNoNotUsed', function(e){
                printError("editConditionUsedErr", "");
            });

            //Update Condition validation
            $(document).on('click', '#editConditionSubmit', function(e){
                e.preventDefault();
                var conditionId = document.getElementById("editconditionId").value;
                var conditionName = document.getElementById("editConditionName").value;
                var conditionCode = document.getElementById("editConditionCode").value;
                const conditionUsed = $('input[name="editConditionUsed"]:checked').val();

                let flag1 = flag2 =  flag3 = true;

                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(conditionName == "")
                {
                    printError("editConditionNameErr", "Please Enter Condition Name *");
                    flag1 = false;
                }
                else if(regex.test(conditionName) === false)
                {
                    printError("editConditionNameErr", "Condition Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(conditionCode == "")
                {
                    printError("editConditionCodeErr", "Please Enter Condition Email *");
                    flag2 = false;
                }
                if (!conditionUsed) {
                    printError("editConditionUsedErr", "Please indicate if it used as Software condition *");
                    flag3 = false;
                }

                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    var url= "{{ route('update-condition',':id') }}";
                    urls = url.replace(':id',conditionId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {conditionId:conditionId,conditionName:conditionName,conditionCode:conditionCode,conditionUsed:conditionUsed,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-condition-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Condition Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#edit-condition-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Some thing went wrong",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#edit-condition-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "You are not authorized",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                                var errorMessage = xhr.status + ': ' + xhr.statusText;
                                console.log('Error - ' + errorMessage);
                                $("#backendError").html("<div class='error' style='color:red;'>An error occurred: " + errorMessage + "</div>");
                            }
                    });
                    return true;
                } else {
                    return false;
                }

            });

            // Condition Type block data
            function conditionBlockFunction(conditionID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-condition',':id') }}";
                url = url.replace(':id',conditionID);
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
                                data:{conditionID : conditionID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Condition Blocked Succefully !.",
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

            // Condition Type unblock data
            function conditionUnBlockFunction(conditionID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-condition',':id') }}";
                urls = url.replace(':id',conditionID);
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
                                data:{conditionID : conditionID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Condition Activated Succefully !.",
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
