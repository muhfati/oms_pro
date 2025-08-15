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
                                <li class="breadcrumb-item active">Vendor</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Vendor</h4>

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
                            <strong>Vendor : </strong>Vendor Management.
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
                                    <h3 class="header-title mb-4">Manage Vendor</h3>
                                </div>
                                @if(auth()->user()->can('Create Vendor') || auth()->user()->can('Create Asset Type'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <a href="{{asset('uploads/template/vendor.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Download Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#vendor-modal">
                                                <i class='fa fa-upload'></i>Upload Vendor
                                            </button>
                                            &nbsp;&nbsp;
                                            <button type="button" id="addVendor" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#vendor-name">
                                                <i class="mdi mdi-plus-circle"></i> Add Vendor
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
                                        <th>Vendor Name</th>
                                        <th>Vendor Email</th>
                                        <th>Phone Number</th>
                                        <th>Address</th>
                                        <th>Organization Name</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($vendors as $vendor)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$vendor->vendor_name}}</td>
                                                <td>{{$vendor->email}}</td>
                                                <td>{{$vendor->phone_number}}</td>
                                                <td>{{$vendor->location_name}}</td>
                                                <td>{{$vendor->organization_name}}</td>
                                                <td>{{$vendor->first_name}}&nbsp;{{$vendor->last_name}}</td>
                                                <td>
                                                    @if($vendor->deleted_at == null)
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
                                                    @if($vendor->deleted_at == null)
                                                        @can('Update Fund Source')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" onclick="vendorEditFunction('{{$vendor->vendor_id}}')" data-bs-toggle="modal" data-bs-target="#edit-vendor-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Fund Source')
                                                            <button type="button" onclick="vendorBlockFunction('{{$vendor->vendor_id}}')" id='VendorId' class="btn btn-danger waves-effect waves-light" title="Block Vendor" title="Edit Employment Type"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @can('Delete Fund Source')
                                                            <button type="button" onclick="VendorUnBlockFunction('{{$vendor->vendor_id}}')" id='VendorId' class="btn btn-success waves-effect waves-light" title="UnBlock Vendor"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

        <!--start Vendor detail Modal -->
        <div class="modal fade" id="vendor-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Vendor</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="vendorUploadForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Vendor<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="uploadVendor" >
                                <div class="error" id="uploadVendorErr" style="color:red;"></div>
                                <div class="error" id="backendError" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="vendorUploadSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!--end Vendor detail Modal -->

         <!-- start Vendor modal form -->
         <div class="modal fade" id="vendor-name" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Vendor Details</h4>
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
                                    <label for="vendor_name" class="form-label">Vendor Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="vendor_name" class="form-control" id="vendorName"  placeholder="Enter Vendor Name">
                                    <div class="error" id="vendorNameErr" style="color:red;"></div>
                                    <div class="error" id="backEndError" style="color:red;"></div>
                                    
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Vendor Email<strong style="color:red;">*</strong></label>
                                    <input type="text" name="email" class="form-control" id="vendorEmail"  placeholder="Enter Vendor Email">
                                    <div class="error" id="vendorEmailErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="phone_number" class="form-label">Vendor Phone <strong style="color:red;">*</strong></label>
                                    <input type="text" name="phone_number" class="form-control" id="vendorPhoneNumber"  placeholder="Enter Vendor Phone">
                                    <div class="error" id="vendorPhoneNumberErr" style="color:red;"></div>
                                    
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
                                    <label for="vendorAddress" class="form-label">Select Address <strong style="color:red;"></strong></label>
                                    <select id="vendorAddress" name="vendorAddress" class="form-control select2" data-toggle="select2" data-width="100%">

                                    </select>
                                    <div class="error" id="vendorAddressErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="vendorSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit Vendor modal -->
        <div class="modal fade" id="edit-vendor-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Vendor</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit Vendor modal -->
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
            $(document).on('click','#addVendor',function(){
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
                                    temp +="<option value=\""+response[prop]['district_id']+"\">"+ response[prop]['lable'] +"</option>";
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
                        temp +="<select id=\"vendorAddress\" name=\"vendorAddress\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Address</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['location_id']+"\">"+ response[prop]['lable'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#vendorAddress").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#fundSourcesubmit', function(e){
                printError("backEndError", "");
                printError("fundSourceErr", "");
            });

            //Upload Vendor validation
            $(document).on('click', '#vendorUploadSubmit', function(e){
                e.preventDefault();

                var uploadVendor = document.getElementById("uploadVendor").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                uploadVendorExcel = uploadVendor.substring(uploadVendor.lastIndexOf('.'));
                if(uploadVendor == "")
                {
                    printError("uploadVendorErr", "Please Vendor File *");
                    flag = false;
                }
                else if(regex.indexOf(uploadVendorExcel) < 0)
                {
                    
                    printError("uploadVendorErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#vendorUploadForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-vendor') }}",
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
                                        text: "Vendor Saved Succefully !.",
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
                                    temp+="Internal Server Error, Some Vendor Already Exist, Check Uploaded Excel File Data";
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

            $(document).on('click', '#vendorName', function(e){
                printError("vendorNameErr", "");
            });
            $(document).on('click', '#vendorEmail', function(e){
                printError("vendorEmailErr", "");
            });
            $(document).on('change', '#vendorAddress', function(e){
                printError("vendorAddressErr", "");
            });
            $(document).on('change', '#vendorPhoneNumber', function(e){
                printError("vendorPhoneNumberErr", "");
            });
            $(document).on('change', '#selectDistrictId', function(e){
                printError("selectDistrictIdErr", "");
            });

            // Vendor details validation
            $(document).on('click', '#vendorSubmit', function(e){
                e.preventDefault();

                var vendorName = document.getElementById("vendorName").value;
                var vendorEmail = document.getElementById("vendorEmail").value;
                var vendorPhoneNumber = document.getElementById("vendorPhoneNumber").value;
                var vendorAddress = document.getElementById("vendorAddress").value;
                var selectDistrictId = document.getElementById("selectDistrictId").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(vendorName == "")
                {
                    printError("vendorNameErr", "Please Enter Vendor Name *");
                    flag1 = false;
                }
                else if(regex.test(vendorName) === false)
                {
                    printError("vendorNameErr", "Vendor Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(vendorEmail == "")
                {
                    alert("email validation");
                    printError("vendorEmailErr", "Please Enter Vendor Email *");
                    flag2 = false;
                }
                else if(regexemail.test(vendorEmail) === false && regexemail.test(vendorEmail) === false)
                {
                    printError("vendorEmailErr", "Invalid Email *");
                    flag2 = false;
                }
                else if(vendorPhoneNumber == "")
                {
                    printError("vendorPhoneNumberErr", "Please Enter Phone No *");
                    flag3= false;
                }
                else if(regexPhone.test(vendorPhoneNumber) === false && regexPhone1.test(vendorPhoneNumber) === false) {
                    printError("vendorPhoneNumberErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag3= false;
                }
                else if(selectDistrictId == "")
                {
                    printError("selectDistrictIdErr", "Please Select District *");
                        flag4 = false;
                }
                else if(vendorAddress == "")
                {
                    printError("vendorAddressErr", "Please Select Address *");
                        flag5 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');

                    $.ajax({
                        url: "{{ route('insert-vendor') }}",
                        type: "POST",
                        dataType: "json",
                        data: {vendorName:vendorName,vendorEmail:vendorEmail,vendorPhoneNumber:vendorPhoneNumber,vendorAddress:vendorAddress,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#vendor-name').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Vendor Saved Successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#vendor-name').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Some thing went wrong",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            window.location.href='{{ route("activityItem") }}';
                                        }
                                });
                            }
                            else if(response['statusCode'] === 400)
                            {
                                $('#vendor-name').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Vendor Name Already Exist",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            window.location.href='{{ route("activityItem") }}';
                                        }
                                });
                            }
                            else
                            {
                                $('#vendor-name').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "You are not authorized",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            window.location.href='{{ route("activityItem") }}';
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

            //Vendor edit data
            function vendorEditFunction(vendorID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let organization_id = null;
                var url= "{{ route('edit-vendor',':id') }}";
                urls = url.replace(':id',vendorID);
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
                                            temp +="<input type=\"hidden\" name=\"vendor_id\" id=\"editVendorId\" value=\""+response[0][0]['vendor_id']+"\">";
                                            temp +="<label for=\"vendor_name\" class=\"form-label\">Vendor Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"vendor_name\" class=\"form-control\" id=\"editVendorName\"  placeholder=\"Enter Vendor Name\" value=\""+response[0][0]['vendor_name']+"\">";
                                            temp +="<div class=\"error\" id=\"editfundSourceNameErr\" style=\"color:red;\"></div>";
                                            temp +="<div class=\"error\" id=\"backendError\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"email\" class=\"form-label\">Fund Source Email <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"email\" class=\"form-control\" id=\"editVendorEmail\"  placeholder=\"Enter Email\" value=\""+response[0][0]['email']+"\">";
                                            temp +="<div class=\"error\" id=\"editVendorEmailErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";

                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"phone_number\" class=\"form-label\">Vendor Phone No <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"phone_number\" class=\"form-control\" id=\"editVendorPhoneNumber\"  placeholder=\"Enter Vendor Phone No\" value=\""+response[0][0]['phone_number']+"\">";
                                            temp +="<div class=\"error\" id=\"editVendorPhoneNumberErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";

                                // Select Parent
                                temp += "<div class=\"row\">";
                                temp += "<div class=\"col-12\">";
                                temp += "<div class=\"mb-3\">";
                                temp += `<label for="editSelectDistrictId" class="form-label">Select District <strong style="color:red;"></strong></label>`;
                                temp += `<select id="editSelectDistrictId" class="form-control select2" data-toggle="select2" data-width="100%">`;
                                temp += `<option value="" selected disabled>Select District</option>`;
                                $.each(response[2], function (prop, value) {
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
                                temp += `<label for="editVendorAddress" class="form-label">Select Address <strong style="color:red;"></strong></label>`;
                                temp += `<select id="editVendorAddress" class="form-control select2" data-toggle="select2" data-width="100%">`;
                                temp += `<option value="${response[0][0]['location_id']}">${response[0][0]['lable']}</option>`;
                                $.each(response[3], function (prop, value) {
                                    if (response[0][0]['location_id'] !== value['location_id']) {
                                        temp += `<option value="${value['location_id']}">${value['lable']}</option>`;
                                    }
                                });
                                temp += "</select>";
                                temp += `<div class="error" id="editVendorAddressErr" style="color:red;"></div>`;
                                temp += "</div>";
                                temp += "</div>";
                                temp += "</div>";

                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editVendorSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                        $(".select2").select2({
                            minimumResultsForSearch: 0,
                            dropdownParent: $('#edit-vendor-modal') // replace with your modal ID
                        });
                    },
                    error: function (response){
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
                        $("select#editVendorAddress").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#editVendorName', function(e){
                printError("editVendorNameErr", "");
            });
            $(document).on('click', '#editVendorEmail', function(e){
                printError("editVendorEmailErr", "");
            });
            $(document).on('click', '#editVendorPhoneNumber', function(e){
                printError("editVendorPhoneNumberErr", "");
            });
            $(document).on('change', '#editSelectDistrictId', function(e){
                printError("editSelectDistrictIdErr", "");
            });
            $(document).on('change', '#editVendorAddress', function(e){
                printError("editVendorAddressErr", "");
            });

            //Update Vendor validation
            $(document).on('click', '#editVendorSubmit', function(e){
                e.preventDefault();
                var vendorId = document.getElementById("editVendorId").value;
                var vendorName = document.getElementById("editVendorName").value;
                var vendorEmail = document.getElementById("editVendorEmail").value;
                var vendorPhoneNumber = document.getElementById("editVendorPhoneNumber").value;
                var vendorAddress = document.getElementById("editVendorAddress").value;

                let flag1 = flag2 = flag3 = flag4 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(vendorName == "")
                {
                    printError("editVendorNameErr", "Please Enter Vendor Name *");
                    flag1 = false;
                }
                else if(regex.test(vendorName) === false)
                {
                    printError("editVendorNameErr", "Vendor Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(vendorEmail == "")
                {
                    alert("email validation");
                    printError("editVendorEmailErr", "Please Enter Vendor Email *");
                    flag2 = false;
                }
                else if(regexemail.test(vendorEmail) === false && regexemail.test(vendorEmail) === false)
                {
                    printError("editVendorEmailErr", "Invalid Email *");
                    flag2 = false;
                }
                else if(vendorPhoneNumber == "")
                {
                    printError("editVendorPhoneNumberErr", "Please Enter Phone No *");
                    flag3= false;
                }
                else if(regexPhone.test(vendorPhoneNumber) === false && regexPhone1.test(vendorPhoneNumber) === false) {
                    printError("editVendorPhoneNumberErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag3= false;
                }
                else if(vendorAddress == "")
                {
                    printError("editVendorAddressErr", "Please Select Address *");
                        flag4 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');

                    var url= "{{ route('update-vendor',':id') }}";
                    urls = url.replace(':id',vendorId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {vendorId:vendorId,vendorName:vendorName,vendorEmail:vendorEmail,vendorPhoneNumber:vendorPhoneNumber,vendorAddress:vendorAddress,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-vendor-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Vendor Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#edit-vendor-modal').modal('hide');
                                swal({
                                title: "Error!",
                                text: "Inertnal Server Error, Some thing went wrong",
                                type: "success"
                                },function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                }); 
                            }
                            else
                            { 
                                $('#edit-vendor-modal').modal('hide');
                                swal({
                                title: "Unauthorized!",
                                text: "You are not authorized",
                                type: "success"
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

            // Vendor block data
            function vendorBlockFunction(vendorID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-vendor',':id') }}";
                url = url.replace(':id',vendorID);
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
                                data:{vendorID : vendorID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Vendor Blocked Succefully !.",
                                            type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                               location.reload();
                                            }
                                        });
                                    
                                    }else{
                                        swal({
                                        title: "Unauthorized!",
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

            // Vendor unblock data
            function VendorUnBlockFunction(vendorID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-vendor',':id') }}";
                urls = url.replace(':id',vendorID);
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
                                data:{vendorID : vendorID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Vendor Activated Succefully !.",
                                            type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                               location.reload();
                                            }
                                        });

                                    }else if(response['statusCode'] === 500){
                                        swal({
                                        title: "Error !",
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
                                        title: "Unauthorized !",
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
