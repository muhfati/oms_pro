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

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Asset</a></li>
                                <li class="breadcrumb-item active">Asset Brand</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Asset Brand</h4>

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
                            <strong>Asset Brand :</strong> Asset Brand Management.
                        </div>
                        <form role="form" enctype="multipart/form-data" method="POST" action="{{route('showAssetBrand')}}">
                            @csrf
                            @method('post')
                            <div class="card p-2"  style="">
                                <div class="row m-2">
                                    <div class="col-sm-10">
                                        <select  placeholder="Select Asset Type" name="asset_type_id" class="form-control select2" data-toggle="select2" data-width="100%" id="projTypeId">
                                            <option value="" selected disabled >Select Asset Type</option>
                                            @foreach($assetTypes as $assetType)
                                            <option value="{{$assetType->uuid}}">{{$assetType->type_name}}</option>
                                            @endforeach
                                        </select>
                                        <div class="error" id="projTypeIdErr" style="color:red;"></div>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="submit" class="btn btn-md btn-blue waves-effect waves-light float-end" id="searchValidateSubmite" >
                                            <i class="fa fa-search"></i> Search Asset
                                        </button>
                                    </div>
                                </div>    
                            </div>
                        </form>
                    </div>
                @endif
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-sm-4">
                                    <h3 class="header-title mb-4">Manage Asset Brand</h3>
                                </div>
                                @if(auth()->user()->can('Create Asset') && !auth()->user()->hasRole('ROLE ADMIN'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                        <a href="{{asset('uploads/template/asset_brand.xlsx')}}" class="text-muted fw-bold">
                                            <i class='fa fa-upload'></i> Download Template
                                        </a>
                                        &nbsp;&nbsp;
                                        <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#upload-asset-brand-modal">
                                            <i class="mdi mdi-plus-circle"></i> Upload Record
                                        </button>
                                        &nbsp;&nbsp;
                                        <button type="button" id="addAssetBrand" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#asset-brand-modal">
                                            <i class="mdi mdi-plus-circle"></i> Add Asset
                                        </button>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            @if($search == 0)
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Asset Name</th>
                                            <th>Model No</th>
                                            <th>Asset Type</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($assetBrands as $asset)
                                                @if($check == $asset->asset_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$asset->asset_name}}</td>
                                                        <td>{{$asset->model_number}}</td>
                                                        <td>{{$asset->type_name}}</td>
                                                        <td>{{$asset->first_name}}&nbsp;&nbsp;{{$asset->last_name}}</td>
                                                        <td>
                                                            @if($asset->deleted_at == null)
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
                                                            @if($asset->deleted_at == null)
                                                                @can('Delete Asset')
                                                                    <button type="button" onclick="assetBrandBlockFunction('{{$asset->asset_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Asset "><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                                @endcan
                                                            @else
                                                                @can('Delete Asset')
                                                                    <button type="button" onclick="assetUnBlockFunction('{{$asset->asset_id}}')" id='maritalID' class="btn btn-success waves-effect waves-light" title="UnBlock Asset "><i class="fa fa-toggle-on" aria-hidden="true"></i></button>
                                                                @endcan
                                                            @endif
                                                            
                                                        </td>
                                                    </tr>
                                                @endif
                                                
                                                <?php $i = $i+1; $check = $asset->asset_id;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @elseif($search == 1)
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Asset Name</th>
                                            <th>Model No</th>
                                            <th>Asset Type</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($assetBrands as $asset)
                                                @if($check == $asset->asset_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$asset->asset_name}}</td>
                                                        <td>{{$asset->model_number}}</td>
                                                        <td>{{$asset->type_name}}</td>
                                                        <td>{{$asset->first_name}}&nbsp;&nbsp;{{$asset->last_name}}</td>
                                                        <td>
                                                            @if($asset->deleted_at == null)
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
                                                            @if($asset->deleted_at == null)
                                                               
                                                                @can('Delete Asset')
                                                                    <button type="button" onclick="assetBlockFunction('{{$asset->asset_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Asset"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                                @endcan
                                                            @else
                                                                @can('Delete Asset')
                                                                    <button type="button" onclick="assetUnBlockFunction('{{$asset->asset_id}}')" id='maritalID' class="btn btn-success waves-effect waves-light" title="UnBlock Asset"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>
                                                                @endcan
                                                            @endif
                                                            
                                                        </td>
                                                    </tr>
                                                @endif
                                                
                                                <?php $i = $i+1; $check = $asset->asset_id;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="upload-asset-brand-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Asset Brand</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="uploadAssetBrandForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="upload_excel" class="form-label">Upload Bank<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="assetBrand" >
                                <div class="error" id="assetBrandErr" style="color:red;"></div> 
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadAssetBrandSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

         <div class="modal fade" id="asset-brand-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Asset Brand </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                            <div class='row'>
                                <div class='col-12' style="color:#005cbf;font-size: 15px">
                                    <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                    <strong id="errorMsg"> <strong>
                                </div>
                            </div><hr>
                            <form role="form" id="assetBrandForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                                <h4> Asset Details</h4>
                                <div class='row'>
                                    <div class='col-6'>
                                        <div class="mb-3">
                                            <label for="assetName" class="form-label">Asset Name <strong style="color:red;">*</strong></label>
                                            <input type="text" name="assetName" class="form-control" id="assetName"  placeholder="Enter Asset Name">
                                            <div class="error" id="assetNameErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-6'>
                                        <div class="mb-3">
                                            <label for="modelNumber" class="form-label">Model Number <strong style="color:red;">*</strong></label>
                                            <input type="text" name="modelNumber" class="form-control" id="modelNumber"  placeholder="Enter Model Number">
                                            <div class="error" id="modelNumberErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class='row'>
                                    <div class='col-6'>
                                        <div class="mb-3">
                                            <label for="selectAssetType" class="form-label">Asset Type<strong style="color:red;">*</strong></label>
                                            <select name="selectAssetType" id="selectAssetType" class="form-control select2" data-toggle="select2" data-width="100%">

                                            </select>
                                            <div class="error" id="selectAssetTypeErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-6'>
                                        <div class="mb-3">
                                            <label for="assetCategory" class="form-label">Select Category <strong style="color:red;">*</strong></label>
                                            <select name="assetCategory" id="assetCategory" class="form-control select2" data-toggle="select2" data-width="100%">
                                                <option value="" selected disabled >Select Category</option>
                                                <option value="1111">Desktop</option>
                                                <option value="1112">Laptop</option>
                                                <option value="1113">Tablet</option>
                                                <option value="1114">Phone</option>
                                                <option value="1115">Chair</option>
                                                <option value="1116">Table</option>
                                                <option value="1117">Sofa</option>
                                                <option value="1118">Cabinet</option>
                                                <option value="1119">Car</option>
                                                <option value="1120">Honda</option>
                                                <option value="1121">TukTuk</option>
                                                <option value="1122">Electronic </option>
                                                <option value="1123">Software </option>
                                            </select>
                                            <div class="error" id="assetCategoryErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                    <button class="ladda-button btn btn-success btn-md" id="assetBrandSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="edit-asset-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Asset</h4>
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

        <!-- third party js ends -->
        
        <script src="{{asset('assets/adminAssets/libs/selectize/js/standalone/selectize.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/mohithg-switchery/switchery.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>

        <!-- Init js-->
        <script src="{{asset('assets/adminAssets/js/pages/form-advanced.init.js')}}"></script>
        <!-- Tickets js -->
        <script src="{{asset('assets/adminAssets/js/pages/tickets.js')}}"></script>
  
        <script type="text/javascript">
            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                }
            })

            // View all Asset type and display in form
            $(document).on('click','#addAssetBrand',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getAssetType",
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
                        $("select#selectAssetType").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            //Upload asset Brand validation
            $(document).on('click', '#uploadAssetBrandSubmit', function(e){
                e.preventDefault();

                var assetBrand = document.getElementById("assetBrand").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                assetBrandExcel = assetBrand.substring(assetBrand.lastIndexOf('.'));
                if(assetBrand == "")
                {
                    printError("assetBrandErr", "Please Upload Asset Brand File *");
                    flag = false;
                }
                else if(regex.indexOf(assetBrandExcel) < 0)
                {
                    printError("assetBrandErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#uploadAssetBrandForm')[0]);
                    $.ajax({
                        url: "{{ route('storeAssetBrand') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#upload-asset-brand-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Asset Brand Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['message'] == 'Internal Server Error')
                            {
                                $('#upload-asset-brand-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Some Asset Name Already Exist, Check Uploaded Excel File Data",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#upload-asset-brand-modal').modal('hide');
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

            $(document).on('click', '#assetName', function(e){
                printError("assetNameErr", "");
            });
            $(document).on('click', '#modelNumber', function(e){
                printError("modelNumberErr", "");
            });
            $(document).on('change', '#selectAssetType', function(e){
                printError("selectAssetTypeErr", "");
            });
            $(document).on('change', '#assetCategory', function(e){
                printError("assetCategoryErr", "");
            });
            
            // Asset details validation
            $(document).on('click', '#assetBrandSubmit', function(e){
                e.preventDefault();

                var assetName = document.getElementById("assetName").value;
                var modelNumber = document.getElementById("modelNumber").value;
                var selectAssetType = document.getElementById("selectAssetType").value;
                var assetCategory = document.getElementById("assetCategory").value;
                
                let flag1 = flag2 = flag3 = flag4 = true;

                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(assetName == "")
                {
                    printError("assetNameErr", "Please Enter Asset Name *");
                    flag1 = false;
                }
                else if(modelNumber == "")
                {
                    printError("modelNumberErr", "Please Enter Model Number *");
                    flag2 = false;
                }
                else if(selectAssetType == "")
                {
                    printError("selectAssetTypeErr", "Please Select Asset Type *");
                    flag3 = false;
                }
                else if(assetCategory == "")
                {
                    printError("assetCategoryErr", "Please Select Asset Category *");
                    flag3 = false;
                }
                
                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#assetBrandForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/storeAssetBrand",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#asset-brand-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Asset Brand Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 500)
                            {
                                $('#asset-brand-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal server error ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#asset-brand-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal server error ",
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

            // Block user or deleted
            function assetBrandBlockFunction(AssetID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('destroyAssetBrand',':id') }}";
                url = url.replace(':id',AssetID);
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to deleterecover this imaginary file!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes, block it !",
                    cancelButtonText: "No, cancel !",
                    closeOnConfirm: false,
                    closeOnCancel: false,
                    showLoaderOnConfirm: true
                    },
                    function(isConfirm){
                        if (isConfirm) {
                            $.ajax({
                                type:'DELETE',
                                url:url,
                                dataType: 'json',
                                data:{_token, AssetID:AssetID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "Asset Blocked Successfully !.",
                                        type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                               location.reload();
                                            }
                                        });
                                    }
                                    else{

                                        swal({
                                        title: "Error!",
                                        text: "Intertnal Server Error",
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

            // UnBlock user or deleted
            function assetBrandUnBlockFunction(AssetID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('unBlockAssetBrand',':id') }}";
                url = url.replace(':id',AssetID);
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to deleterecover this imaginary file!",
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
                                url:url,
                                dataType: 'json',
                                data:{_token, AssetID:AssetID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "Asset Activated Successfully !",
                                        type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                               location.reload();
                                            }
                                        });
                                    }
                                    else{

                                        swal({
                                        title: "Error!",
                                        text: "Intertnal Server Error.",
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
