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
                                <li class="breadcrumb-item active">Banks</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Bank</h4>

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
                            <strong>Bank :</strong> Bank Management.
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
                                    <h3 class="header-title mb-4">Manage Bank</h3>
                                </div>
                                @if(auth()->user()->can('Create Bank'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <a href="{{asset('uploads/template/bank.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Download Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#upload-bank-modal">
                                                <i class='fa fa-upload'></i> Upload Record
                                            </button>
                                            &nbsp;&nbsp;
                                            <button type="button" id="addBank" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#bank-model-name">
                                                <i class="mdi mdi-plus-circle"></i> Add Bank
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
                                        <th>Bank Name</th>
                                        <th>Abraviation</th>
                                        <th>Address</th>
                                        <th>Bank Email</th>
                                        <th>Phome No</th>
                                        <th>Parent Name</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; $user_id = auth()->user()->id; ?>
                                        @foreach($banks as $bank)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$bank->bank_name}}</td>
                                                <td>{{$bank->abraviation}}</td>
                                                <td>{{$bank->location_name}}</td>
                                                <td>{{$bank->bank_email}}</td>
                                                <td>{{$bank->bank_phone_no}}</td>
                                                <td>{{$bank->parent_name}}</td>
                                                <td>{{$bank->first_name}}&nbsp;{{$bank->last_name}}</td>
                                                <td>
                                                    @if($bank->deleted_at == null)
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
                                                    @if($bank->deleted_at == null && $bank->created_by == $user_id)
                                                        @can('Update Bank')
                                                            <button id="editBank" type="button" class="btn btn-primary waves-effect waves-light" onclick="bankEditFunction('{{$bank->bank_id}}')" data-bs-toggle="modal" data-bs-target="#edit-bank-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp; 
                                                        @endcan
                                                        @can('Delete Bank')
                                                            <button type="button" onclick="bankBlockFunction('{{$bank->bank_id}}')" id='bankID' class="btn btn-danger waves-effect waves-light" title="Block Bank" title="Edit Bank"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @if($bank->created_by == $user_id)
                                                            @can('Delete Bank')
                                                                <button type="button" onclick="bankUnBlockFunction('{{$bank->bank_id}}')" id='bankID' class="btn btn-success waves-effect waves-light" title="UnBlock Bank"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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
        <div class="modal fade" id="upload-bank-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Bank</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="bankForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <div class="error" id="bankBackErr" style="color:red;"></div>
                                <label for="name" class="form-label">Upload Bank<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="bank" >
                                <div class="error" id="bankErr" style="color:red;"></div> 
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadBankSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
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
         <div class="modal fade" id="bank-model-name" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Bank Details</h4>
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
                                    <label for="bank_name" class="form-label">Bank Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="bank_name" class="form-control" id="bankName"  placeholder="Enter Bank Name">
                                    <div class="error" id="bankNameErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="abraviation" class="form-label">Abbreviation<strong style="color:red;">*</strong></label>
                                    <input type="text" name="abraviation" class="form-control" id="bankAbraviation"  placeholder="Enter Abaviation">
                                    <div class="error" id="bankAbraviationErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="bank_email" class="form-label">Email <strong style="color:red;">*</strong></label>
                                    <input type="text" name="bank_email" class="form-control" id="bankEmail"  placeholder="Enter Email">
                                    <div class="error" id="bankEmailErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                <label for="bank_email" class="form-label">Phone No<strong style="color:red;">*</strong></label>
                                    <input type="text" name="bank_email" class="form-control" id="bankPhoneNo"  placeholder="Enter Phone No">
                                    <div class="error" id="bankPhoneNoErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                <label for="selectDistrictId" class="form-label">Select District<strong style="color:red;">*</strong></label>
                                <select id="selectDistrictId" name="selectDistrictId" class="form-control select2" data-toggle="select2" data-width="100%">

                                </select>                                    
                                <div class="error" id="selectDistrictIdErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="bankAddress" class="form-label">Select Address <strong style="color:red;"></strong></label>
                                    <select id="bankAddress" name="bankAddress" class="form-control select2" data-toggle="select2" data-width="100%">

                                    </select>
                                    <div class="error" id="bankAddressErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Bank Parent <strong style="color:red;"></strong></label>
                                    <select id="selectparentName" name="selectparentName" class="form-control select2" data-toggle="select2" data-width="100%">

                                    </select>
                                    <div class="error" id="parentNameErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="bankSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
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

            // View all District and display in form
            $(document).on('click','#addBank',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let userId = $(this).val(); 

                $.ajax({
                    url: "/getDistrict",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select id=\"selectDistrictId\" name=\"selectDistrictId\"  class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select District</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['district_id'] +"\">"+ response[prop]['lable'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectDistrictId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all read only details and display in form
            $(document).on('change','#selectDistrictId',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content'); 
                var locationId =$(this).val();
                var url= "{{ route('getShehias',':id') }}";
                urls = url.replace(':id',locationId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        console.log(response);
                        var temp = '';
                        temp +="<select id=\"bankAddress\" name=\"bankAddress\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Address</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['location_id']+"\">"+ response[prop]['lable'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#bankAddress").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            //Upload Bank validation
            $(document).on('click', '#uploadBankSubmit', function(e){
                e.preventDefault();

                var bank = document.getElementById("bank").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                bankExcel = bank.substring(bank.lastIndexOf('.'));
                if(bank == "")
                {
                    printError("bankBackErr", "");
                    printError("bankErr", "Please Upload Bank File *");
                    flag = false;
                }
                else if(regex.indexOf(bankExcel) < 0)
                {
                    printError("bankBackErr", "");
                    printError("bankErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#bankForm')[0]);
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
                                $('#upload-bank-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Bank Saved Succefully !.",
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
                                        text: "Some Bank Name Already Exist, Check Uploaded Excel File Data",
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

            $(document).on('click', '#bankName', function(e){
                printError("bankNameErr", "");
            });
            $(document).on('click', '#bankAbraviation', function(e){
                printError("bankAbraviationErr", "");
                printError("backendErr", "");
            });
            $(document).on('click', '#bankEmail', function(e){
                printError("bankEmailErr", "");
            });
            $(document).on('click', '#bankPhoneNo', function(e){
                printError("bankPhoneNoErr", "");
            });
            $(document).on('click', '#bankAddress', function(e){
                printError("bankAddressErr", "");
            });
            $(document).on('change', '#selectDistrictId', function(e){
                printError("selectDistrictIdErr", "");
            });
            $(document).on('change', '#selectparentName', function(e){
                printError("selectparentNameErr", "");
            });

            // Bank validation and save
            $(document).on('click', '#bankSubmit', function(e){
                e.preventDefault();
                var bankName = document.getElementById("bankName").value;
                var bankAbraviation = document.getElementById("bankAbraviation").value;
                var bankEmail = document.getElementById("bankEmail").value;
                var bankPhoneNo = document.getElementById("bankPhoneNo").value;
                var bankAddress = document.getElementById("bankAddress").value;
                var selectparentName = document.getElementById("selectparentName").value;
                var selectDistrictId = document.getElementById("selectDistrictId").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regexwebsite =  /^(\w+[\-\.])*\w(\w+\.)+[A-Za-z]+$/;
                var regex  = /^[a-zA-Z'’-]+(?: [a-zA-Z'’-]+)*$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(bankName == "")
                {
                    printError("bankNameErr", "Please Enter Bank Name *");
                    flag1 = false;
                }
                else if(regex.test(bankName) === false)
                {
                    printError("bankNameErr", "Bank Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(bankAbraviation == "")
                {
                    printError("bankAbraviationErr", "Please Enter Bank Abraviation *");
                    flag2 = false;
                }
                // else if(regex.test(bankAbraviation) === false)
                // {
                //     printError("bankAbraviationErr", "Bank Abraviation Does not Contain Number *");
                //     flag2 = false;
                // }
                else if(bankEmail == "")
                {
                    printError("bankEmailErr", "Please Enter Email Address *");
                    flag4 = false;
                }
                else if(regexemail.test(bankEmail) === false)
                {
                    printError("bankEmailErr", "Invalid Email *");
                    flag4 = false;
                }
                else if(bankPhoneNo == "")
                {
                    printError("bankPhoneNoErr", "Please Enter Phone No *");
                    flag3= false;
                }
                else if(regexPhone.test(bankPhoneNo) === false && regexPhone1.test(bankPhoneNo) === false) {
                    printError("bankPhoneNoErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag3= false;
                }
                else if(selectDistrictId == "")
                {
                    printError("selectDistrictIdErr", "Please Select District *");
                    flag5 = false;
                }
                else if(bankAddress == "")
                {
                    printError("bankAddressErr", "Please Select Address *");
                    flag6 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        url: "{{ route('insert-bank') }}",
                        type: "POST",
                        dataType: "json",
                        data: {bankName:bankName,bankAbraviation:bankAbraviation,bankEmail:bankEmail,bankPhoneNo:bankPhoneNo,bankAddress:bankAddress,selectparentName:selectparentName,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#bank-model-name').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Bank Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#bank-model-name').modal('hide');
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

            // Edit Bank validation and save
            function bankEditFunction(bankId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                var url = "{{ route('edit-bank', ':id') }}";
                var urls = url.replace(':id', bankId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function (response) {
                        var temp = '';

                        if (response[2]['statusCode'] === 200) {
                            temp += "<div class=\"modal-body\">";
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                            temp += "<strong>Make Sure All Information Are Correct Before Submitting The Form<strong>";
                            temp += "</div>";
                            temp += "</div><hr>";

                            // Input fields for bank details
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<input type="hidden" name="bank_id" id="editBankId" value="${response[0][0]['bank_id']}">`;
                            temp += `<label for="organization_name" class="form-label">Organization Name <strong style="color:red;">*</strong></label>`;
                            temp += `<input type="text" name="bank_name" class="form-control" id="editbankName" placeholder="Enter Bank Name" value="${response[0][0]['bank_name']}">`;
                            temp += `<div class="error" id="editbankNameErr" style="color:red;"></div>`;
                            temp += `<div class="error" id="editbackendErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<label for="abraviation" class="form-label">Organization Abbreviation <strong style="color:red;">*</strong></label>`;
                            temp += `<input type="text" name="abraviation" class="form-control" id="editbankAbraviation" placeholder="Enter Organization Abbreviation" value="${response[0][0]['abraviation']}">`;
                            temp += `<div class="error" id="editbankAbraviationErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";
                            temp += "</div>";

                            // Additional fields
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<label for="bank_email" class="form-label">Email <strong style="color:red;">*</strong></label>`;
                            temp += `<input type="text" name="bank_email" class="form-control" id="editbankEmail" placeholder="Enter Email" value="${response[0][0]['bank_email']}">`;
                            temp += `<div class="error" id="editbankEmailErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";

                            temp += "<div class=\"col-6\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<label for="bank_phone_no" class="form-label">Phone No <strong style="color:red;">*</strong></label>`;
                            temp += `<input type="text" name="bank_phone_no" class="form-control" id="editbankPhoneNo" placeholder="Enter Phone No" value="${response[0][0]['bank_phone_no']}">`;
                            temp += `<div class="error" id="editbankPhoneNoErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";
                            temp += "</div>";

                            // Select Parent
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-12\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<label for="editSelectDistrictId" class="form-label">Select District <strong style="color:red;"></strong></label>`;
                            temp += `<select id="editSelectDistrictId" class="form-control select2" data-toggle="select2" data-width="100%">`;
                            temp += `<option value="" selected disabled>Select District</option>`;
                            $.each(response[3], function (prop, value) {
                                if (response[0][0]['location_id'] !== value['location_id']) {
                                    temp += `<option value="${value['district_id']}">${value['lable']}</option>`;
                                }
                            });
                            temp += "</select>";
                            temp += `<div class="error" id="editSelectDistrictIdErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";
                            temp += "</div>";

                            // Select Parent
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-12\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<label for="editbankAddress" class="form-label">Select Address <strong style="color:red;"></strong></label>`;
                            temp += `<select id="editbankAddress" class="form-control select2" data-toggle="select2" data-width="100%">`;
                            temp += `<option value="${response[0][0]['location_id']}">${response[0][0]['lable']}</option>`;
                            $.each(response[4], function (prop, value) {
                                if (response[0][0]['location_id'] !== value['location_id']) {
                                    temp += `<option value="${value['location_id']}">${value['lable']}</option>`;
                                }
                            });
                            temp += "</select>";
                            temp += `<div class="error" id="editbankAddressErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";
                            temp += "</div>";

                            // Select Parent
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-12\">";
                            temp += "<div class=\"mb-3\">";
                            temp += `<label for="name" class="form-label">Select Parent <strong style="color:red;"></strong></label>`;
                            temp += `<select id="editselectparentName" class="form-control select2" data-toggle="select2" data-width="100%">`;
                            temp += `<option value="" selected disabled>Select Parent</option>`;
                            $.each(response[1], function (prop, value) {
                                if (response[0][0]['bank_id'] !== value['bank_id']) {
                                    temp += `<option value="${value['bank_id']}">${value['bank_name']}</option>`;
                                }
                            });
                            temp += "</select>";
                            temp += `<div class="error" id="editparentNameErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";
                            temp += "</div>";

                            // Buttons
                            temp += "<div class=\"text-end\">";
                            temp += `<button type="button" id=\"closedModal\" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;`;
                            temp += `<button class="ladda-button btn btn-success btn-md" id="editbankSubmit" type="submit" dir="ltr" data-style="expand-left"><i class="fa fa-check-circle"></i> Save Data</button>`;
                            temp += "</div>";
                            temp += "</div>";
                        }

                        $("div#bindModatData").html(temp);
                        $(".select2").select2({
                            minimumResultsForSearch: 0,
                            dropdownParent: $('#edit-bank-modal') // replace with your modal ID
                        });
                    },
                    error: function (response) {
                        console.error('Error:', response);
                    }
                });
            }

            // View all read only details and display in form
            $(document).on('change','#editSelectDistrictId',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content'); 
                var locationId =$(this).val();
                var url= "{{ route('getShehias',':id') }}";
                urls = url.replace(':id',locationId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        console.log(response);
                        var temp = '';
                        temp +="<select id=\"bankAddress\" name=\"bankAddress\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Address</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['location_id']+"\">"+ response[prop]['lable'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#editbankAddress").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#editbankName', function(e){
                printError("editbankNameErr", "");
            });
            $(document).on('click', '#editbankAbraviation', function(e){
                printError("editbankAbraviationErr", "");
            });
            $(document).on('click', '#editbankEmail', function(e){
                printError("editbankEmailErr", "");
            });
            $(document).on('click', '#editbankPhoneNo', function(e){
                printError("editbankPhoneNoErr", "");
            });
            $(document).on('change', '#editSelectDistrictId', function(e){
                printError("editSelectDistrictIdErr", "");
            });
            $(document).on('change', '#editbankAddress', function(e){
                printError("editbankAddressErr", "");
            });
            $(document).on('click', '#editselectparentName', function(e){
                printError("editselectparentNameErr", "");
            });

             // Bank validation and save
             $(document).on('click', '#editbankSubmit', function(e){
                e.preventDefault();
                
                var bankId = document.getElementById("editBankId").value;
                var bankName = document.getElementById("editbankName").value;
                var bankAbraviation = document.getElementById("editbankAbraviation").value;
                var bankEmail = document.getElementById("editbankEmail").value;
                var bankPhoneNo = document.getElementById("editbankPhoneNo").value;
                var bankAddress = document.getElementById("editbankAddress").value;
                var editSelectDistrictId = document.getElementById("editSelectDistrictId").value;
                var selectparentName = document.getElementById("editselectparentName").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regexwebsite =  /^(\w+[\-\.])*\w(\w+\.)+[A-Za-z]+$/;
                var regex  = /^[a-zA-Z'’-]+(?: [a-zA-Z'’-]+)*$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(bankName == "")
                {
                    printError("edibankNameErr", "Please Enter Bank Name *");
                    flag1 = false;
                }
                else if(regex.test(bankName) === false)
                {
                    printError("edibankNameErr", "Bank Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(bankAbraviation == "")
                {
                    printError("editbankAbraviationErr", "Please Enter Bank Abraviation *");
                    flag2 = false;
                }
                // else if(regex.test(bankAbraviation) === false)
                // {
                //     printError("edibankAbraviationErr", "Bank Abraviation Does not Contain Number *");
                //     flag2 = false;
                // }
                else if(bankEmail == "")
                {
                    printError("editbankEmailErr", "Please Enter Email Address *");
                    flag4 = false;
                }
                else if(regexemail.test(bankEmail) === false)
                {
                    printError("editbankEmailErr", "Invalid Email *");
                    flag4 = false;
                }
                else if(bankPhoneNo == "")
                {
                    printError("bankPhoneNoErr", "Please Enter Phone No *");
                    flag3= false;
                }
                else if(regexPhone.test(bankPhoneNo) === false && regexPhone1.test(bankPhoneNo) === false) {
                    printError("editbankPhoneNoErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag3= false;
                }
                else if(editSelectDistrictId == "")
                {
                    printError("editSelectDistrictIdErr", "Please Select District *");
                    flag5 = false;
                }
                else if(bankAddress == "")
                {
                    printError("editbankAddressErr", "Please Select Address *");
                    flag6 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    
                    var url= "{{ route('update-bank',':id') }}";
                    urls = url.replace(':id',bankId);

                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {bankId:bankId,bankName:bankName,bankAbraviation:bankAbraviation,bankEmail:bankEmail,bankPhoneNo:bankPhoneNo,bankAddress:bankAddress,selectparentName:selectparentName,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-bank-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Bank Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#edit-bank-modal').modal('hide');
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
                    return true;
                } else {
                    return false;
                }

            });

            // Bank block data
            function bankBlockFunction(bankID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-bank',':id') }}";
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
                                            text: "Bank Blocked Succefully !.",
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
            function bankUnBlockFunction(bankID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-bank',':id') }}";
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
                                            text: "Bank Activated Succefully !.",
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
