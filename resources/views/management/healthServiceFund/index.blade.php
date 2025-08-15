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
                                <li class="breadcrumb-item active">Health Service Fund</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Health Service Fund</h4>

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
                            <strong>Fund Source Type :</strong> Health Service Fund Management.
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
                                    <h3 class="header-title mb-4">Manage Health Service Fund</h3>
                                </div>
                                @if(auth()->user()->can('Create Health Service Fund'))
                                <div class="col-sm-8">
                                    <div class="text-sm-end mt-2 mt-sm-0">
                                        <a href="{{asset('uploads/template/fund_source_type.xlsx')}}" class="text-muted fw-bold">
                                            <i class='fa fa-download'></i> Download Template
                                        </a>
                                        &nbsp;&nbsp;
                                        <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#fund-source-type-model">
                                            <i class='fa fa-upload'></i> Upload Health Service Fund
                                        </button>
                                        &nbsp;&nbsp;
                                        <button type="button" id="addFundSource" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#fund-source-type">
                                            <i class="mdi mdi-plus-circle"></i> Add Health Service Fund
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
                                        <th>Health Service Fund</th>
                                        <th>Code</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($healthServiceFunds as $healthServiceFund)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$healthServiceFund->hsf_name}}</td>
                                                <td>{{$healthServiceFund->hsf_code}}</td>
                                                <td>{{$healthServiceFund->first_name}}&nbsp;{{$healthServiceFund->last_name}}</td>
                                                <td>
                                                    @if($healthServiceFund->deleted_at == null)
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
                                                    @if($healthServiceFund->deleted_at == null)
                                                        @can('Update Health Service Fund')
                                                            <button id="editBank" type="button" class="btn btn-primary waves-effect waves-light" onclick="healthServiceFundEditFunction('{{$healthServiceFund->hsf_id}}')" data-bs-toggle="modal" data-bs-target="#edit-fund-source-type-model">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Health Service Fund')
                                                            <button type="button" onclick="healthServiceFundBlockFunction('{{$healthServiceFund->hsf_id}}')" id='healthServiceFundId' class="btn btn-danger waves-effect waves-light" title="Edit Fund Source Type"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @can('Delete Health Service Fund')
                                                            <button type="button" onclick="healthServiceFundUnBlockFunction('{{$healthServiceFund->hsf_id}}')" id='healthServiceFundId' class="btn btn-success waves-effect waves-light" title="UnBlock Bank"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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
        <div class="modal fade" id="fund-source-type-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Fund Source Type</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="healthServiceFundForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Upload Fund Source Type<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="healthServiceFund" >
                                <div class="error" id="healthServiceFundErr" style="color:red;"></div>
                                <div class="error" id="healthServiceFundBackErr" style="color:red;"></div>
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
        <!--end healthServiceFund detail Modal -->

         <!-- start empoyer modal form -->
         <div class="modal fade" id="fund-source-type" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Fund Source Type</h4>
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
                                    <label for="fund-source-type" class="form-label">Health Service Fund Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="fund-source-type" class="form-control" id="healthServiceFundName"  placeholder="Enter Health Service Fund Name">
                                    <div class="error" id="healthServiceFundNameErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="hsf_code" class="form-label">Health Service Fund Code<strong style="color:red;">*</strong></label>
                                    <input type="text" name="hsf_code" class="form-control" id="healthServiceFundCode"  placeholder="Enter Health Service Fund Code">
                                    <div class="error" id="healthServiceFundCodeErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="healthServiceFundSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit healthServiceFund modal -->
        <div class="modal fade" id="edit-fund-source-type-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit health Service Fund</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit healthServiceFund modal -->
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

            //Upload healthServiceFund validation
            $(document).on('click', '#uploadFundSourceSubmit', function(e){
                e.preventDefault();

                var healthServiceFund = document.getElementById("healthServiceFund").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                healthServiceFundExcel = healthServiceFund.substring(healthServiceFund.lastIndexOf('.'));
                if(healthServiceFund == "")
                {
                    printError("healthServiceFundBackErr", "");
                    printError("healthServiceFundErr", "Please Upload healthServiceFund File *");
                    flag = false;
                }
                else if(regex.indexOf(healthServiceFundExcel) < 0)
                {
                    printError("healthServiceFundBackErr", "");
                    printError("healthServiceFundErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#healthServiceFundForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-healthServiceFund') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#fund-source-type-model').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "healthServiceFund Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['message'] == 'Internal Server Error')
                            {
                                $('#fund-source-type-model').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server errr, Some data Already Exist",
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
                                $('#fund-source-type-model').modal('hide');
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

            $(document).on('click', '#healthServiceFundName', function(e){
                printError("healthServiceFundNameErr", "");
            });
            $(document).on('click', '#healthServiceFundCode', function(e){
                printError("healthServiceFundCodeErr", "");
                printError("backendErr", "");
            });

            // healthServiceFund validation and save
            $(document).on('click', '#healthServiceFundSubmit', function(e){
                e.preventDefault();

                var healthServiceFundName = document.getElementById("healthServiceFundName").value;
                var healthServiceFundCode = document.getElementById("healthServiceFundCode").value;

                let flag1 = flag2 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regexwebsite =  /^(\w+[\-\.])*\w(\w+\.)+[A-Za-z]+$/;
                var regex  = /^[a-zA-Z'’-]+(?: [a-zA-Z'’-]+)*$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(healthServiceFundName == "")
                {
                    printError("healthServiceFundNameErr", "Please Enter fund Source Type Name *");
                    flag1 = false;
                }
                else if(regex.test(healthServiceFundName) === false)
                {
                    printError("healthServiceFundNameErr", "fund Source Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(healthServiceFundCode == "")
                {
                    printError("healthServiceFundCodeErr", "Please Enter fund Source Type Code *");
                    flag2 = false;
                }
                else if(regex.test(healthServiceFundCode) === false)
                {
                    printError("healthServiceFundCodeErr", "fund Source Type Code Does not Contain Number *");
                    flag2 = false;
                }

                if(flag1 == true && flag2 == true ) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        url: "{{ route('insert-healthServiceFund') }}",
                        type: "POST",
                        dataType: "json",
                        data: {healthServiceFundName:healthServiceFundName,healthServiceFundCode:healthServiceFundCode,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#fund-source-type').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "fund Source Type Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#fund-source-type').modal('hide');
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
                                $('#fund-source-type').modal('hide');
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

            // Edit healthServiceFund validation and save
            function healthServiceFundEditFunction(healthServiceFundId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                var url = "{{ route('edit-healthServiceFund', ':id') }}";
                var urls = url.replace(':id', healthServiceFundId);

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

                            // Input fields for healthServiceFund details
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<input type="hidden" name="hsf_id" id="edithealthServiceFundId" value="${response[0][0]['hsf_id']}">`;
                            temp += `<label for="hsf_name" class="form-label">Fund Source Name <strong style="color:red;">*</strong></label>`;
                            temp += `<input type="text" name="hsf_name" class="form-control" id="edithealthServiceFundName" placeholder="Enter Fund Source Type Name" value="${response[0][0]['hsf_name']}">`;
                            temp += `<div class="error" id="edithealthServiceFundNameErr" style="color:red;"></div>`;
                            temp += `<div class="error" id="editbackendErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<label for="hsf_code" class="form-label">Fund Source Code <strong style="color:red;">*</strong></label>`;
                            temp += `<input type="text" name="hsf_code" class="form-control" id="edithealthServiceFundCode" placeholder="Enter Fund Source" value="${response[0][0]['hsf_code']}">`;
                            temp += `<div class="error" id="edithealthServiceFundCodeErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";
                            temp += "</div>";

                            // Buttons
                            temp += "<div class=\"text-end\">";
                            temp += `<button type="button" id=\"closedModal\" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;`;
                            temp += `<button class="ladda-button btn btn-success btn-md" id="edithealthServiceFundSubmit" type="submit" dir="ltr" data-style="expand-left"><i class="fa fa-check-circle"></i> Save Data</button>`;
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

            $(document).on('click', '#edithealthServiceFundName', function(e){
                printError("edithealthServiceFundNameErr", "");
            });
            $(document).on('click', '#edithealthServiceFundCode', function(e){
                printError("edithealthServiceFundCodeErr", "");
            });

             // healthServiceFund validation and save
             $(document).on('click', '#edithealthServiceFundSubmit', function(e){
                e.preventDefault();
                
                var healthServiceFundId = document.getElementById("edithealthServiceFundId").value;
                var healthServiceFundName = document.getElementById("edithealthServiceFundName").value;
                var healthServiceFundCode = document.getElementById("edithealthServiceFundCode").value;

                let flag1 = flag2 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regexwebsite =  /^(\w+[\-\.])*\w(\w+\.)+[A-Za-z]+$/;
                var regex  = /^[a-zA-Z'’-]+(?: [a-zA-Z'’-]+)*$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(healthServiceFundName == "")
                {
                    printError("edihealthServiceFundNameErr", "Please Enter Fund Source Type Name *");
                    flag1 = false;
                }
                else if(regex.test(healthServiceFundName) === false)
                {
                    printError("edihealthServiceFundNameErr", "Fund Source Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(healthServiceFundCode == "")
                {
                    printError("edithealthServiceFundCodeErr", "Please Enter Fund Source Type Code *");
                    flag2 = false;
                }
                else if(regex.test(healthServiceFundCode) === false)
                {
                    printError("edihealthServiceFundCodeErr", "Fund Source Type Code Does not Contain Number *");
                    flag2 = false;
                }

                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    
                    var url= "{{ route('update-healthServiceFund',':id') }}";
                    urls = url.replace(':id',healthServiceFundId);

                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {healthServiceFundId:healthServiceFundId,healthServiceFundName:healthServiceFundName,healthServiceFundCode:healthServiceFundCode,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-fund-source-type-model').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Health Service Fund Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#edit-fund-source-type-model').modal('hide');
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
                                $('#edit-fund-source-type-model').modal('hide');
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
                    return true;
                } else {
                    return false;
                }

            });


            // healthServiceFund block data
            function healthServiceFundBlockFunction(healthServiceFundId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-healthServiceFund',':id') }}";
                url = url.replace(':id',healthServiceFundId);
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
                                data:{healthServiceFundId : healthServiceFundId
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Health Service Fund Blocked Succefully !.",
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

            // healthServiceFund unblock data
            function healthServiceFundUnBlockFunction(healthServiceFundId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-healthServiceFund',':id') }}";
                urls = url.replace(':id',healthServiceFundId);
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
                                data:{healthServiceFundId : healthServiceFundId
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Health Service Fund Activated Succefully !.",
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
