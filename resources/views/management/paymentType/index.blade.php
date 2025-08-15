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
                                <li class="breadcrumb-item active">Payment Types</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Payment Type</h4>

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
                            <strong>Payment Type :</strong> Payment Type Management.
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
                                    <h3 class="header-title mb-4">Manage Payment Type</h3>
                                </div>
                                @if(auth()->user()->hasRole('ROLE ADMIN'))
                                    @if(auth()->user()->can('Create Payment Type'))
                                        <div class="col-sm-8">
                                            <div class="text-sm-end mt-2 mt-sm-0">
                                                <a href="{{asset('uploads/template/payment_type.xlsx')}}" class="text-muted fw-bold">
                                                    <i class='fa fa-download'></i> Download Template
                                                </a>
                                                &nbsp;&nbsp;
                                                <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#upload-payment-type-modal">
                                                    <i class='fa fa-upload'></i> Upload Payment Type
                                                </button>
                                                &nbsp;&nbsp;
                                                <button type="button" id="addPayment" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#payment-modal">
                                                    <i class="mdi mdi-plus-circle"></i> Add Payment Type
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
                                        <th>Payment Method Name</th>
                                        <th>Payment Method Code</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; $user_id = auth()->user()->id;?>
                                        @foreach($paymentTypes as $paymentType)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$paymentType->payment_type_name}}</td>
                                                <td>{{$paymentType->payment_type_code}}</td>
                                                <td>{{$paymentType->first_name}}&nbsp;{{$paymentType->last_name}}</td>
                                                <td>
                                                    @if($paymentType->deleted_at == null)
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
                                                    @if($paymentType->deleted_at == null && $paymentType->created_by == $user_id)
                                                        @can('Update Payment Type')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" onclick="paymentEditFunction('{{$paymentType->payment_type_id}}')" data-bs-toggle="modal" data-bs-target="#edit-payment-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Payment Type')
                                                            <button type="button" onclick="paymentTypeBlockFunction('{{$paymentType->payment_type_id}}')" id='paymentTypeId' class="btn btn-danger waves-effect waves-light" title="Block Payment Type" title="Edit Payment Type"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @if($paymentType->created_by == $user_id)
                                                            @can('Delete Payment Type')
                                                                <button type="button" onclick="paymentTypeUnBlockFunction('{{$paymentType->payment_type_id}}')" id='paymentTypeId' class="btn btn-success waves-effect waves-light" title="UnBlock Payment Type"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

        <!--start paymentType detail Modal -->
        <div class="modal fade" id="upload-payment-type-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Payment Type</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="paymentTypeForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <div class="error" id="paymentTypeBackErr" style="color:red;"></div>
                                <label for="name" class="form-label">Upload Payment Type<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="paymentType" >
                                <div class="error" id="paymentTypeErr" style="color:red;"></div>
                                
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="paymentTypeUploadSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!--end paymentType detail Modal -->

         <!-- start empoyer modal form -->
         <div class="modal fade" id="payment-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Payment Details</h4>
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
                                    <label for="payment_name" class="form-label">Payment Method Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="payment_name" class="form-control" id="paymentName"  placeholder="Enter Payment Name">
                                    <div class="error" id="paymentNameErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="payment_code" class="form-label">Payment Method Code <strong style="color:red;">*</strong></label>
                                    <input type="text" name="payment_code" class="form-control" id="paymentCode"  placeholder="Enter Payment Method Code">
                                    <div class="error" id="paymentCodeErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="paymentTypeSubmits" type="button" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit paymentType modal -->
        <div class="modal fade" id="edit-payment-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Payment Type</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit paymentType modal -->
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

            //Upload Payment Type validation
            $(document).on('click', '#paymentTypeUploadSubmit', function(e){
                e.preventDefault();

                var paymentType = document.getElementById("paymentType").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                paymentTypeExcel = paymentType.substring(paymentType.lastIndexOf('.'));
                if(paymentType == "")
                {
                    printError("paymentTypeBackErr", "");
                    printError("paymentTypeErr", "Please Upload Payment Type File *");
                    flag = false;
                }
                else if(regex.indexOf(paymentTypeExcel) < 0)
                {
                    printError("paymentTypeBackErr", "");
                    printError("paymentTypeErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }
                if(flag == true ) {
                    let  formData = new FormData($('#paymentTypeForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-paymentType') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#payment-type-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "payment Type Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['message'] == 'Internal Server Error')
                            {
                                $('#upload-payment-type-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Some payment Type Name Already Exist, Check Uploaded Excel File Data",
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
                                $('#upload-payment-type-modal').modal('hide');
                                swal({
                                        title: "UnAuthorized !",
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

            $(document).on('click', '#paymentName', function(e){
                printError("paymentNameErr", "");
            });
            $(document).on('click', '#paymentCode', function(e){
                printError("paymentCodeErr", "");
            });

            // Payment details validation
            $(document).on('click', '#paymentTypeSubmits', function(e){
                e.preventDefault();
                
                var paymentTypeName = document.getElementById("paymentName").value.trim();
                var paymentTypeCode = document.getElementById("paymentCode").value.trim();

                var flag1 = true, flag2 = true;

                var regex = /^[a-zA-Z\s']{5,55}$/; // Restricts numbers
                var regexCode = /^[a-zA-Z0-9'’-]+(?:\s[a-zA-Z0-9'’-]+)*$/;

                // Clear previous errors
                printError("paymentNameErr", "");
                printError("paymentCodeErr", "");

                if(paymentTypeName === "") {
                    printError("paymentNameErr", "Please enter a payment type name *");
                    flag1 = false;
                } else if(!regex.test(paymentTypeName)) {
                    printError("paymentNameErr", "Payment type name should contain only letters *");
                    flag1 = false;
                }

                if(paymentTypeCode === "") {
                    printError("paymentCodeErr", "Please enter a payment type code *");
                    flag2 = false;
                } else if(!regexCode.test(paymentTypeCode)) {
                    printError("paymentCodeErr", "Payment code contains invalid characters *");
                    flag2 = false;
                }

                if(flag1 && flag2) {
                    let _token = $('meta[name="csrf-token"]').attr('content');

                    $.ajax({
                        url: "{{ route('insert-paymentType') }}",
                        type: "POST",
                        dataType: "json",
                        data: { paymentTypeName, paymentTypeCode, _token },
                        success: function(response) {
                            console.log(response);
                            if(response.statusCode === 201) {
                                $('#payment-modal').modal('hide');
                                swal({
                                    title: "Good job!",
                                    text: "Payment Method Saved Successfully!",
                                    type: "success"
                                }, function(isConfirm) {
                                    if (isConfirm) {
                                        window.location.href = '{{ route("paymentType") }}';
                                    }
                                });
                            } else {
                                $('#payment-modal').modal('hide');
                                swal({
                                    title: "Unauthorized!",
                                    text: "You are not authorized",
                                    type: "error"
                                }, function(isConfirm) {
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response) {
                            console.error("Error:", response);
                        }
                    });
                }
            });

            //payment type edit data
            function paymentEditFunction(paymentTypeId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let organization_id = null;
                var url= "{{ route('edit-paymentType',':id') }}";
                urls = url.replace(':id',paymentTypeId);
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
                                            temp +="<input type=\"hidden\" name=\"payment_type_id\" id=\"editpaymentTypeId\" value=\""+response[0][0]['payment_type_id'] +"\">";
                                            temp +="<label for=\"payment_type_name\" class=\"form-label\">payment Type Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"payment_type_name\" class=\"form-control\" id=\"editPaymentTypeName\"  placeholder=\"Enter payment Type Name\" value=\""+response[0][0]['payment_type_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editPaymentTypeNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"payment_type_code\" class=\"form-label\">payment Method Code <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"payment_type_code\" class=\"form-control\" id=\"editPaymentTypeCode\"  placeholder=\"Enter Payment Method Code\" value=\""+response[0][0]['payment_type_code'] +"\">";
                                            temp +="<div class=\"error\" id=\"editPaymentTypeCodeErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id="closedModal" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editpaymentTypeSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                    },
                    error: function (response){
                    }
                });

            }

            //Update payment Type validation
            $(document).on('click', '#editpaymentTypeSubmit', function(e){
                e.preventDefault();
                var paymentTypeId = document.getElementById("editpaymentTypeId").value;
                var editPaymentTypeName = document.getElementById("editPaymentTypeName").value;
                var editPaymentTypeCode = document.getElementById("editPaymentTypeCode").value;

                flag1 = true;
                flag1 = true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(editPaymentTypeName == "")
                {
                    printError("editPaymentTypeNameErr", "Please Enter Payment Method Name *");
                    flag1 = false;
                }
                else if(regex.test(editPaymentTypeName) === false)
                {
                    printError("editPaymentTypeNameErr", "Payment Method Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(editPaymentTypeCode == "")
                {
                    printError("editPaymentTypeCodeErr", "Please Enter Payment Method Code *");
                    flag1 = false;
                }
                // else if(regexCode.test(editPaymentTypeCode) === false)
                // {
                //     printError("editPaymentTypeCodeErr", "Payment Method Code Does not Contain Number *");
                //     flag1 = false;
                // }

                if(flag1 == true ) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    
                    var url= "{{ route('update-paymentType',':id') }}";
                    urls = url.replace(':id',paymentTypeId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {paymentTypeId:paymentTypeId,editPaymentTypeName:editPaymentTypeName,editPaymentTypeCode:editPaymentTypeCode,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-payment-type-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Payment Method Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#edit-payment-type-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server errr, some data Already Exist",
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

            // payment Type block data
            function paymentTypeBlockFunction(paymentTypeID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-paymentType',':id') }}";
                url = url.replace(':id',paymentTypeID);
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
                                data:{paymentTypeID : paymentTypeID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Payment Method Blocked Succefully !.",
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

            // payment Type unblock data
            function paymentTypeUnBlockFunction(paymentTypeID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-paymentType',':id') }}";
                urls = url.replace(':id',paymentTypeID);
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
                                data:{paymentTypeID : paymentTypeID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Payment Method Activated Succefully !.",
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
