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
                                <li class="breadcrumb-item active">Program</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Program</h4>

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
                            <strong>Program :</strong> Program Management.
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
                                    <h3 class="header-title mb-4">Manage Program</h3>
                                </div>
                                @if(auth()->user()->can('Create Program'))
                                <div class="col-sm-8">
                                    <div class="text-sm-end mt-2 mt-sm-0">
                                        <a href="{{asset('uploads/template/program.xlsx')}}" class="text-muted fw-bold">
                                            <i class='fa fa-download'></i> Download Template
                                        </a>
                                        &nbsp;&nbsp;
                                        <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#upload-program-modal">
                                            <i class='fa fa-upload'></i> Upload Program
                                        </button>
                                        &nbsp;&nbsp;
                                        <button type="button" id="addProgram" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#program-modal">
                                            <i class="mdi mdi-plus-circle"></i> Add Program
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
                                        <th>Program Name</th>
                                        <th>Code</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($programs as $program)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$program->program_name}}</td>
                                                <td>{{$program->description}}</td>
                                                <td>{{$program->first_name}}&nbsp;{{$program->last_name}}</td>
                                                <td>
                                                    @if($program->deleted_at == null)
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
                                                    @if($program->deleted_at == null)
                                                        @can('Update Program')
                                                            <button id="editprogram" type="button" class="btn btn-primary waves-effect waves-light" onclick="programEditFunction('{{$program->programs_id}}')" data-bs-toggle="modal" data-bs-target="#edit-program-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp; 
                                                        @endcan
                                                        @can('Delete Program')
                                                            <button type="button" onclick="programBlockFunction('{{$program->programs_id}}')" id='programId' class="btn btn-danger waves-effect waves-light" title="Edit Education Level"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @can('Delete Program')
                                                            <button type="button" onclick="programUnBlockFunction('{{$program->programs_id}}')" id='programId' class="btn btn-success waves-effect waves-light" title="UnBlock Education Level"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

        <!--start bank detail Modal -->
        <div class="modal fade" id="upload-program-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Education Level</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="programForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Upload Education Level<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="program" >
                                <div class="error" id="programErr" style="color:red;"></div>
                                <div class="error" id="programBackErr" style="color:red;"></div>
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
        <!--end program detail Modal -->

         <!-- start empoyer modal form -->
         <div class="modal fade" id="program-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Program</h4>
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
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="programName" class="form-label">Program Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="programName" class="form-control" id="programName"  placeholder="Enter EProgram Name">
                                    <div class="error" id="programNameErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Select Parent <strong style="color:red;"></strong></label>
                                    <select id="selectProgramParent" class="form-control select2" data-toggle="select2" data-width="100%">

                                    </select>
                                    <div class="error" id="selectProgramParentErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Program Code <strong style="color:red;">*</strong></label>
                                    <input type="text" name="description" class="form-control" id="description"  placeholder="Enter Program Code">
                                    <div class="error" id="descriptionErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="programSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit program modal -->
        <div class="modal fade" id="edit-program-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Program</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit program modal -->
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

            // View all program parent and display in form
            $(document).on('click','#addProgram',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getProgramParent",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Parent</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['programs_id']+"\">"+ response[prop]['program_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectProgramParent").html(temp);
                    },
                    error: function (response){
                    }
                });
            });
            

            //Upload program validation
            $(document).on('click', '#uploadFundSourceSubmit', function(e){
                e.preventDefault();

                var program = document.getElementById("program").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                programExcel = program.substring(program.lastIndexOf('.'));
                if(program == "")
                {
                    printError("programBackErr", "");
                    printError("programErr", "Please Upload program File *");
                    flag = false;
                }
                else if(regex.indexOf(programExcel) < 0)
                {
                    printError("programBackErr", "");
                    printError("programErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#programForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-program') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#upload-program-modal').modal('hide');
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
                                $('#upload-program-modal').modal('hide');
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
                                $('#upload-program-modal').modal('hide');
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

            $(document).on('click', '#programName', function(e){
                printError("programNameErr", "");
            });
            $(document).on('click', '#description', function(e){
                printError("descriptionrr", "");
            });

            // program validation and save
            $(document).on('click', '#programSubmit', function(e){
                e.preventDefault();

                var programName = document.getElementById("programName").value;
                var description = document.getElementById("description").value;
                var parentId = document.getElementById("selectProgramParent").value;
                
                let flag1 = flag2 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regexwebsite =  /^(\w+[\-\.])*\w(\w+\.)+[A-Za-z]+$/;
                var regex  = /^[a-zA-Z'’-]+(?: [a-zA-Z'’-]+)*$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(programName == "")
                {
                    printError("programNameErr", "Please Enter fund Source Type Name *");
                    flag1 = false;
                }
                else if(regex.test(programName) === false)
                {
                    printError("programNameErr", "fund Source Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(description == "")
                {
                    printError("descriptionErr", "Please Enter fund Source Type Code *");
                    flag2 = false;
                }
                // else if(regex.test(description) === false)
                // {
                //     printError("descriptionErr", "fund Source Type Code Does not Contain Number *");
                //     flag2 = false;
                // }

                if(flag1 == true && flag2 == true ) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        url: "{{ route('insert-program') }}",
                        type: "POST",
                        dataType: "json",
                        data: {programName:programName,description:description,parentId:parentId,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#program-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Program Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#program-modal').modal('hide');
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

            
            // Edit program validation and save
            function programEditFunction(programId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                var url = "{{ route('edit-program', ':id') }}";
                var urls = url.replace(':id', programId);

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

                            // Input fields for program details
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-12\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<input type="hidden" name="editProgramId" id="editProgramId" value="${response[0][0]['programs_id']}">`;

                            temp += `<label for="editProgramName" class="form-label">Fund Source Name <strong style="color:red;">*</strong></label>`;
                            temp += `<input type="text" name="editProgramName" class="form-control" id="editProgramName" placeholder="Enter Program Name" value="${response[0][0]['program_name']}">`;
                            temp += `<div class="error" id="editProgramNameErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";
                            temp += "</div>";

                            temp +="<div class=\"row\">";;
                                temp +="<div class=\"col-12\">";
                                    temp +="<div class=\"mb-3\">";
                                        temp +="<label for=\"editSelectProgramParent\" class=\"form-label\">Parent <strong style=\"color:red;\">*</strong></label>";
                                        temp +="<select id=\"editSelectProgramParent\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                            temp +="<option value=\""+response[0][0]['programs_id']+"\">"+ response[0][0]['program_name'] +"</option>";
                                            $.each(response[2], function(prop, value) {
                                                if(response[0][0]['programs_id'] !== response[2][prop]['program_parent_id']){
                                                    temp +="<option value=\""+response[2][prop]['programs_id']+"\">"+ response[2][prop]['program_name'] +"</option>"; 
                                                }
                                            });
                                        temp +="</select>";
                                        temp +="<div class=\"error\" id=\"editSelectProgramParentErr\" style=\"color:red;\"></div>";
                                    temp +="</div>";
                                temp +="</div>";
                            temp +="</div>";

                            temp += "<div class=\"row\">";
                                temp += "<div class=\"col-12\">";
                                    temp += "<div class=\"mb-3\">";
                                    temp += `<label for="editDescription" class="form-label">Fund Source Code <strong style="color:red;">*</strong></label>`;
                                    temp += `<input type="text" name="editDescription" class="form-control" id="editDescription" placeholder="Enter Fund Source" value="${response[0][0]['description']}">`;
                                    temp += `<div class="error" id="editprogramCodeErr" style="color:red;"></div>`;
                                    temp += "</div>";
                                temp += "</div>";
                            temp += "</div>";

                            // Buttons
                            temp += "<div class=\"text-end\">";
                            temp += `<button type="button" id=\"closedModal\" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;`;
                            temp += `<button class="ladda-button btn btn-success btn-md" id="editProgramSubmit" type="submit" dir="ltr" data-style="expand-left"><i class="fa fa-check-circle"></i> Save Data</button>`;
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

            $(document).on('click', '#editProgramName', function(e){
                printError("editProgramNameErr", "");
            });
            $(document).on('click', '#editDescription', function(e){
                printError("editDescriptionErr", "");
            });

             // program validation and save
             $(document).on('click', '#editprogramSubmit', function(e){
                e.preventDefault();
                
                var programId = document.getElementById("editProgramId").value;
                var programName = document.getElementById("editProgramName").value;
                var dscription = document.getElementById("editDescription").value;
                var parentId = document.getElementById("editSelectProgramParent").value;
                
                let flag1 = flag2 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regexwebsite =  /^(\w+[\-\.])*\w(\w+\.)+[A-Za-z]+$/;
                var regex  = /^[a-zA-Z'’-]+(?: [a-zA-Z'’-]+)*$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(programName == "")
                {
                    printError("ediProgramNameErr", "Please Enter Fund Source Type Name *");
                    flag1 = false;
                }
                else if(regex.test(programName) === false)
                {
                    printError("ediProgramNameErr", "Fund Source Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(dscription == "")
                {
                    printError("editDescriptionErr", "Please Enter Program Description *");
                    flag2 = false;
                }
                // else if(regex.test(dscription) === false)
                // {
                //     printError("editDescriptionErr", "Program Description  Code Does not Contain Number *");
                //     flag2 = false;
                // }

                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    
                    var url= "{{ route('update-program',':id') }}";
                    urls = url.replace(':id',programId);

                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {programId:programId,programName:programName,dscription:dscription,parentId:parentId,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-program-modal').modal('hide');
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
                                $('#edit-program-modal').modal('hide');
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


            // program block data
            function programBlockFunction(programId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-program',':id') }}";
                url = url.replace(':id',programId);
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
                                data:{programId : programId
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "program Blocked Succefully !.",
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

            // program unblock data
            function programUnBlockFunction(programId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-program',':id') }}";
                urls = url.replace(':id',programId);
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
                                data:{programId : programId
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "program Activated Succefully !.",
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
