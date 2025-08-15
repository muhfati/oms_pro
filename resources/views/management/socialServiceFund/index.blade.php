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
                                <li class="breadcrumb-item active">Social Service Fund</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Social Service Fund</h4>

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
                            <strong>Social Service Fund: </strong> Social Service Fund Management.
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
                                    <h3 class="header-title mb-4">Manage Social Service Fund</h3>
                                </div>
                                @if(auth()->user()->can('Create Social Service Fund'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <a href="{{asset('uploads/template/fund_source.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Download Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#fund-source-modal">
                                                <i class='fa fa-upload'></i> Upload Social Service Fund
                                            </button>
                                            &nbsp;&nbsp;
                                            <button type="button" id="addsocialServiceFund" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#fund-source-name">
                                                <i class="mdi mdi-plus-circle"></i> Add Social Service Fund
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
                                        <th>Social Service Name</th>
                                        <th>Social Service Code</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1;  $user_id = auth()->user()->id;?>
                                        @foreach($socialServiceFunds as $socialServiceFund)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$socialServiceFund->ssf_name}}</td>
                                                <td>{{$socialServiceFund->ssf_code}}</td>
                                                <td>{{$socialServiceFund->first_name}}&nbsp;{{$socialServiceFund->last_name}}</td>
                                                <td>
                                                    @if($socialServiceFund->deleted_at == null)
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
                                                    @if($socialServiceFund->deleted_at == null && $socialServiceFund->created_by == $user_id)
                                                        @can('Update Social Service Fund')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" onclick="socialServiceFundEditFunction('{{$socialServiceFund->ssf_id}}')" data-bs-toggle="modal" data-bs-target="#edit-fund-source-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Social Service Fund')
                                                            <button type="button" onclick="socialServiceFundBlockFunction('{{$socialServiceFund->ssf_id}}')" id='socialServiceFundId' class="btn btn-danger waves-effect waves-light" title="Block Social Service Fund" title="Edit  Social Service Fund"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @if($socialServiceFund->created_by == $user_id)
                                                            @can('Delete Social Service Fund')
                                                                <button type="button" onclick="socialServiceFundUnBlockFunction('{{$socialServiceFund->ssf_id}}')" id='socialServiceFundId' class="btn btn-success waves-effect waves-light" title="UnBlock  Social Service Fund"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

        <!--start socialServiceFund detail Modal -->
        <div class="modal fade" id="fund-source-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Social Service Fund</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="socialServiceFundForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Social Service Fund<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="socialServiceFund" >
                                <div class="error" id="socialServiceFundErr" style="color:red;"></div>
                                <div class="error" id="backendError" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="socialServiceFundsubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

         <!-- start empoyer modal form -->
         <div class="modal fade" id="fund-source-name" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Social Service Fund Details</h4>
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
                                    <label for="ssf_name" class="form-label">Social Service Fund Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="ssf_name" class="form-control" id="socialServiceFundName"  placeholder="Enter Social Service Fund Name">
                                    <div class="error" id="socialServiceFundNameErr" style="color:red;"></div>
                                    <div class="error" id="backEndError" style="color:red;"></div>
                                    
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="ssf_code" class="form-label">Social Service Fund Code<strong style="color:red;">*</strong></label>
                                    <input type="text" name="ssf_code" class="form-control" id="socialServiceFundCode"  placeholder="Enter Social Service Fund Code">
                                    <div class="error" id="socialServiceFundCodeErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="socialServiceFundSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- start edit socialServiceFund modal -->
        <div class="modal fade" id="edit-fund-source-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Social Service Fund</h4>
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

            $(document).on('click', '#socialServiceFundSubmit', function(e){
                printError("backEndError", "");
                printError("socialServiceFundErr", "");
            });

            //Upload Social Service Fund validation
            $(document).on('click', '#updateSocialServiceFundSubmit', function(e){
                e.preventDefault();

                var socialServiceFund = document.getElementById("socialServiceFund").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                socialServiceFundExcel = socialServiceFund.substring(socialServiceFund.lastIndexOf('.'));
                if(socialServiceFund == "")
                {
                    printError("socialServiceFundErr", "Please Social Service Fund File *");
                    flag = false;
                }
                else if(regex.indexOf(socialServiceFundExcel) < 0)
                {
                    
                    printError("socialServiceFundErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#socialServiceFundForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-socialServiceFund') }}",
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
                                        text: "Social Service Fund Saved Succefully !.",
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
                                        text: "Internal Server Error, Some Social Service Fund Already Exist, Check Uploaded Excel File Data",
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

            $(document).on('click', '#socialServiceFundName', function(e){
                printError("socialServiceFundNameErr", "");
            });
            $(document).on('click', '#socialServiceFundCode', function(e){
                printError("socialServiceFundCodeErr", "");
            });

            // Social Service Fund details validation
            $(document).on('click', '#socialServiceFundSubmit', function(e){
                e.preventDefault();

                var socialServiceFundName = document.getElementById("socialServiceFundName").value;
                var socialServiceFundCode = document.getElementById("socialServiceFundCode").value;

                let flag1 = flag2 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(socialServiceFundName == "")
                {
                    printError("socialServiceFundNameErr", "Please Enter Social Service Fund Name *");
                    flag1 = false;
                }
                else if(regex.test(socialServiceFundName) === false)
                {
                    printError("socialServiceFundNameErr", "Social Service Fund Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(socialServiceFundCode == "")
                {
                    printError("socialServiceFundEmailErr", "Please Enter Social Service Fund Code *");
                    flag2 = false;
                }

                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');

                    $.ajax({
                        url: "{{ route('insert-socialServiceFund') }}",
                        type: "POST",
                        dataType: "json",
                        data: {socialServiceFundName:socialServiceFundName,socialServiceFundCode:socialServiceFundCode,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#fund-source-name').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Social Service Fund Saved Successfully !.",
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
                                        text: "Internal Server Error, Social Service Fund Name Already Exist",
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

            //Social Service Fund edit data
            function socialServiceFundEditFunction(socialServiceFundId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let organization_id = null;
                var url= "{{ route('edit-socialServiceFund',':id') }}";
                urls = url.replace(':id',socialServiceFundId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        console.log(response);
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
                                            temp +="<input type=\"hidden\" name=\"ssf_id\" id=\"editSocialServiceFundId\" value=\""+response[0][0]['ssf_id']+"\">";
                                            temp +="<label for=\"ssf_name\" class=\"form-label\"Social Service Fund Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"ssf_name\" class=\"form-control\" id=\"editSocialServiceFundName\"  placeholder=\"Enter Social Service Fund Name\" value=\""+response[0][0]['ssf_name']+"\">";
                                            temp +="<div class=\"error\" id=\"editSocialServiceFundNameErr\" style=\"color:red;\"></div>";
                                            temp +="<div class=\"error\" id=\"backendError\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"ssf_code\" class=\"form-label\">Social Service Fund Code <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"ssf_code\" class=\"form-control\" id=\"editSocialServiceFundCode\"  placeholder=\"Enter Social Service Fund Code\" value=\""+response[0][0]['ssf_code']+"\">";
                                            temp +="<div class=\"error\" id=\"editSocialServiceFundCodeErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editsocialServiceFundSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                    },
                    error: function (response){
                    }
                });

            }

            $(document).on('click', '#editSocialServiceFundName', function(e){
                printError("editSocialServiceFundNameErr", "");
            });
            $(document).on('click', '#editSocialServiceFundCode', function(e){
                printError("editSocialServiceFundCodeErr", "");
            });

            //Update Social Service Fund validation
            $(document).on('click', '#editsocialServiceFundSubmit', function(e){
                e.preventDefault();
                var socialServiceFundId = document.getElementById("editSocialServiceFundId").value;
                var socialServiceFundName = document.getElementById("editSocialServiceFundName").value;
                var socialServiceFundCode = document.getElementById("editSocialServiceFundCode").value;

                let flag1 = flag2 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(socialServiceFundName == "")
                {
                    printError("editsocialServiceFundNameErr", "Please Enter Social Service Fund Name *");
                    flag1 = false;
                }
                else if(regex.test(socialServiceFundName) === false)
                {
                    printError("editsocialServiceFundNameErr", "Social Service Fund Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(socialServiceFundCode == "")
                {
                    printError("editsocialServiceFundCoderr", "Please Enter Social Service Fund Email *");
                    flag2 = false;
                }

                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    var url= "{{ route('update-socialServiceFund',':id') }}";
                    urls = url.replace(':id',socialServiceFundId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {socialServiceFundId:socialServiceFundId,socialServiceFundName:socialServiceFundName,socialServiceFundCode:socialServiceFundCode,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-fund-source-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Social Service Fund Updated Succefully !.",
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

            // Social Service Fund Type block data
            function socialServiceFundBlockFunction(socialServiceFundID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-socialServiceFund',':id') }}";
                url = url.replace(':id',socialServiceFundID);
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
                                data:{socialServiceFundID : socialServiceFundID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Social Service Fund Blocked Succefully !.",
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

            // Social Service Fund Type unblock data
            function socialServiceFundUnBlockFunction(socialServiceFundID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-socialServiceFund',':id') }}";
                urls = url.replace(':id',socialServiceFundID);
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
                                data:{socialServiceFundID : socialServiceFundID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Social Service Fund Activated Succefully !.",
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
