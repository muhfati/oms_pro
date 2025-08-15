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
                                <li class="breadcrumb-item active">Tax and Deduction</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Tax and Deduction</h4>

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
                            <strong>Tax and Deduction: </strong> Tax and Deduction Management.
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
                                    <h3 class="header-title mb-4">Manage Tax and Deduction</h3>
                                </div>
                                @if(auth()->user()->can('Create Tax Deduction'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <a href="{{asset('uploads/template/fund_source.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Download Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#fund-source-modal">
                                                <i class='fa fa-upload'></i>UploadTax Deduction
                                            </button>
                                            &nbsp;&nbsp;
                                            <button type="button" id="addtaxDeduction" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#tax-deduction-modal">
                                                <i class="mdi mdi-plus-circle"></i> Add Tax Deduction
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
                                        <th>Deduction Name</th>
                                        <th>Deduction Code</th>
                                        <th>Deduction Percent</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($taxDeductions as $taxDeduction)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$taxDeduction->tax_deduction_name}}</td>
                                                <td>{{$taxDeduction->tax_deduction_code}}</td>
                                                <td>{{$taxDeduction->deduction_percent}}</td>
                                                <td>{{$taxDeduction->first_name}}&nbsp;{{$taxDeduction->last_name}}</td>
                                                <td>
                                                    @if($taxDeduction->deleted_at == null)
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
                                                    @if($taxDeduction->deleted_at == null)
                                                        @can('Update Tax Deduction')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" onclick="taxDeductionEditFunction('{{$taxDeduction->tax_deduction_id}}')" data-bs-toggle="modal" data-bs-target="#edit-tax-deduction-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Tax Deduction')
                                                            <button type="button" onclick="taxDeductionBlockFunction('{{$taxDeduction->tax_deduction_id}}')" id='taxDeductionId' class="btn btn-danger waves-effect waves-light" title="Block Tax Deduction" title="Edit Employment Type"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @can('Delete Tax Deduction')
                                                            <button type="button" onclick="taxDeductionUnBlockFunction('{{$taxDeduction->tax_deduction_id}}')" id='taxDeductionId' class="btn btn-success waves-effect waves-light" title="UnBlock Employment Type"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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
            </div>
        </div>

        <!--start taxDeduction detail Modal -->
        <div class="modal fade" id="fund-source-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Tax and Deduction</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="taxDeductionForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Tax Deduction<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="taxDeduction" >
                                <div class="error" id="taxDeductionErr" style="color:red;"></div>
                                <div class="error" id="backendError" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="taxDeductionsubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

         <!-- start empoyer modal form -->
         <div class="modal fade" id="tax-deduction-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Tax and Deduction Details</h4>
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
                                    <label for="tax_deduction_name" class="form-label">Tax Deduction Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="tax_deduction_name" class="form-control" id="taxDeductionName"  placeholder="Enter Tax Deduction Name">
                                    <div class="error" id="taxDeductionNameErr" style="color:red;"></div>
                                    <div class="error" id="backEndError" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="tax_deduction_code" class="form-label">Tax Deduction Code<strong style="color:red;">*</strong></label>
                                    <input type="text" name="tax_deduction_code" class="form-control" id="taxDeductionCode"  placeholder="Enter Tax Deduction Code">
                                    <div class="error" id="taxDeductionCodeErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="deduction_percent" class="form-label">Tax Deduction Percentage <strong style="color:red;">*</strong></label>
                                    <input type="number" step="any" name="deduction_percent" class="form-control" id="deductionPercent"  placeholder="Enter Deduction Percentage">
                                    <div class="error" id="deductionPercentErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="taxDeductionsubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- start edit taxDeduction modal -->
        <div class="modal fade" id="edit-tax-deduction-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Tax Deduction</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
            </div>
        </div>

    @endsection
    @section('datatable-js')
        <!-- third party js -->
        <script src="{{asset('assets/adminAssets/libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/selectize/js/standalone/selectize.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/mohithg-switchery/switchery.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/select2/js/select2.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/js/pages/form-advanced.init.js')}}"></script>
        <script src="{{asset('assets/adminAssets/js/pages/tickets.js')}}"></script>

        <script language="JavaScript" type="text/javascript">
            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                }
            })

            $(document).on('click', '#taxDeductionsubmit', function(e){
                printError("backEndError", "");
                printError("taxDeductionErr", "");
            });

            // Upload Tax Deduction validation
            $(document).on('click', '#taxDeductionsubmit', function(e){
                e.preventDefault();

                var taxDeduction = document.getElementById("taxDeduction").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                taxDeductionExcel = taxDeduction.substring(taxDeduction.lastIndexOf('.'));
                if(taxDeduction == "")
                {
                    printError("taxDeductionErr", "Please Tax Deduction File *");
                    flag = false;
                }
                else if(regex.indexOf(taxDeductionExcel) < 0)
                {
                    
                    printError("taxDeductionErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#taxDeductionForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-taxDeduction') }}",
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
                                        text: "Tax Deduction Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#admin-hierarchy-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Some Tax Deduction Already Exist, Check Uploaded Excel File Data",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#admin-hierarchy-modal').modal('hide');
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

            $(document).on('click', '#taxDeductionName', function(e){
                printError("taxDeductionNameErr", "");
            });
            $(document).on('click', '#taxDeductionCode', function(e){
                printError("taxDeductionCodeErr", "");
            });
            $(document).on('click', '#deductionPercent', function(e){
                printError("deductionPercentErr", "");
            });

            // Tax Deduction details validation
            $(document).on('click', '#taxDeductionsubmit', function(e){
                e.preventDefault();

                var taxDeductionName = document.getElementById("taxDeductionName").value;
                var taxDeductionCode = document.getElementById("taxDeductionCode").value;
                var deductionPercent = document.getElementById("deductionPercent").value;

                let flag1 = flag2 = flag3 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(taxDeductionName == "")
                {
                    printError("taxDeductionNameErr", "Please Enter Tax Deduction Name *");
                    flag1 = false;
                }
                else if(regex.test(taxDeductionName) === false)
                {
                    printError("taxDeductionNameErr", "Tax Deduction Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(taxDeductionCode == "")
                {
                    printError("taxDeductionCodeErr", "Please Enter Tax Deduction Code *");
                    flag2 = false;
                }
                else if(deductionPercent == "")
                {
                    printError("deductionPercentErr", "Please Enter Deduction Parcentage *");
                    flag3= false;
                }

                if(flag1 == true && flag2 == true && flag3 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');

                    $.ajax({
                        url: "{{ route('insert-taxDeduction') }}",
                        type: "POST",
                        dataType: "json",
                        data: {taxDeductionName:taxDeductionName,taxDeductionCode:taxDeductionCode,deductionPercent:deductionPercent,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#tax-deduction-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Tax Deduction Saved Successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#tax-deduction-modal').modal('hide');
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
                                $('#tax-deduction-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Tax Deduction Name Already Exist",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#tax-deduction-modal').modal('hide');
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

            // Tax Deduction edit data
            function taxDeductionEditFunction(taxDeductionId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let organization_id = null;
                var url= "{{ route('edit-taxDeduction',':id') }}";
                urls = url.replace(':id',taxDeductionId);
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
                                            temp +="<input type=\"hidden\" name=\"tax_deduction_id\" id=\"editTaxDeductionId\" value=\""+response[0][0]['tax_deduction_id']+"\">";
                                            temp +="<label for=\"tax_deduction_name\" class=\"form-label\"Tax Deduction Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"tax_deduction_name\" class=\"form-control\" id=\"editTaxDeductionName\"  placeholder=\"Enter Tax Deduction Name\" value=\""+response[0][0]['tax_deduction_name']+"\">";
                                            temp +="<div class=\"error\" id=\"editTaxDeductionNameErr\" style=\"color:red;\"></div>";
                                            temp +="<div class=\"error\" id=\"backendError\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"tax_deduction_code\" class=\"form-label\">Tax Deduction Code <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"tax_deduction_code\" class=\"form-control\" id=\"editTaxDeductionCode\"  placeholder=\"Enter Tax Deduction Code\" value=\""+response[0][0]['tax_deduction_code']+"\">";
                                            temp +="<div class=\"error\" id=\"editTaxDeductionCodeErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";

                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-12\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"deduction_percent\" class=\"form-label\"Tax Deduction Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"number\" step=\"any\" name=\"deduction_percent\" class=\"form-control\" id=\"editDeductionPercent\"  placeholder=\"Enter Tax Deduction Name\" value=\""+response[0][0]['deduction_percent']+"\">";
                                            temp +="<div class=\"error\" id=\"editDeductionPercentErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editTaxDeductionsubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                    },
                    error: function (response){
                    }
                });

            }

            $(document).on('click', '#editTaxDeductionName', function(e){
                printError("editTaxDeductionNameErr", "");
            });
            $(document).on('click', '#editTaxDeductionCode', function(e){
                printError("editTaxDeductionCodeErr", "");
            });
            $(document).on('click', '#editDeductionPercent', function(e){
                printError("editDeductionPercentErr", "");
            });

            // Update Tax Deduction validation
            $(document).on('click', '#editTaxDeductionsubmit', function(e){
                e.preventDefault();
                var taxDeductionId = document.getElementById("editTaxDeductionId").value;
                var taxDeductionName = document.getElementById("editTaxDeductionName").value;
                var taxDeductionCode = document.getElementById("editTaxDeductionCode").value;
                var deductionPercent = document.getElementById("editDeductionPercent").value;

                let flag1 = flag2 = flag3 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(taxDeductionName == "")
                {
                    printError("editTaxDeductionNameErr", "Please Enter Tax Deduction Name *");
                    flag1 = false;
                }
                else if(regex.test(taxDeductionName) === false)
                {
                    printError("editTaxDeductionNameErr", "Tax Deduction Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(taxDeductionCode == "")
                {
                    printError("editTaxDeductionCodeErr", "Please Enter Tax Deduction Code *");
                    flag2 = false;
                }
                else if(deductionPercent == "")
                {
                    printError("editDeductionPercentErr", "Please Enter Deduction Parcentage *");
                    flag3= false;
                }

                if(flag1 == true && flag2 == true && flag3 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    var url= "{{ route('update-taxDeduction',':id') }}";
                    urls = url.replace(':id',taxDeductionId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {taxDeductionId:taxDeductionId,taxDeductionName:taxDeductionName,taxDeductionCode:taxDeductionCode,deductionPercent:deductionPercent,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-tax-deduction-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Tax Deduction Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#edit-tax-deduction-modal').modal('hide');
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
                            else if(response['statusCode'] === 400)
                            {
                                $('#edit-tax-deduction-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Tax Deduction aAlready Exist",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#edit-tax-deduction-modal').modal('hide');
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

            // Tax Deduction Type block data
            function taxDeductionBlockFunction(taxDeductionID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-taxDeduction',':id') }}";
                url = url.replace(':id',taxDeductionID);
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
                                data:{taxDeductionID : taxDeductionID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Tax Deduction Blocked Succefully !.",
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

            // Tax Deduction Type unblock data
            function taxDeductionUnBlockFunction(taxDeductionID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-taxDeduction',':id') }}";
                urls = url.replace(':id',taxDeductionID);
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
                                data:{taxDeductionID : taxDeductionID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Tax Deduction Activated Succefully !.",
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
