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
                                <li class="breadcrumb-item active">Education Level</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Education Levels</h4>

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
                            <strong>Education Level :</strong> Education Level Management.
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
                                    <h3 class="header-title mb-4">Manage Education Level</h3>
                                </div>
                                @if(auth()->user()->hasRole('ROLE ADMIN'))
                                    @if(auth()->user()->can('Create Education Level'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <a href="{{asset('uploads/template/education_level.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Download Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#upload-education-level-model">
                                                <i class='fa fa-upload'></i> Upload Education Level
                                            </button>
                                            &nbsp;&nbsp;
                                            <button type="button" id="addFundSource" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#education-level-model">
                                                <i class="mdi mdi-plus-circle"></i> Add Education Level
                                            </button>
                                        </div>
                                    </div>
                                    @endif
                                @endif
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                    <thead>
                                    <tr>
                                        <th>S/No</th>
                                        <th>Education Level Name</th>
                                        <th>Code</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; $user_id = auth()->user()->id;?>
                                        @foreach($educationLevels as $educationLevel)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$educationLevel->education_level_name}}</td>
                                                <td>{{$educationLevel->education_level_code}}</td>
                                                <td>{{$educationLevel->first_name}}&nbsp;{{$educationLevel->last_name}}</td>
                                                <td>
                                                    @if($educationLevel->deleted_at == null)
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
                                                    @if($educationLevel->deleted_at == null  && $educationLevel->created_by == $user_id)
                                                        @can('Update Education Level')
                                                            <button id="editEducationLevel" type="button" class="btn btn-primary waves-effect waves-light" onclick="educationLevelEditFunction('{{$educationLevel->education_level_id}}')" data-bs-toggle="modal" data-bs-target="#edit-education-level-model">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp; 
                                                        @endcan
                                                        @can('Delete Education Level')
                                                            <button type="button" onclick="educationLevelBlockFunction('{{$educationLevel->education_level_id}}')" id='educationLevelId' class="btn btn-danger waves-effect waves-light" title="Edit Education Level"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @if($educationLevel->created_by == $user_id)
                                                            @can('Delete Education Level')
                                                                <button type="button" onclick="educationLevelUnBlockFunction('{{$educationLevel->education_level_id}}')" id='educationLevelId' class="btn btn-success waves-effect waves-light" title="UnBlock Education Level"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

        <!--start bank detail Modal -->
        <div class="modal fade" id="upload-education-level-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Education Level</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="educationLevelForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Upload Education Level<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="educationLevel" >
                                <div class="error" id="educationLevelErr" style="color:red;"></div>
                                <div class="error" id="educationLevelBackErr" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadFundSourceSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!--end educationLevel detail Modal -->

         <!-- start empoyer modal form -->
         <div class="modal fade" id="education-level-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Education Level</h4>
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
                                    <label for="educationLevelName" class="form-label">Education Level Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="educationLevelName" class="form-control" id="educationLevelName"  placeholder="Enter Education Level Name">
                                    <div class="error" id="educationLevelNameErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="type_name_code" class="form-label">Fund Source Code<strong style="color:red;">*</strong></label>
                                    <input type="text" name="type_name_code" class="form-control" id="educationLevelCode"  placeholder="Enter Education Level">
                                    <div class="error" id="educationLevelCodeErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="educationLevelSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit educationLevel modal -->
        <div class="modal fade" id="edit-education-level-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Education Level</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit educationLevel modal -->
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

            //Upload educationLevel validation
            $(document).on('click', '#uploadFundSourceSubmit', function(e){
                e.preventDefault();

                var educationLevel = document.getElementById("educationLevel").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                educationLevelExcel = educationLevel.substring(educationLevel.lastIndexOf('.'));
                if(educationLevel == "")
                {
                    printError("educationLevelBackErr", "");
                    printError("educationLevelErr", "Please Upload educationLevel File *");
                    flag = false;
                }
                else if(regex.indexOf(educationLevelExcel) < 0)
                {
                    printError("educationLevelBackErr", "");
                    printError("educationLevelErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#educationLevelForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-educationLevel') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#upload-education-level-model').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Education Level Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['message'] == 'Internal Server Error')
                            {
                                $('#upload-education-level-model').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Some education Level Name Already Exist, Check Uploaded Excel File Data",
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
                                $('#upload-education-level-model').modal('hide');
                                swal({
                                        title: "UNauthorized !",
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

            $(document).on('click', '#educationLevelName', function(e){
                printError("educationLevelNameErr", "");
            });
            $(document).on('click', '#educationLevelCode', function(e){
                printError("educationLevelCodeErr", "");
                printError("backendErr", "");
            });

            // educationLevel validation and save
            $(document).on('click', '#educationLevelSubmit', function(e){
                e.preventDefault();

                var educationLevelName = document.getElementById("educationLevelName").value;
                var educationLevelCode = document.getElementById("educationLevelCode").value;
                
                let flag1 = flag2 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regexwebsite =  /^(\w+[\-\.])*\w(\w+\.)+[A-Za-z]+$/;
                var regex  = /^[a-zA-Z'’-]+(?: [a-zA-Z'’-]+)*$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(educationLevelName == "")
                {
                    printError("educationLevelNameErr", "Please Enter fund Source Type Name *");
                    flag1 = false;
                }
                else if(regex.test(educationLevelName) === false)
                {
                    printError("educationLevelNameErr", "fund Source Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(educationLevelCode == "")
                {
                    printError("educationLevelCodeErr", "Please Enter fund Source Type Code *");
                    flag2 = false;
                }
                // else if(regex.test(educationLevelCode) === false)
                // {
                //     printError("educationLevelCodeErr", "fund Source Type Code Does not Contain Number *");
                //     flag2 = false;
                // }

                if(flag1 == true && flag2 == true ) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        url: "{{ route('insert-educationLevel') }}",
                        type: "POST",
                        dataType: "json",
                        data: {educationLevelName:educationLevelName,educationLevelCode:educationLevelCode,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#education-level-model').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Education Level Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#education-level-model').modal('hide');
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
                        },
                        error: function(response) {
                        }
                    });
                    return true;
                } else {
                    return false;
                }

            });

            // Edit educationLevel validation and save
            function educationLevelEditFunction(educationLevelId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                var url = "{{ route('edit-educationLevel', ':id') }}";
                var urls = url.replace(':id', educationLevelId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function (response) {
                        var temp = '';

                        if (response[1]['statusCode'] === 200) {
                            temp += "<div class=\"modal-body\">";
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                            temp += "<strong>Make Sure All Information Are Correct Before Submitting The Form<strong>";
                            temp += "</div>";
                            temp += "</div><hr>";

                            // Input fields for educationLevel details
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<input type="hidden" name="fund_source_type_id" id="editeducationLevelId" value="${response[0][0]['fund_source_type_id']}">`;
                            temp += `<label for="type_name" class="form-label">Fund Source Name <strong style="color:red;">*</strong></label>`;
                            temp += `<input type="text" name="type_name" class="form-control" id="editeducationLevelName" placeholder="Enter Fund Source Type Name" value="${response[0][0]['type_name']}">`;
                            temp += `<div class="error" id="editeducationLevelNameErr" style="color:red;"></div>`;
                            temp += `<div class="error" id="editbackendErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<label for="type_name_code" class="form-label">Fund Source Code <strong style="color:red;">*</strong></label>`;
                            temp += `<input type="text" name="type_name_code" class="form-control" id="editeducationLevelCode" placeholder="Enter Fund Source" value="${response[0][0]['type_name_code']}">`;
                            temp += `<div class="error" id="editeducationLevelCodeErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";
                            temp += "</div>";

                            // Buttons
                            temp += "<div class=\"text-end\">";
                            temp += `<button type="button" id=\"closedModal\" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;`;
                            temp += `<button class="ladda-button btn btn-success btn-md" id="editeducationLevelSubmit" type="submit" dir="ltr" data-style="expand-left"><i class="fa fa-check-circle"></i> Save Data</button>`;
                            temp += "</div>";
                            temp += "</div>";
                        }

                        $("div#bindModatData").html(temp);
                    },
                    error: function (response) {
                        console.error('Error:', response);
                    }
                });
            }

            $(document).on('click', '#editeducationLevelName', function(e){
                printError("editeducationLevelNameErr", "");
            });
            $(document).on('click', '#editeducationLevelCode', function(e){
                printError("editeducationLevelCodeErr", "");
            });

             // educationLevel validation and save
             $(document).on('click', '#editeducationLevelSubmit', function(e){
                e.preventDefault();
                
                var educationLevelId = document.getElementById("editeducationLevelId").value;
                var educationLevelName = document.getElementById("editeducationLevelName").value;
                var educationLevelCode = document.getElementById("editeducationLevelCode").value;
                
                let flag1 = flag2 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regexwebsite =  /^(\w+[\-\.])*\w(\w+\.)+[A-Za-z]+$/;
                var regex  = /^[a-zA-Z'’-]+(?: [a-zA-Z'’-]+)*$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(educationLevelName == "")
                {
                    printError("edieducationLevelNameErr", "Please Enter Fund Source Type Name *");
                    flag1 = false;
                }
                else if(regex.test(educationLevelName) === false)
                {
                    printError("edieducationLevelNameErr", "Fund Source Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(educationLevelCode == "")
                {
                    printError("editeducationLevelCodeErr", "Please Enter Fund Source Type Code *");
                    flag2 = false;
                }
                // else if(regex.test(educationLevelCode) === false)
                // {
                //     printError("edieducationLevelCodeErr", "Fund Source Type Code Does not Contain Number *");
                //     flag2 = false;
                // }

                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    
                    var url= "{{ route('update-educationLevel',':id') }}";
                    urls = url.replace(':id',educationLevelId);

                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {educationLevelId:educationLevelId,educationLevelName:educationLevelName,educationLevelCode:educationLevelCode,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-education-level-model').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Education Level Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#edit-education-level-model').modal('hide');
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
                        },
                        error: function(response) {
                        }
                    });
                    return true;
                    return true;
                } else {
                    return false;
                }

            });


            // educationLevel block data
            function educationLevelBlockFunction(educationLevelId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-educationLevel',':id') }}";
                url = url.replace(':id',educationLevelId);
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
                                data:{educationLevelId : educationLevelId
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "educationLevel Blocked Succefully !.",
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

            // educationLevel unblock data
            function educationLevelUnBlockFunction(educationLevelId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-educationLevel',':id') }}";
                urls = url.replace(':id',educationLevelId);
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
                                data:{educationLevelId : educationLevelId
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "educationLevel Activated Succefully !.",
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
