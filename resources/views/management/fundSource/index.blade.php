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
                                <li class="breadcrumb-item active">Fund Source</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Fund Sources</h4>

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
                            <strong>Fund Source: </strong> Fund Source Management.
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
                                    <h3 class="header-title mb-4">Manage Fund Source</h3>
                                </div>
                                @if(auth()->user()->can('Create Fund Source'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <a href="{{asset('uploads/template/fund_source.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Download Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#fund-source-modal">
                                                <i class='fa fa-upload'></i> Upload Fund Source
                                            </button>
                                            &nbsp;&nbsp;
                                            <button type="button" id="addFundSource" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#fund-source-name">
                                                <i class="mdi mdi-plus-circle"></i> Add Fund Source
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
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>Type Name</th>
                                        <th>Organization Name</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; $user_id = auth()->user()->id;?>
                                        @foreach($fundSources as $fundSource)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$fundSource->source_name}}</td>
                                                <td>{{$fundSource->source_email}}</td>
                                                <td>{{$fundSource->source_phone_number}}</td>
                                                <td>{{$fundSource->type_name}}</td>
                                                <td>{{$fundSource->organization_name}}</td>
                                                <td>{{$fundSource->first_name}}&nbsp;{{$fundSource->last_name}}</td>
                                                <td>
                                                    @if($fundSource->deleted_at == null)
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
                                                    @if($fundSource->deleted_at == null && $fundSource->created_by == $user_id)
                                                        @can('Update Fund Source')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" onclick="fundSourceEditFunction('{{$fundSource->fund_source_id}}')" data-bs-toggle="modal" data-bs-target="#edit-fund-source-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Fund Source')
                                                            <button type="button" onclick="fundSourceBlockFunction('{{$fundSource->fund_source_id}}')" id='fundSourceId' class="btn btn-danger waves-effect waves-light" title="Block Fund Source"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @if($fundSource->created_by == $user_id)
                                                            @can('Delete Fund Source')
                                                                <button type="button" onclick="fundSourceUnBlockFunction('{{$fundSource->fund_source_id}}')" id='fundSourceId' class="btn btn-success waves-effect waves-light" title="UnBlock Fund Source"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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
            </div>
        </div>

        <!--start fundSource detail Modal -->
        <div class="modal fade" id="fund-source-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Fund Source</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="fundSourceForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Fund Source<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="fundSource" >
                                <div class="error" id="fundSourceErr" style="color:red;"></div>
                                <div class="error" id="backendError" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="fundSourcesubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

         <!-- start fundsource modal form -->
         <div class="modal fade" id="fund-source-name" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Fund Source Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                
                            </div>
                        </div><hr>
                        <form role="form" id="SingleFundSourceForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="fundSourceName" class="form-label">Fund Source Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="fundSourceName" class="form-control" id="fundSourceName"  placeholder="Enter Fund Source Name">
                                        <div class="error" id="fundSourceNameErr" style="color:red;"></div>
                                        <div class="error" id="backEndError" style="color:red;"></div>
                                        
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="fundSourceEmail" class="form-label">Fund Source Email<strong style="color:red;">*</strong></label>
                                        <input type="text" name="fundSourceEmail" class="form-control" id="fundSourceEmail"  placeholder="Enter Fund Source Email">
                                        <div class="error" id="fundSourceEmailErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="sourcePhoneNumber" class="form-label">Fund Source Phone <strong style="color:red;">*</strong></label>
                                        <input type="text" name="sourcePhoneNumber" class="form-control" id="sourcePhoneNumber"  placeholder="Enter Fund Source Phone">
                                        <div class="error" id="sourcePhoneNumberErr" style="color:red;"></div>
                                        
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Fund Source Type <strong style="color:red;"></strong></label>
                                        <select id="selectFundSourceTypeName" name ="selectFundSourceTypeName" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="fundSourceTypeNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="fund_source_logo" class="form-label">Fund Source Logo <strong style="color:red;">*</strong></label>
                                        <input type="file" name="fund_source_logo" class="form-control" id="fundSourceLogo"  placeholder="Upload Fund Source Logo">
                                        <div class="error" id="fundSourceLogoErr" style="color:red;"></div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="fundSourcesubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit fundSource modal -->
        <div class="modal fade" id="edit-fund-source-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Fund Source</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit fundSource modal -->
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

            $(document).on('click', '#fundSourcesubmit', function(e){
                printError("backEndError", "");
                printError("fundSourceErr", "");
            });

            // View all Fund Source Type and display in form
            $(document).on('click','#addFundSource',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getFundSourceType",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Fund Source Type</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['fund_source_type_id']+"\">"+ response[prop]['type_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectFundSourceTypeName").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            //Upload Fund Source validation
            $(document).on('click', '#fundSourcesubmit', function(e){
                e.preventDefault();

                var fundSource = document.getElementById("fundSource").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                fundSourceExcel = fundSource.substring(fundSource.lastIndexOf('.'));
                if(fundSource == "")
                {
                    printError("fundSourceErr", "Please Fund Source File *");
                    flag = false;
                }
                else if(regex.indexOf(fundSourceExcel) < 0)
                {
                    
                    printError("fundSourceErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#fundSourceForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-fundSource') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#fund-source-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Fund Source Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#fund-source-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Some Fund Source Already Exist, Check Uploaded Excel File Data",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#fund-source-modal').modal('hide');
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
                        error: function(response) {
                        }
                    });
                    return true;
                } else {
                    return false;
                }

            });

            $(document).on('click', '#fundSourceName', function(e){
                printError("fundSourceNameErr", "");
            });

            $(document).on('click', '#fundSourceEmail', function(e){
                printError("fundSourceEmailErr", "");
            });

            $(document).on('click', '#sourcePhoneNumber', function(e){
                printError("sourcePhoneNumberErr", "");
            });

            $(document).on('change', '#selectFundSourceTypeName', function(e){
                printError("fundSourceTypeNameErr", "");
            });

            // Fund Source details validation
            $(document).on('click', '#fundSourcesubmit', function(e){
                e.preventDefault();

                var sourceName = document.getElementById("fundSourceName").value;
                var sourceEmail = document.getElementById("fundSourceEmail").value;
                var sourcePhoneNumber = document.getElementById("sourcePhoneNumber").value;
                var selectFundSourceTypeName = document.getElementById("selectFundSourceTypeName").value;

                let flag1 = flag2 = flag3 = flag4 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(sourceName == "")
                {
                    printError("fundSourceNameErr", "Please Enter Fund Source Name *");
                    flag1 = false;
                }
                else if(regex.test(sourceName) === false)
                {
                    printError("fundSourceNameErr", "Fund Source Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(sourceEmail == "")
                {
                    printError("fundSourceEmailErr", "Please Enter Fund Source Email *");
                    flag2 = false;
                }
                else if(regexemail.test(sourceEmail) === false && regexemail.test(sourceEmail) === false)
                {
                    printError("fundSourceEmailErr", "Invalid Email *");
                    flag2 = false;
                }
                else if(sourcePhoneNumber == "")
                {
                    printError("sourcePhoneNumberErr", "Please Enter Phone No *");
                    flag3= false;
                }
                else if(regexPhone.test(sourcePhoneNumber) === false && regexPhone1.test(sourcePhoneNumber) === false) {
                    printError("sourcePhoneNumberErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag3= false;
                }
                else if(selectFundSourceTypeName == "")
                {
                    printError("fundSourceTypeNameErr", "Please Select Fund Source Type *");
                        flag4 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#SingleFundSourceForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-fundSource') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#fund-source-name').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Fund Source Saved Successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#fund-source-name').modal('hide');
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
                                $('#fund-source-name').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Fund Source Name Already Exist",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#fund-source-name').modal('hide');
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

            //Fund Source edit data
            function fundSourceEditFunction(fundSourceId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let organization_id = null;
                var url= "{{ route('edit-fundSource',':id') }}";
                urls = url.replace(':id',fundSourceId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        if(response[2]['statusCode'] == 200){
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
                                            temp +="<input type=\"hidden\" name=\"fund_source_id\" id=\"editfundSourceId\" value=\""+response[0][0]['fund_source_id'] +"\">";
                                            temp +="<label for=\"source_name\" class=\"form-label\">Fund Source Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"source_name\" class=\"form-control\" id=\"editfundSourceName\"  placeholder=\"Enter Fund Source Name\" value=\""+response[0][0]['source_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editfundSourceNameErr\" style=\"color:red;\"></div>";
                                            temp +="<div class=\"error\" id=\"backendError\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"source_email\" class=\"form-label\">Fund Source Email <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"source_email\" class=\"form-control\" id=\"editfundSourceEmail\"  placeholder=\"Enter Fund Source Code\" value=\""+response[0][0]['source_email'] +"\">";
                                            temp +="<div class=\"error\" id=\"editfundSourceEmailErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";

                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<input type=\"hidden\" name=\"fund_source_id\" id=\"editfundSourceId\" value=\""+response[0][0]['fund_source_id'] +"\">";
                                            temp +="<label for=\"source_phone_number\" class=\"form-label\">Fund Source Phone <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"source_phone_number\" class=\"form-control\" id=\"editsourcePhoneNumber\"  placeholder=\"Enter Fund Source Name\" value=\""+response[0][0]['source_phone_number'] +"\">";
                                            temp +="<div class=\"error\" id=\"editsourcePhoneNumberErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editselectFundSourceTypeName\" class=\"form-label\">Fund Type <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select id=\"editselectFundSourceTypeName\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                temp +="<option value=\""+response[0][0]['fund_source_type_id']+"\">"+ response[0][0]['type_name'] +"</option>";
                                                $.each(response[1], function(prop, value) {
                                                    if(response[0][0]['fund_source_type_id'] !== response[1][prop]['fund_source_type_id']){
                                                        temp +="<option value=\""+response[1][prop]['fund_source_type_id']+"\">"+ response[1][prop]['type_name'] +"</option>"; 
                                                    }
                                                });
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editselectFundSourceTypeNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editfundSourcesubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                        $(".select2").select2({
                            minimumResultsForSearch: 0,
                            dropdownParent: $('#edit-fund-source-modal') // replace with your modal ID
                        });
                    },
                    error: function (response){
                    }
                });

            }

            $(document).on('click', '#editfundSourceName', function(e){
                printError("editfundSourceNameErr", "");
            });

            $(document).on('click', '#editfundSourceEmail', function(e){
                printError("editfundSourceEmailErr", "");
            });

            $(document).on('click', '#editsourcePhoneNumber', function(e){
                printError("editsourcePhoneNumberErr", "");
            });

            $(document).on('change', '#editselectFundSourceTypeName', function(e){
                printError("editfundSourceTypeNameErr", "");
            });

            //Update Fund Source validation
            $(document).on('click', '#editfundSourcesubmit', function(e){
                e.preventDefault();
                var fundSourceId = document.getElementById("editfundSourceId").value;
                var sourceName = document.getElementById("editfundSourceName").value;
                var sourceEmail = document.getElementById("editfundSourceEmail").value;
                var sourcePhoneNumber = document.getElementById("editsourcePhoneNumber").value;
                var selectFundSourceTypeName = document.getElementById("editselectFundSourceTypeName").value;

                let flag1 = flag2 = flag3 = flag4 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(sourceName == "")
                {
                    printError("editfundSourceNameErr", "Please Enter Fund Source Name *");
                    flag1 = false;
                }
                else if(regex.test(sourceName) === false)
                {
                    printError("editfundSourceNameErr", "Fund Source Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(sourceEmail == "")
                {
                    printError("editfundSourceEmailErr", "Please Enter Fund Source Email *");
                    flag2 = false;
                }
                else if(regexemail.test(sourceEmail) === false && regexemail.test(sourceEmail) === false)
                {
                    printError("editfundSourceEmailErr", "Invalid Email *");
                    flag2 = false;
                }
                else if(sourcePhoneNumber == "")
                {
                    printError("editsourcePhoneNumberErr", "Please Enter Phone No *");
                    flag3= false;
                }
                else if(regexPhone.test(sourcePhoneNumber) === false && regexPhone1.test(sourcePhoneNumber) === false) {
                    printError("editsourcePhoneNumberErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag3= false;
                }
                else if(selectFundSourceTypeName == "")
                {
                    printError("editfundSourceTypeNameErr", "Please Select Fund Source Type *");
                        flag4 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    var url= "{{ route('update-fundSource',':id') }}";
                    urls = url.replace(':id',fundSourceId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {fundSourceId:fundSourceId,sourceName:sourceName,sourceEmail:sourceEmail,sourcePhoneNumber:sourcePhoneNumber,selectFundSourceTypeName:selectFundSourceTypeName,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-fund-source-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Fund Source Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#edit-fund-source-modal').modal('hide');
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
                                $('#edit-fund-source-modal').modal('hide');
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

            // Fund Source Type block data
            function fundSourceBlockFunction(fundSourceID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-fundSource',':id') }}";
                url = url.replace(':id',fundSourceID);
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
                                data:{fundSourceID : fundSourceID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Fund Source Blocked Succefully !.",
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

            // Fund Source Type unblock data
            function fundSourceUnBlockFunction(fundSourceID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-fundSource',':id') }}";
                urls = url.replace(':id',fundSourceID);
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
                                data:{fundSourceID : fundSourceID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Fund Source Activated Succefully !.",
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
