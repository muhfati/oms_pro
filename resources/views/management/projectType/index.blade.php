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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">System Setup</a></li>
                                <li class="breadcrumb-item active">Project Type</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Project Type</h4>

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
                            <strong>Project Type :</strong>Project Type Management.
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
                                    <h3 class="header-title mb-4">Manage Project Type</h3>
                                </div>
                                <div class="col-sm-8">
                                    <div class="text-sm-end mt-2 mt-sm-0">
                                        <button type="button" id="addProjectType" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#project-type-name">
                                            <i class="mdi mdi-plus-circle"></i> Add Project Type
                                        </button>
                                    </div>
                                </div><!-- end col-->
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                    <thead>
                                    <tr>
                                        <th>S/No</th>
                                        <th>Type Name</th>
                                        <th>Type Code</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; $user_id = auth()->user()->id;?>
                                        @foreach($projectTypes as $projectType)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$projectType->proj_type_name}}</td>
                                                <td>{{$projectType->proj_type_code}}</td>
                                                <td>{{$projectType->first_name}}&nbsp;{{$projectType->last_name}}</td>
                                                <td>
                                                    @if($projectType->deleted_at == null)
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
                                                    @if($projectType->deleted_at == null && $projectType->created_by == $user_id)
                                                        @can('Update Project Type')
                                                            <button id="editprojectType" type="button" class="btn btn-primary waves-effect waves-light" onclick="projectTypeEditFunction('{{$projectType->proj_type_id}}')" data-bs-toggle="modal" data-bs-target="#edit-upload-project-type-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Project Type')
                                                            <button type="button" onclick="projectTypeBlockFunction('{{$projectType->proj_type_id}}')" id='projectTypeID' class="btn btn-danger waves-effect waves-light" title="Block projectType" title="Edit projectType"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @if($projectType->created_by == $user_id)
                                                            @can('Delete Project Type')
                                                                <button type="button" onclick="projectTypeUnBlockFunction('{{$projectType->proj_type_id}}')" id='projectTypeID' class="btn btn-success waves-effect waves-light" title="UnBlock projectType"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

        <!--start projectType detail Modal -->
        <div class="modal fade" id="upload-project-type-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload projectType</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="projectTypeForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Upload projectType<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="projectType" >
                                <div class="error" id="projectTypeErr" style="color:red;"></div>
                                <div class="error" id="projectTypeBackErr" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadprojectTypeSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!--end projectType detail Modal -->

         <!-- start empoyer modal form -->
         <div class="modal fade" id="project-type-name" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Project Type</h4>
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
                                    <label for="proj_type_name" class="form-label">Project Type Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="proj_type_name" class="form-control" id="projectTypeName"  placeholder="Enter Project Type Name">
                                    <div class="error" id="projectTypeNameErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="proj_type_code" class="form-label">Project Type Code<strong style="color:red;">*</strong></label>
                                    <input type="text" name="proj_type_code" class="form-control" id="projectTypeCode"  placeholder="Enter Project Type Code">
                                    <div class="error" id="projectTypeCodeErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="projectTypeSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit projectType modal -->
        <div class="modal fade" id="edit-upload-project-type-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Project Type</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit projectType modal -->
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

            $(document).on('click', '#projectTypeName', function(e){
                printError("projectTypeNameErr", "");
            });
            $(document).on('click', '#projectTypeCode', function(e){
                printError("projectTypeCodeErr", "");
                printError("backendErr", "");
            });

            // projectType validation and save
            $(document).on('click', '#projectTypeSubmit', function(e){
                e.preventDefault();

                var projTypeName = document.getElementById("projectTypeName").value;
                var projTypeCode = document.getElementById("projectTypeCode").value;

                let flag1 = flag2 =  true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(projTypeName == "")
                {
                    printError("projectTypeNameErr", "Please Enter Contract Type Name *");
                    flag1 = false;
                }
                else if(regex.test(projTypeName) === false)
                {
                    printError("projectTypeNameErr", "Contract Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(projTypeCode == "")
                {
                    printError("projectTypeCodeErr", "Please Enter Contract Type Code *");
                    flag2 = false;
                }
                // else if(regexCode.test(projTypeCode) === false)
                // {
                //     printError("projectTypeCodeErr", "Contract Type Code Does not Contain Number *");
                //     flag2 = false;
                // }

                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        url: "{{ route('insert-projectType') }}",
                        type: "POST",
                        dataType: "json",
                        data: {projTypeName:projTypeName,projTypeCode:projTypeCode,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#project-type-name').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Project Type Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#project-type-name').modal('hide');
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
                                $('#project-type-name').modal('hide');
                                swal({
                                        title: "Unauthorized !",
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

            // Edit projectType validation and save
            function projectTypeEditFunction(projectTypeId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                var url = "{{ route('edit-projectType', ':id') }}";
                var urls = url.replace(':id', projectTypeId);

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

                            // Input fields for projectType details
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<input type="hidden" name="proj_type_id" id="editprojectTypeId" value="${response[0][0]['proj_type_id']}">`;
                            temp += `<label for="proj_type_name" class="form-label">Organization Name <strong style="color:red;">*</strong></label>`;
                            temp += `<input type="text" name="proj_type_name" class="form-control" id="editprojectTypeName" placeholder="Enter Project Type Name" value="${response[0][0]['proj_type_name']}">`;
                            temp += `<div class="error" id="editprojectTypeNameErr" style="color:red;"></div>`;
                            temp += `<div class="error" id="editbackendErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<label for="proj_type_code" class="form-label">Project Type Code <strong style="color:red;">*</strong></label>`;
                            temp += `<input type="text" name="proj_type_code" class="form-control" id="editprojectTypeCode" placeholder="Enter Organization Abbreviation" value="${response[0][0]['proj_type_code']}">`;
                            temp += `<div class="error" id="editprojectTypeCodeErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";
                            temp += "</div>";

                            // Buttons
                            temp += "<div class=\"text-end\">";
                            temp += `<button type="button" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;`;
                            temp += `<button class="ladda-button btn btn-success btn-md" id="editprojectTypeSubmit" type="submit" dir="ltr" data-style="expand-left"><i class="fa fa-check-circle"></i> Save Data</button>`;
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

            $(document).on('click', '#editprojectTypeName', function(e){
                printError("editprojectTypeNameErr", "");
            });
            $(document).on('click', '#editprojectTypeCode', function(e){
                printError("editprojectTypeCodeErr", "");
            });

            // projectType validation and save
            $(document).on('click', '#editprojectTypeSubmit', function(e){
                e.preventDefault();
                
                var projectTypeId = document.getElementById("editprojectTypeId").value;
                var projectTypeName = document.getElementById("editprojectTypeName").value;
                var projTypeCode = document.getElementById("editprojectTypeCode").value;

                let flag1 = flag2 = true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(projectTypeName == "")
                {
                    printError("ediprojectTypeNameErr", "Please Enter Contract Type Name *");
                    flag1 = false;
                }
                else if(regex.test(projectTypeName) === false)
                {
                    printError("ediprojectTypeNameErr", "Contract Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(projTypeCode == "")
                {
                    printError("editprojectTypeCodeErr", "Please Enter Contract Type Code *");
                    flag2 = false;
                }
                // else if(regexCode.test(projTypeCode) === false)
                // {
                //     printError("editprojectTypeCodeErr", "Contract Type Code Does not Contain Number *");
                //     flag2 = false;
                // }

                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    
                    var url= "{{ route('update-projectType',':id') }}";
                    urls = url.replace(':id',projectTypeId);

                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {projectTypeId:projectTypeId,projectTypeName:projectTypeName,projTypeCode:projTypeCode,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-upload-project-type-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Project Type Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#edit-upload-project-type-modal').modal('hide');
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
                                $('#edit-upload-project-type-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "Internal Server Error, Some information Already Exist",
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
                    return true;
                } else {
                    return false;
                }

            });

            // projectType block data
            function projectTypeBlockFunction(projectTypeID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-projectType',':id') }}";
                url = url.replace(':id',projectTypeID);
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
                                data:{projectTypeID : projectTypeID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Project Type Blocked Succefully !.",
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

            // projectType unblock data
            function projectTypeUnBlockFunction(projectTypeID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-projectType',':id') }}";
                urls = url.replace(':id',projectTypeID);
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
                                data:{projectTypeID : projectTypeID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Project Type Activated Succefully !.",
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
