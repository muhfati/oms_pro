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
                                <li class="breadcrumb-item active">Salary Scale</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Salary Scale</h4>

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
                            <strong>Salary Scale :</strong> Salary Scale Management.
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
                                    <h3 class="header-title mb-4">Manage Salary Scale</h3>
                                </div>
                                @if(auth()->user()->can('Create Salary Scale'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <a href="{{asset('uploads/template/salary_scale.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Download Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#upload-salary-scale-modal">
                                                <i class='fa fa-upload'></i> Upload Record
                                            </button>
                                            &nbsp;&nbsp;
                                            <button type="button" id="addSalaryScale" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#salary-scal-model-name">
                                                <i class="mdi mdi-plus-circle"></i> Add Salary Scale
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
                                        <th>Salary Scale Code</th>
                                        <th>Education Level</th>
                                        <th>Salary Amount</th>
                                        <th>Stipend Percentage</th>
                                        <th>Tax Percentage</th>
                                        <th>SSF Percentage</th>
                                        <th>HSF Percentage</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($salaryScales as $salaryScale)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$salaryScale->scale_code}}</td>
                                                <td>{{$salaryScale->education_level_name}}</td>
                                                <td>{{number_format($salaryScale->salary_amount)}} {{$salaryScale->unit}}</td>
                                                <td>{{$salaryScale->stipend_percent}}% - {{number_format(($salaryScale->salary_amount * $salaryScale->stipend_percent)/100)}}  {{$salaryScale->unit}}</td>
                                                <td>{{$salaryScale->tax_percent}}% - {{number_format(($salaryScale->salary_amount * $salaryScale->tax_percent)/100)}}  {{$salaryScale->unit}} </td>
                                                <td>{{$salaryScale->ssf_percent}}% - {{number_format(($salaryScale->salary_amount * $salaryScale->ssf_percent)/100)}}  {{$salaryScale->unit}} </td>
                                                <td>{{$salaryScale->hsf_percent}}% - {{number_format(($salaryScale->salary_amount * $salaryScale->hsf_percent)/100)}}  {{$salaryScale->unit}} </td>
                                                <td>{{$salaryScale->first_name}}&nbsp;{{$salaryScale->last_name}}</td>
                                                <td>
                                                    @if($salaryScale->deleted_at == null)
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
                                                    @if($salaryScale->deleted_at == null)
                                                        @can('Update Salary Scale')
                                                            <!-- <button id="editSalaryScale" type="button" class="btn btn-primary waves-effect waves-light" onclick="salaryScaleEditFunction('{{$salaryScale->salary_scale_id}}')" data-bs-toggle="modal" data-bs-target="#edit-salary-scale-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;  -->
                                                        @endcan
                                                        @can('Delete Salary Scale')
                                                            <button type="button" onclick="salaryScaleBlockFunction('{{$salaryScale->salary_scale_id}}')" id='salaryScaleID' class="btn btn-danger waves-effect waves-light" title="Block salaryScale" title="Delete Salary Scale"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @can('Delete Salary Scale')
                                                            <button type="button" onclick="salaryScaleUnBlockFunction('{{$salaryScale->salary_scale_id}}')" id='salaryScaleID' class="btn btn-success waves-effect waves-light" title="UnBlock Salary Scale"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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
        <div class="modal fade" id="upload-salary-scale-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Salary Scale</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="bankForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Upload Salary Scale<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="salaryScale" >
                                <div class="error" id="salaryScaleErr" style="color:red;"></div> 
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadsalaryScaleSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!--end bank detail Modal -->

         <!-- start empoyer modal form -->
         <div class="modal fade" id="salary-scal-model-name" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Salary Scale Details</h4>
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
                                    <label for="scale_code" class="form-label">Salary Scale Code <strong style="color:red;">*</strong></label>
                                    <input type="text" name="scale_code" class="form-control" id="salaryScaleName"  placeholder="Enter Salary Scale Name">
                                    <div class="error" id="salaryScaleNameErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="selectEducationLevelId" class="form-label">Education Level <strong style="color:red;">*</strong></label>
                                    <select name="selectEducationLevelId" id="selectEducationLevelId" class="form-control select2" data-toggle="select2" data-width="100%">

                                    </select>
                                    <div class="error" id="selectEducationLevelIdErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="salary_amount" class="form-label">Salary Amount<strong style="color:red;">*</strong></label>
                                    <input type="text" name="salary_amount" class="form-control" id="salaryAmount"  placeholder="Enter Salary Amount">
                                    <div class="error" id="salaryAmountErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="selectUnit" class="form-label">Select Unit <strong style="color:red;">*</strong></label>
                                    <select name="selectUnit" id="selectUnit" class="form-control select2" data-toggle="select2" data-width="100%">
                                        <option value="" selected disabled >Select Unit</option>
                                        <option value="TZS">TZS</option>
                                        <option value="USD">USD</option>
                                    </select>
                                    <div class="error" id="selectUnitErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="stipend_percent" class="form-label">Stipend Percentage <strong style="color:red;">*</strong></label>
                                    <input type="text" step="any" name="stipend_percent" class="form-control" id="stipendPercent"  placeholder="Enter Stipend Percent">
                                    <div class="error" id="stipendPercentErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="tax_percent" class="form-label">Tax Percentage<strong style="color:red;">*</strong></label>
                                    <input type="number"  step="any" name="tax_percent" class="form-control" id="taxPercent"  placeholder="Enter Tax Percentage">
                                    <div class="error" id="taxPercentErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="ssfId" class="form-label">SSF Type <strong style="color:red;">*</strong></label>
                                    <select name="ssfId" id="ssfId" class="form-control select2" data-toggle="select2" data-width="100%">

                                    </select>
                                    <div class="error" id="ssfIdErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="ssf_percent" class="form-label">SSF Percentage <strong style="color:red;">*</strong></label>
                                    <input type="number"  step="any" name="ssf_percent" class="form-control" id="ssfPercent"  placeholder="Enter SSF Percentage">
                                    <div class="error" id="ssfPercentErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="hsfId" class="form-label">HSF Type <strong style="color:red;">*</strong></label>
                                    <select name="hsfId" id="hsfId" class="form-control select2" data-toggle="select2" data-width="100%">

                                    </select>
                                    <div class="error" id="hsfIdErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="hsf_percent" class="form-label">HSF Percentage<strong style="color:red;">*</strong></label>
                                    <input type="number" step="any" name="hsf_percent" class="form-control" id="hsfPercent"  placeholder="Enter HSF Percentage">
                                    <div class="error" id="hsfPercentErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="selectFundSourceId" class="form-label">Fund Source<strong style="color:red;">*</strong></label>
                                    <select name="selectFundSourceId" id="selectFundSourceId" class="form-control select2" data-toggle="select2" data-width="100%">

                                    </select>
                                    <div class="error" id="selectFundSourceIdErr" style="color:red;"></div>
                                </div>
                            </div>
                            </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="salaryScaleSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit bank modal -->
        <div class="modal fade" id="edit-bank-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Bank</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit bank modal -->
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

            // View all Fund Source and display in form
            $(document).on('click', '#addSalaryScale', function () {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getFundSource",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Fund Source</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['fund_source_id']+"\">"+ response[prop]['source_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectFundSourceId").html(temp);
                    },
                    error: function (response) {
                        console.log("Error fetching fund sources", response);
                    }
                });
            });

            // View all ssf and display in form
            $(document).on('click', '#addSalaryScale', function () {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getSsfData",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select SSF Type</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['ssf_id']+"\">"+ response[prop]['ssf_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#ssfId").html(temp);
                    },
                    error: function (response) {
                        console.log("Error fetching Social Service Fund", response);
                    }
                });
            });

            // View all hsf and display in form
            $(document).on('click', '#addSalaryScale', function () {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getHsfData",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select HSF Type</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['hsf_id']+"\">"+ response[prop]['hsf_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#hsfId").html(temp);
                    },
                    error: function (response) {
                        console.log("Error fetching Health Service Fund", response);
                    }
                });
            });

            // View all Education level and display in form
            $(document).on('click','#addSalaryScale',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getEducationLevel",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Education Level</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['education_level_id']+"\">"+ response[prop]['education_level_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectEducationLevelId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            //Upload Bank validation
            $(document).on('click', '#uploadsalaryScaleSubmit', function(e){
                e.preventDefault();

                var salaryScale = document.getElementById("salaryScale").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                salaryScaleExcel = salaryScale.substring(salaryScale.lastIndexOf('.'));
                if(salaryScale == "")
                {
                    printError("salaryScaleErr", "Please Upload Bank File *");
                    flag = false;
                }
                else if(regex.indexOf(salaryScaleExcel) < 0)
                {
                    printError("salaryScaleErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#bankForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-salaryScale') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#upload-salary-scale-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Salary Scale Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['message'] == 'Internal Server Error')
                            {
                                $('#upload-bank-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Some Salary Scale Code Already Exist, Check Uploaded Excel File Data",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#upload-bank-modal').modal('hide');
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

            $(document).on('click', '#salaryScaleName', function(e){
                printError("salaryScaleNameErr", "");
            });
            $(document).on('change', '#selectEducationLevelId', function(e){
                printError("selectEducationLevelIdErr", "");
            });
            $(document).on('click', '#salaryAmount', function(e){
                printError("salaryAmountErr", "");
            });
            $(document).on('click', '#selectUnit', function(e){
                printError("selectUnitErr", "");
            });
            $(document).on('click', '#stipendPercent', function(e){
                printError("stipendPercentErr", "");
            });
            $(document).on('click', '#taxPercent', function(e){
                printError("taxPercentErr", "");
            });
            $(document).on('click', '#ssfPercent', function(e){
                printError("ssfPercentErr", "");
            });
            $(document).on('click', '#hsfPercent', function(e){
                printError("hsfPercentErr", "");
            });
            $(document).on('change', '#selectFundSource', function(e){
                printError("selectFundSourceIdErr", "");
            });
            $(document).on('change', '#ssfId', function(e){
                printError("ssfIdErr", "");
            });
            $(document).on('change', '#hsfId', function(e){
                printError("hsfIdErr", "");
            });

            // Bank validation and save
            $(document).on('click', '#salaryScaleSubmit', function(e){
                e.preventDefault();
                var salaryScaleName = document.getElementById("salaryScaleName").value;
                var selectEducationLevelId = document.getElementById("selectEducationLevelId").value;
                var salaryAmount = document.getElementById("salaryAmount").value;
                var selectUnit = document.getElementById("selectUnit").value;
                var stipendPercent = document.getElementById("stipendPercent").value;
                var selectFundSource = document.getElementById("selectFundSourceId").value;
                var taxPercent = document.getElementById("taxPercent").value;
                var ssfPercent = document.getElementById("ssfPercent").value;
                var hsfPercent = document.getElementById("hsfPercent").value;
                var ssfId = document.getElementById("ssfId").value;
                var hsfId = document.getElementById("hsfId").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 =
                    flag11 = true;

                var regex  = /^[a-zA-Z'’-]+(?: [a-zA-Z'’-]+)*$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(salaryScaleName == "")
                {
                    printError("salaryScaleNameErr", "Please Enter Salary Scale Code *");
                    flag1 = false;
                }
                else if(selectEducationLevelId == "")
                {
                    printError("selectEducationLevelIdErr", "Please Select Education Level *");
                    flag2 = false;
                }
                else if(salaryAmount == "")
                {
                    printError("salaryAmountErr", "Please Enter Salary Amount *");
                    flag3 = false;
                }
                else if(selectUnit == "")
                {
                    printError("selectUnitErr", "Please Select Unit *");
                    flag4= false;
                }
                else if(stipendPercent == "")
                {
                    printError("stipendPercentErr", "Please Enter Stipend Percentage *");
                    flag5 = false;
                }
                
                else if(taxPercent == "")
                {
                    printError("taxPercentErr", "Please Enter Tax Percentage *");
                    flag7 = false;
                }
                else if(ssfId == "")
                {
                    printError("ssfIdErr", "Please Select Social Service Fund *");
                    flag10 = false;
                }
                else if(ssfPercent == "")
                {
                    printError("ssfPercentErr", "Please Enter SSF Percentage *");
                    flag8 = false;
                }
                else if(hsfId == "")
                {
                    printError("hsfIdErr", "Please Select Health Service Fund *");
                    flag11 = false;
                }
                else if(hsfPercent == "")
                {
                    printError("hsfPercentErr", "Please Enter HSF Percentage *");
                    flag9 = false;
                }
                else if(selectFundSource == "")
                {
                    printError("selectFundSourceErr", "Please Select Fund Source *");
                    flag6 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true && flag8 == true && flag9 == true && flag10 == true && flag11 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        url: "{{ route('insert-salaryScale') }}",
                        type: "POST",
                        dataType: "json",
                        data: {salaryScaleName:salaryScaleName,selectEducationLevelId:selectEducationLevelId,salaryAmount:salaryAmount,selectUnit:selectUnit,stipendPercent:stipendPercent,ssfPercent:ssfPercent,hsfPercent:hsfPercent,selectFundSource:selectFundSource,hsfId:hsfId,ssfId:ssfId,taxPercent:taxPercent,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#salary-scal-model-name').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Salary Scale Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#salary-scal-model-name').modal('hide');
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
                        },
                        error: function(response) {
                        }
                    });
                    return true;
                } else {
                    return false;
                }

            });

            // Bank block data
            function salaryScaleBlockFunction(bankID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-salaryScale',':id') }}";
                url = url.replace(':id',bankID);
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
                                data:{bankID : bankID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Salary Scale Blocked Succefully !.",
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

            // Bank unblock data
            function salaryScaleUnBlockFunction(bankID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-salaryScale',':id') }}";
                urls = url.replace(':id',bankID);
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
                                data:{bankID : bankID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Salary Scale Activated Succefully !.",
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
