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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Asset</a></li>
                                <li class="breadcrumb-item active">Asset Report</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Rented Asset Report</h4>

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
                            <strong>Asset Report :</strong> All Rented Asset
                        </div>
                        <form role="form" enctype="multipart/form-data" method="POST" action="{{route('showAssetReport')}}">
                            @csrf
                            @method('post')
                            <div class="card p-2"  style="">
                                <div class="row m-2">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <select  placeholder="Select Report Type" name="report_type_id" class="form-control select2" data-toggle="select2" data-width="100%" id="reportTypeId">
                                                <option value="" selected disabled >Select Report Type</option>
                                                <option value="Registed-Report">Registed Report</option>
                                                <option value="Rental-Report">Rental Report</option>
                                                <option value="Transfer-Report">Transfer Report</option>
                                                <option value="Maintenance-Report">Maintenance Report</option>
                                                <option value="Warant-Expired-Report">Warant Expired Report</option>
                                            </select>
                                            <div class="error" id="adminHierarchyIdErr" style="color:red;"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <select  placeholder="Select Asset Type" name="asset_type_id" class="form-control select2" data-toggle="select2" data-width="100%" id="projTypeId">
                                                <option value="" selected disabled >Select Asset Type</option>
                                                @foreach($assetTypes as $assetType)
                                                <option value="{{$assetType->uuid}}">{{$assetType->type_name}}</option>
                                                @endforeach
                                            </select>
                                            <div class="error" id="projTypeIdErr" style="color:red;"></div>
                                         </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="mb-3">
                                            <input type="text" onfocus="(this.type='date')" onblur="(this.type='text')" name="start_date" class="form-control" id="startDate" placeholder="Enter Start Date">
                                            <div class="error" id="startDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="mb-3">
                                            <input type="text" onfocus="(this.type='date')" onblur="(this.type='text')" name="end_date" class="form-control" id="endDate" placeholder="Enter End Date">
                                            <div class="error" id="endDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="mb-3">
                                            <button type="submit" class="btn btn-md btn-blue waves-effect waves-light float-end" id="searchValidateSubmite" >
                                                <i class="fa fa-search"></i> Search Asset
                                            </button>
                                        </div>
                                    </div>
                                </div>    
                            </div>
                        </form>
                    </div>
                @endif
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-sm-2">
                                    <h3 class="header-title mb-4">Rented Asset</h3>
                                </div>
                                @if(auth()->user()->can('Create Asset') && !auth()->user()->hasRole('ROLE ADMIN'))
                                    @if(empty($assets) || count($assets) == 0)
                                    @else
                                        <div class="col-sm-10">
                                            <div class="text-sm-end mt-2 mt-sm-0">
                                                <a  href="{{ route('registedAssetExport', $assetTypeId) }}">
                                                    <button type="button" id="addTransferAsset" class="btn btn-md btn-blue waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#asset-transfer-modal">
                                                        <i class='fa fa-download'></i>  Download Excel Report
                                                    </button>
                                                </a>&nbsp;&nbsp;
                                                <a  href="{{ route('downloadAssertPdf', $report_type_id) }}">
                                                    <button type="button" id="addTransferAsset" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#asset-transfer-modal">
                                                        <i class='fa fa-download'></i>  Download PDF Report
                                                    </button>
                                                </a>
                                            </div>
                                        </div>
                                     @endif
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
                                            <th>Serial No</th>
                                            <th>Registration No</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($assets as $asset)
                                                @if($check == $asset->asset_registration_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$asset->asset_name}}</td>
                                                        <td>{{$asset->model_number}}</td>
                                                        <td>{{$asset->type_name}}</td>
                                                        <td>{{$asset->serial_number}}</td>
                                                        <td>{{$asset->registration_number}}</td>
                                                        <td>{{$asset->first_name}}&nbsp;&nbsp;{{$asset->last_name}}</td>
                                                        <td>
                                                            @if($asset->deleted_at == null)
                                                                <div class="progress mb-0">
                                                                    <div class="progress-bar bg-success" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div>
                                                            @else
                                                                <div class="progress mb-0">
                                                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if(!auth()->user()->hasRole('ROLE ADMIN'))
                                                                @can('View Asset')
                                                                    <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewAssetDetailFunction('{{$asset->asset_registration_id}}')" data-bs-toggle="modal" data-bs-target="#view-asset-more-modal" title="View More">
                                                                        <i class="mdi mdi-eye"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                                
                                                <?php $i = $i+1; $check = $asset->asset_registration_id;?>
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
                                            <th>Serial No</th>
                                            <th>Registration No</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($assets as $asset)
                                                @if($check == $asset->asset_registration_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$asset->asset_name}}</td>
                                                        <td>{{$asset->model_number}}</td>
                                                        <td>{{$asset->type_name}}</td>
                                                        <td>{{$asset->serial_number}}</td>
                                                        <td>{{$asset->registration_number}}</td>
                                                        <td>{{$asset->first_name}}&nbsp;&nbsp;{{$asset->last_name}}</td>
                                                        <td>
                                                            @if($asset->deleted_at == null)
                                                                <div class="progress mb-0">
                                                                    <div class="progress-bar bg-success" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div>
                                                            @else
                                                                <div class="progress mb-0">
                                                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if(!auth()->user()->hasRole('ROLE ADMIN'))
                                                                @can('View Asset')
                                                                    <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewAssetDetailFunction('{{$asset->asset_registration_id}}')" data-bs-toggle="modal" data-bs-target="#view-asset-more-modal" title="View More">
                                                                        <i class="mdi mdi-eye"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                            @endif
                                                            
                                                        </td>
                                                    </tr>
                                                @endif
                                                
                                                <?php $i = $i+1; $check = $asset->asset_registration_id;?>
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

        <div class="modal fade" id="view-asset-more-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All Asset Details</h4>
                        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button> -->
                    </div>
                    <div class="modal-body" id="bindAssetMoreDetails">
                                 
                    </div>
                </div>
            </div>
        </div> 

    @endsection
    @section('datatable-js')
        <script src="{{asset('assets/adminAssets/libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/selectize/js/standalone/selectize.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/mohithg-switchery/switchery.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/js/pages/form-advanced.init.js')}}"></script>
        <script src="{{asset('assets/adminAssets/js/pages/tickets.js')}}"></script>
  
        <script type="text/javascript">
            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                }
            })

            //close and refresh Activity 
            $(document).on('click', '#closedModal', function(e){
                location.reload();
            });

        </script>
    @endsection
