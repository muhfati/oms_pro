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
                                <li class="breadcrumb-item active">Employment Type</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Employment Types</h4>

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
                            <strong>Employment Type :</strong> Employment Type Management.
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
                                    <h3 class="header-title mb-4">Manage Employment Type</h3>
                                </div>
                                @if(auth()->user()->can('Create Employment Type'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <a href="{{asset('uploads/template/employment_type.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Download Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#upload-employment-type-modal">
                                                <i class='fa fa-upload'></i>Upload Employment Type
                                            </button>
                                            &nbsp;&nbsp;
                                            <button type="button" id="addEmployment" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#employment-modal">
                                                <i class="mdi mdi-plus-circle"></i> Add Employment Type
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
                                        <th>Employment Type Name</th>
                                        <th>Employment Type Code</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; $user_id = auth()->user()->id;?>
                                        @foreach($employmentTypes as $employerType)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$employerType->employment_type_name}}</td>
                                                <td>{{$employerType->employment_type_code}}</td>
                                                <td>{{$employerType->first_name}}&nbsp;{{$employerType->last_name}}</td>
                                                <td>
                                                    @if($employerType->deleted_at == null)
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
                                                    @if($employerType->deleted_at == null && $employerType->created_by == $user_id)
                                                        @can('Update Employment Type')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" onclick="employmentEditFunction('{{$employerType->employment_type_id}}')" data-bs-toggle="modal" data-bs-target="#edit-employment-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Employment Type')
                                                            <button type="button" onclick="employerTypeBlockFunction('{{$employerType->employment_type_id}}')" id='employmentTypeId' class="btn btn-danger waves-effect waves-light" title="Block Employment Type" title="Edit Employment Type"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @if($employerType->created_by == $user_id)
                                                            @can('Delete Employment Type')
                                                                <button type="button" onclick="employerTypeUnBlockFunction('{{$employerType->employment_type_id}}')" id='employmentTypeId' class="btn btn-success waves-effect waves-light" title="UnBlock Employment Type"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

        <!--start employerType detail Modal -->
        <div class="modal fade" id="upload-employment-type-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Employment Type</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="employerTypeForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <div class="error" id="employerTypeBackErr" style="color:red;"></div>
                                <label for="name" class="form-label">Upload Employment Type<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="employerType" >
                                <div class="error" id="employerTypeErr" style="color:red;"></div>
                                
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="employerTypeSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!--end employerType detail Modal -->

         <!-- start empoyer modal form -->
         <div class="modal fade" id="employment-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Employment Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorMsg"> <strong>
                            </div>
                        </div><hr>
                        <div class='row'>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="employment_ame" class="form-label">Employment Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="employment_ame" class="form-control" id="employmentName"  placeholder="Enter Employment Name">
                                    <div class="error" id="employmentNameErr" style="color:red;"></div>
                                    <div class="error" id="backendErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="employment_code" class="form-label">Employment Code<strong style="color:red;">*</strong></label>
                                    <input type="text" name="employment_code" class="form-control" id="employmentCode"  placeholder="Enter Employment Code">
                                    <div class="error" id="employmentCodeErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="employerSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit employerType modal -->
        <div class="modal fade" id="edit-employment-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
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
        <!-- end edit employerType modal -->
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

            //Upload Employment Type validation
            $(document).on('click', '#employerTypeSubmit', function(e){
                e.preventDefault();

                var employerType = document.getElementById("employerType").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                employerTypeExcel = employerType.substring(employerType.lastIndexOf('.'));
                if(employerType == "")
                {
                    printError("employerTypeBackErr", "");
                    printError("employerTypeErr", "Please Upload Employment Type File *");
                    flag = false;
                }
                else if(regex.indexOf(employerTypeExcel) < 0)
                {
                    printError("employerTypeBackErr", "");
                    printError("employerTypeErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }
                if(flag == true ) {
                    let  formData = new FormData($('#employerTypeForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-employmentType') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#employment-type-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Employment Type Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['message'] == 'Internal Server Error')
                            {
                                $('#upload-employment-type-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Some Employment Type Name Already Exist, Check Uploaded Excel File Data",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#upload-employment-type-modal').modal('hide');
                                swal({
                                        title: "UnAuthorized !",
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

            $(document).on('click', '#employmentName', function(e){
                printError("employmentNameErr", "");
            });
            $(document).on('click', '#employmentCode', function(e){
                printError("employmentCodeErr", "");
                printError("backendErr", "");
            });

            // Employer details validation
            $(document).on('click', '#employerSubmit', function(e){
                e.preventDefault();

                var employmentName = document.getElementById("employmentName").value;
                var employmentCode = document.getElementById("employmentCode").value;

                let flag1 = flag2 = true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(employmentName == "")
                {
                    printError("employmentNameErr", "Please Enter Employment Type Name *");
                    flag1 = false;
                }
                else if(regex.test(employmentName) === false)
                {
                    printError("employmentNameErr", "Employment Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(employmentCode == "")
                {
                    printError("employmentCodeErr", "Please Enter Employment Type Code *");
                    flag2 = false;
                }
                // else if(regexCode.test(employmentCode) === false)
                // {
                //     printError("employmentCodeErr", "Employment Type Code  Does not Contain Number *");
                //     flag2 = false;
                // }

                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');

                    $.ajax({
                        url: "{{ route('insert-employmentType') }}",
                        type: "POST",
                        dataType: "json",
                        data: {employmentName:employmentName,employmentCode:employmentCode,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#employment-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Employment Type Saved Successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#employment-type-modal').modal('hide');
                                swal({
                                        title: "UnAuthorized !",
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

            //employment type edit data
            function employmentEditFunction(employmentTypeId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let organization_id = null;
                var url= "{{ route('edit-employmentType',':id') }}";
                urls = url.replace(':id',employmentTypeId);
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
                                            temp +="<input type=\"hidden\" name=\"employment_type_id\" id=\"editEmploymentTypeId\" value=\""+response[0][0]['employment_type_id'] +"\">";
                                            temp +="<label for=\"employment_type_name\" class=\"form-label\">Employment Type Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"employment_type_name\" class=\"form-control\" id=\"editemploymentTypeName\"  placeholder=\"Enter Employment Type Name\" value=\""+response[0][0]['employment_type_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editemploymentTypeNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"employment_type_code\" class=\"form-label\">Employment Type Code <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"employment_type_code\" class=\"form-control\" id=\"editemploymentTypeCode\"  placeholder=\"Enter Employment Type Code\" value=\""+response[0][0]['employment_type_code'] +"\">";
                                            temp +="<div class=\"error\" id=\"editemploymentTypeCodeErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editemploymentTypeSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                    },
                    error: function (response){
                    }
                });

            }

            //Update employment Type validation
            $(document).on('click', '#editemploymentTypeSubmit', function(e){
                e.preventDefault();
                var employmentTypeId = document.getElementById("editEmploymentTypeId").value;
                var editemploymentTypeName = document.getElementById("editemploymentTypeName").value;
                var editemploymentTypeCode = document.getElementById("editemploymentTypeCode").value;

                let flag1 = flag2 = true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(editemploymentTypeName == "")
                {
                    printError("editemploymentTypeNameErr", "Please Enter Employment Type Name *");
                    flag1 = false;
                }
                else if(regex.test(editemploymentTypeName) === false)
                {
                    printError("editemploymentTypeNameErr", "Employment Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(editemploymentTypeCode == "")
                {
                    printError("editemploymentTypeCodeErr", "Please Enter Employment Type Code *");
                    flag2 = false;
                }
                // else if(regexCode.test(editemploymentTypeCode) === false)
                // {
                //     printError("editemploymentTypeCodeErr", "Employment Type Code Does not Contain Number *");
                //     flag2 = false;
                // }

                if(flag1 == true && flag2 == true ) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    
                    var url= "{{ route('update-employmentType',':id') }}";
                    urls = url.replace(':id',employmentTypeId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {employmentTypeId:employmentTypeId,editemploymentTypeName:editemploymentTypeName,editemploymentTypeCode:editemploymentTypeCode,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-employment-type-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Employment Type Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#edit-employment-type-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server errr, some data Already Exist",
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
            function employerTypeBlockFunction(employerTypeID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-employmentType',':id') }}";
                url = url.replace(':id',employerTypeID);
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
                                data:{employerTypeID : employerTypeID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Employment Type Blocked Succefully !.",
                                            type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                               location.reload();
                                            }
                                        });
                                    
                                    }else{
                                        swal({
                                        title: "Error!",
                                        text: "Inertnal Server Error.",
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

            // Employment Type unblock data
            function employerTypeUnBlockFunction(employerTypeID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-employmentType',':id') }}";
                urls = url.replace(':id',employerTypeID);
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
                                data:{employerTypeID : employerTypeID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Employment Type Activated Succefully !.",
                                            type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                               location.reload();
                                            }
                                        });

                                    }else{
                                        swal({
                                        title: "Error!",
                                        text: "Inertnal Server Error.",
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
        </script>
    @endsection
