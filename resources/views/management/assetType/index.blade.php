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
                                <li class="breadcrumb-item active">Asset Type</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Asset Type</h4>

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
                            <strong>Asset Type: </strong>Asset Type Management.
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
                                    <h3 class="header-title mb-4">Manage Asset Type</h3>
                                </div>
                                @if(auth()->user()->can('Create Asset Type'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <button type="button" id="addAssetType" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#asset-type-model">
                                                <i class="mdi mdi-plus-circle"></i> Add Asset Type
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
                                        <th>Code</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($assetTypes as $assetType)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$assetType->type_name}}</td>
                                                <td>{{$assetType->type_code}}</td>
                                                <td>{{$assetType->first_name}}&nbsp;{{$assetType->last_name}}</td>
                                                <td>
                                                    @if($assetType->deleted_at == null)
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
                                                    @if($assetType->deleted_at == null)
                                                        @can('Update Asset Type')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" onclick="assetTypeEditFunction('{{$assetType->asset_type_id}}')" data-bs-toggle="modal" data-bs-target="#edit-asset-type-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Asset Type')
                                                            <button type="button" onclick="assetTypeBlockFunction('{{$assetType->asset_type_id}}')" id='assetTypeId' class="btn btn-danger waves-effect waves-light" title="Block Asset Type" title="Edit Employment Type"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @can('Delete Asset Type')
                                                            <button type="button" onclick="assetTypeUnBlockFunction('{{$assetType->asset_type_id}}')" id='assetTypeId' class="btn btn-success waves-effect waves-light" title="UnBlock Employment Type"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

         <!-- start Asset type modal form -->
         <div class="modal fade" id="asset-type-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Asset Type</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                
                            </div>
                        </div><hr>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="asset_type_name" class="form-label">Asset Type Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="asset_type_name" class="form-control" id="assetTypeName"  placeholder="Enter Asset Type Name">
                                    <div class="error" id="assetTypeNameErr" style="color:red;"></div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="asset_type_code" class="form-label">Asset Type Code<strong style="color:red;">*</strong></label>
                                    <input type="text" name="asset_type_code" class="form-control" id="assetTypeCode"  placeholder="Enter Asset Type Code">
                                    <div class="error" id="assetTypeCodeErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-12'>
                                <div class="mb-3">
                                    <label for="selectAssetTypeParent" class="form-label">Select Parent<strong style="color:red;">*</strong></label>
                                    <select name="selectAssetTypeParent" id="selectAssetTypeParent" class="form-control select2" data-toggle="select2" data-width="100%">

                                    </select>
                                    <div class="error" id="selectAssetTypeParentErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="assetTypeSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit assetType modal -->
        <div class="modal fade" id="edit-asset-type-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Asset Type</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindEditassetType">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit assetType modal -->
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

            // View all Parent Asset type and display in form
            $(document).on('click','#addAssetType',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getAssetTypeParent",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Asset Type</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['asset_type_id']+"\">"+ response[prop]['type_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectAssetTypeParent").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#assetTypeName', function(e){
                printError("assetTypeNameErr", "");
            });
            $(document).on('click', '#assetTypeCode', function(e){
                printError("assetTypeCodeErr", "");
            });

            // Asset Type details validation
            $(document).on('click', '#assetTypeSubmit', function(e){
                e.preventDefault();

                var assetTypeName = document.getElementById("assetTypeName").value;
                var assetTypeCode = document.getElementById("assetTypeCode").value;

                let flag1 = flag2 = true;

                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(assetTypeName == "")
                {
                    printError("assetTypeNameErr", "Please Enter Asset Type Name *");
                    flag1 = false;
                }
                else if(regex.test(assetTypeName) === false)
                {
                    printError("assetTypeNameErr", "Asset Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(assetTypeCode == "")
                {
                    printError("assetTypeCodeErr", "Please Enter Asset Type Code *");
                    flag2 = false;
                }
                

                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');

                    $.ajax({
                        url: "{{ route('insert-assetType') }}",
                        type: "POST",
                        dataType: "json",
                        data: {assetTypeName:assetTypeName,assetTypeCode:assetTypeCode,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#asset-type-model').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Asset Type Saved Successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#asset-type-model').modal('hide');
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
                                $('#asset-type-model').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Asset Type Name Already Exist",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#asset-type-model').modal('hide');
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

            //Asset Type edit data
            function assetTypeEditFunction(assetTypeId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let organization_id = null;
                var url= "{{ route('edit-assetType',':id') }}";
                urls = url.replace(':id',assetTypeId);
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
                                    temp +="<div class=\"col-12\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<input type=\"hidden\" name=\"asset_type_id\" id=\"editassetTypeId\" value=\""+response[0][0]['asset_type_id'] +"\">";
                                            temp +="<label for=\"type_name\" class=\"form-label\">Asset Type Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"type_name\" class=\"form-control\" id=\"editassetTypeName\"  placeholder=\"Enter Asset Type Name\" value=\""+response[0][0]['type_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editassetTypeNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-12\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"type_code\" class=\"form-label\">Asset Type Code <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"type_code\" class=\"form-control\" id=\"editassetTypeCode\"  placeholder=\"Enter Asset Type Code\" value=\""+response[0][0]['type_code'] +"\">";
                                            temp +="<div class=\"error\" id=\"editassetTypeCodeErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editAssetTypeSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
        
                        $("div#bindEditassetType").html(temp);
                        
                    },
                    error: function (response){
                    }
                });
            }

            $(document).on('click', '#editassetTypeName', function(e){
                printError("editassetTypeNameErr", "");
            });
            $(document).on('click', '#editassetTypeCode', function(e){
                printError("editassetTypeCodeErr", "");
            });

            //Update Asset Type validation
            $(document).on('click', '#editAssetTypeSubmit', function(e){
                e.preventDefault();
                var assetTypeId = document.getElementById("editassetTypeId").value;
                var assetTypeName = document.getElementById("editassetTypeName").value;
                var assetTypeCode = document.getElementById("editassetTypeCode").value;

                let flag1 = flag2 = true;

                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(assetTypeName == "")
                {
                    printError("editassetTypeNameErr", "Please Enter Asset Type Name *");
                    flag1 = false;
                }
                else if(regex.test(assetTypeName) === false)
                {
                    printError("editassetTypeNameErr", "Asset Type Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(assetTypeCode == "")
                {
                    printError("editassetTypeCodeErr", "Please Enter Asset Type Email *");
                    flag2 = false;
                }

                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    var url= "{{ route('update-assetType',':id') }}";
                    urls = url.replace(':id',assetTypeId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {assetTypeId:assetTypeId,assetTypeName:assetTypeName,assetTypeCode:assetTypeCode,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-asset-type-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Asset Type Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#edit-asset-type-modal').modal('hide');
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
                                $('#edit-asset-type-modal').modal('hide');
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

            // Asset Type Type block data
            function assetTypeBlockFunction(assetTypeID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-assetType',':id') }}";
                url = url.replace(':id',assetTypeID);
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
                                data:{assetTypeID : assetTypeID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Asset Type Blocked Succefully !.",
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

            // Asset Type Type unblock data
            function assetTypeUnBlockFunction(assetTypeID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-assetType',':id') }}";
                urls = url.replace(':id',assetTypeID);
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
                                data:{assetTypeID : assetTypeID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Asset Type Activated Succefully !.",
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
