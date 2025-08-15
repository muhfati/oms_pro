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
                                <li class="breadcrumb-item active">Upload Type</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Upload Type</h4>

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
                            <strong>Upload Type :</strong>Upload Type Management.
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
                                    <h3 class="header-title mb-4">Manage Upload Type</h3>
                                </div>
                                @if(auth()->user()->can('Create Upload Type'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <a href="{{asset('uploads/template/upload_type.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Download Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#upload-type-modal">
                                                <i class='fa fa-upload'></i> Upload Upload Type
                                            </button>
                                            &nbsp;&nbsp;
                                            <button type="button" id="addUploadType" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#upload-type-name">
                                                <i class="mdi mdi-plus-circle"></i> Add Upload Type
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
                                        <th>Upload Type Name</th>
                                        <th>Upload Type Code</th>
                                        <th>Organization Name</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($uploadTypes as $uploadType)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$uploadType->upload_name}}</td>
                                                <td>{{$uploadType->upload_code}}</td>
                                                <td>{{$uploadType->organization_name}}</td>
                                                <td>{{$uploadType->first_name}}&nbsp;{{$uploadType->last_name}}</td>
                                                <td>
                                                    @if($uploadType->deleted_at == null)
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
                                                    @if($uploadType->deleted_at == null)
                                                        @can('Update Upload Type')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" onclick="uploadTypeEditFunction('{{$uploadType->upload_type_id}}')" data-bs-toggle="modal" data-bs-target="#edit-upload-type-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Upload Type')
                                                            <button type="button" onclick="uploadTypeBlockFunction('{{$uploadType->upload_type_id}}')" id='uploadTypeId' class="btn btn-danger waves-effect waves-light" title="Block Upload Type" title="Edit Employment Type"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @can('Delete Upload Type')
                                                            <button type="button" onclick="uploadTypeUnBlockFunction('{{$uploadType->upload_type_id}}')" id='uploadTypeId' class="btn btn-success waves-effect waves-light" title="UnBlock Employment Type"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

        <!--start uploadType detail Modal -->
        <div class="modal fade" id="upload-type-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Type</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="uploadTypeForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Upload Type<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="uploadType" >
                                <div class="error" id="uploadTypeErr" style="color:red;"></div>
                                <div class="error" id="backendError" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadTypeSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!--end uploadType detail Modal -->

         <!-- start empoyer modal form -->
         <div class="modal fade" id="upload-type-name" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Upload Type Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                
                            </div>
                        </div><hr>
                        <div class='row'>
                        <div class="error" id="backEndError" style="color:red;"></div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="upload_type_name" class="form-label">Upload Type Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="upload_type_name" class="form-control" id="uploadTypeName"  placeholder="Enter Upload Type Name">
                                    <div class="error" id="uploadTypeNameErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="upload_type_code" class="form-label">Upload Type Code <strong style="color:red;">*</strong></label>
                                    <input type="text" name="upload_type_code" class="form-control" id="uploadTypeCode"  placeholder="Enter Upload Type  Code">
                                    <div class="error" id="uploadTypeCodeErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="uploadTypeUsed">Upoad Type Used <strong style="color:red;">*</strong></label>
                            <div class="row">
                                <div class="col-4">
                                    <div class="form-check">
                                        <input type="radio" name="uploadTypeUsed" id="allPlace" value="0" class="form-check-input">
                                        <label class="form-check-label" for="allPlace">All</label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-check">
                                        <input type="radio" name="uploadTypeUsed" id="organizationPolice" value="1" class="form-check-input">
                                        <label class="form-check-label" for="organizationPolice">Organization Police</label>
                                        
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-check">
                                        <input type="radio" name="uploadTypeUsed" id="assetDocument" value="2" class="form-check-input">
                                        <label class="form-check-label" for="assetDocument">Asset Document</label>
                                        
                                    </div>
                                </div>
                                <div class="error" id="uploadTypeUsedErr" style="color:red;"></div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="uploadTypeSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit uploadType modal -->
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
        <!-- end edit uploadType modal -->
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

            $(document).on('click', '#uploadTypeSubmit', function(e){
                printError("backEndError", "");
                printError("uploadTypeErr", "");
            });

            //Upload Upload Type validation
            $(document).on('click', '#uploadTypeSubmit', function(e){
                e.preventDefault();

                var uploadType = document.getElementById("uploadType").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                uploadTypeExcel = uploadType.substring(uploadType.lastIndexOf('.'));
                if(uploadType == "")
                {
                    printError("uploadTypeErr", "Please Upload Type File *");
                    flag = false;
                }
                else if(regex.indexOf(uploadTypeExcel) < 0)
                {
                    
                    printError("uploadTypeErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#uploadTypeForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-uploadType') }}",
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
                                        text: "Upload Type Saved Succefully !.",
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
                                    temp+="Internal Server Error, Some Upload Type Already Exist, Check Uploaded Excel File Data";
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

            $(document).on('click', '#uploadTypeName', function(e){
                printError("uploadTypeNameErr", "");
            });
            $(document).on('click', '#uploadTypeCode', function(e){
                printError("uploadTypeCodeErr", "");
            });
            $(document).on('click', '#allPlace', function(e){
                printError("uploadTypeUsedErr", "");
            });
            $(document).on('click', '#organizationPolice', function(e){
                printError("uploadTypeUsedErr", "");
            });
            $(document).on('click', '#assetDocument', function(e){
                printError("uploadTypeUsedErr", "");
            });

            // upload type details validation
            $(document).on('click', '#uploadTypeSubmit', function(e){
                e.preventDefault();

                var uploadTypeName = document.getElementById("uploadTypeName").value;
                var uploadTypeCode = document.getElementById("uploadTypeCode").value;
                const uploadTypeUsed = $('input[name="uploadTypeUsed"]:checked').val();

                let flag1 = flag2 = flag3 = true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(uploadTypeName == "")
                {
                    printError("uploadTypeNameErr", "Please Enter Upload Type Name *");
                    flag1 = false;
                }
                else if(regex.test(uploadTypeName) === false)
                {
                    printError("uploadTypeNameErr", "Upload Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(uploadTypeCode == "")
                {
                    printError("uploadTypeCodeErr", "Please Enter Upload Type Code *");
                    flag2 = false;
                }
                else if(regexCode.test(uploadTypeCode) === false)
                {
                    printError("uploadTypeCodeErr", "Upload Type Code  Does not Contain Number *");
                    flag2 = false;
                }
                if (!uploadTypeUsed) {
                    printError("isExternalDeviceErr", "Please select if this is an external device *");
                    flag3 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');

                    $.ajax({
                        url: "{{ route('insert-uploadType') }}",
                        type: "POST",
                        dataType: "json",
                        data: {uploadTypeName:uploadTypeName,uploadTypeCode:uploadTypeCode,uploadTypeUsed:uploadTypeUsed,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#upload-type-name').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Upload Type Saved Successfully !.",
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
                                    temp+="Internal Server Error, Upload Type Name Already Exist";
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

            //upload type edit data
            function uploadTypeEditFunction(uploadTypeId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let organization_id = null;
                var url= "{{ route('edit-uploadType',':id') }}";
                urls = url.replace(':id',uploadTypeId);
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
                                            temp +="<input type=\"hidden\" name=\"upload_type_id\" id=\"edituploadTypeId\" value=\""+response[0][0]['upload_type_id']+"\">";
                                            temp +="<label for=\"employment_type_name\" class=\"form-label\">Employment Type Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"employment_type_name\" class=\"form-control\" id=\"edituploadTypeName\"  placeholder=\"Enter Upload Type Name\" value=\""+response[0][0]['upload_name']+"\">";
                                            temp +="<div class=\"error\" id=\"edituploadTypeNameErr\" style=\"color:red;\"></div>";
                                            temp +="<div class=\"error\" id=\"backendError\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"employment_type_code\" class=\"form-label\">Employment Type Code <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"employment_type_code\" class=\"form-control\" id=\"edituploadTypeCode\"  placeholder=\"Enter Upload Type Code\" value=\""+response[0][0]['upload_code']+"\">";
                                            temp +="<div class=\"error\" id=\"edituploadTypeCodeErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"edituploadTypeSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                    },
                    error: function (response){
                    }
                });

            }

            //Update upload Type validation
            $(document).on('click', '#edituploadTypeSubmit', function(e){
                e.preventDefault();
                var uploadTypeId = document.getElementById("edituploadTypeId").value;
                var edituploadTypeName = document.getElementById("edituploadTypeName").value;
                var edituploadTypeCode = document.getElementById("edituploadTypeCode").value;

                let flag1 = flag2 = true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(edituploadTypeName == "")
                {
                    printError("edituploadTypeNameErr", "Please Enter Employment Type Name *");
                    flag1 = false;
                }
                else if(regex.test(edituploadTypeName) === false)
                {
                    printError("edituploadTypeNameErr", "Employment Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(edituploadTypeCode == "")
                {
                    printError("edituploadTypeCodeErr", "Please Enter Employment Type Code *");
                    flag2 = false;
                }
                else if(regexCode.test(edituploadTypeCode) === false)
                {
                    printError("edituploadTypeCodeErr", "Employment Type Code Does not Contain Number *");
                    flag2 = false;
                }

                if(flag1 == true && flag2 == true ) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    
                    var url= "{{ route('update-uploadType',':id') }}";
                    urls = url.replace(':id',uploadTypeId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {uploadTypeId:uploadTypeId,edituploadTypeName:edituploadTypeName,edituploadTypeCode:edituploadTypeCode,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-upload-type-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Upload Type Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#edit-upload-type-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Some information Already Exist",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#edit-upload-type-modal').modal('hide');
                                swal({
                                        title: "Unauthrized !",
                                        text: "You are not authorized",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });;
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
            function uploadTypeBlockFunction(uploadTypeID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-uploadType',':id') }}";
                url = url.replace(':id',uploadTypeID);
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
                                data:{uploadTypeID : uploadTypeID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Upload Type Blocked Succefully !.",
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
            function uploadTypeUnBlockFunction(uploadTypeID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-uploadType',':id') }}";
                urls = url.replace(':id',uploadTypeID);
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
                                data:{uploadTypeID : uploadTypeID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Upload Type Activated Succefully !.",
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
