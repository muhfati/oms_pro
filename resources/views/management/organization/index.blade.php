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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Organization</a></li>
                                <li class="breadcrumb-item active">Organization</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Organizations</h4>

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
                            <strong>Organization :</strong> Organization Management.
                        </div>
                    </div>
                @endif
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            @if(auth()->user()->hasRole('ROLE ADMIN'))
                                @can('Create Organization')
                                    <button type="button" id="addorganization" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#organizations-modal">
                                        <i class="mdi mdi-plus-circle"></i> Add Organization
                                    </button>
                                @endcan
                            @endif
                            <h4 class="header-title mb-4">Manage Organization</h4>

                            <div class="table-responsive">
                                <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                    <thead>
                                    <tr>
                                        <th>SN</th>
                                        <th>Name</th>
                                        <th>Abbreviation</th>
                                        <th>organization_email</th>
                                        <th>Phone No</th>
                                        <th>P.O Box - Address</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i =1; ?>
                                        @foreach($organizations as $organization)
                                            <tr>
                                                <td>{{$i}}</td>
                                                <td>{{$organization->organization_name}}</td>
                                                <td>{{$organization->abraviation}}</td>
                                                <td>{{$organization->organization_email}}</td>
                                                <td>{{$organization->organization_phone_no}}</td>
                                                <td>{{$organization->post_office_box}} - {{$organization->location_name}}</td>
                                                <td>{{$organization->first_name}}&nbsp;{{$organization->last_name}}</td>
                                                <td>
                                                    @if($organization->deleted_at == null)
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
                                                    @if($organization->deleted_at == null)
                                                            <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewOrganizationDetailFunction('{{$organization->organization_id}}')" data-bs-toggle="modal" data-bs-target="#view-organization-more-details-model" title="View More">
                                                                <i class="mdi mdi-eye"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @can('View Organization')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#add-org-logo-modal" id="addOrgLogo" title="Add Organization Document">
                                                                <i class="mdi mdi-plus-circle"></i>
                                                            </button>&nbsp;&nbsp; 
                                                        @endcan
                                                        @can('Update Organization')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" onclick="organizationEditFunction('{{$organization->organization_id}}')" data-bs-toggle="modal" data-bs-target="#edit-organizations-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp; 
                                                        @endcan
                                                        @can('Delete Organization')
                                                            <button type="button" onclick="organizationBlockFunction('{{$organization->organization_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Organization"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @can('Delete Organization')
                                                            <button type="button" onclick="organizationUnBlockFunction('{{$organization->organization_id}}')" id='maritalID' class="btn btn-success waves-effect waves-light" title="UnBlock Organization"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

         <!-- start user modal -->
         <div class="modal fade" id="organizations-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Organization</h4>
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
                            <div class='col-4'>
                                <div class="mb-3">
                                    <label for="organization_name" class="form-label">Organization Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="organization_name" class="form-control" id="organizationName"  placeholder="Enter Name">
                                    <div class="error" id="organizationNameErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-4'>
                                <div class="mb-3">
                                    <label for="abraviation" class="form-label">Abbreviation<strong style="color:red;">*</strong></label>
                                    <input type="text" name="abraviation" class="form-control" id="organizationAbraviation"  placeholder="Enter Abbreviation">
                                    <div class="error" id="abraviationErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-4'>
                                <div class="mb-3">
                                    <label for="organization_phone_no" class="form-label">Phone No <strong style="color:red;">*</strong></label>
                                    <input type="text" name="organization_phone_no" class="form-control" id="organizationPhoneNo"  placeholder="Enter Phone No">
                                    <div class="error" id="organizationPhoneNoErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-4'>
                                <div class="mb-3">
                                    <label for="organization_email" class="form-label">Email<strong style="color:red;">*</strong></label>
                                        <input type="text" name="organization_email" class="form-control" id="organizationEmail"  placeholder="Enter Email">
                                        <div class="error" id="organizationEmailErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-4'>
                                <div class="mb-3">
                                    <label for="registration_no" class="form-label">Regosration No <strong style="color:red;">*</strong></label>
                                    <input type="text" name="registration_no" class="form-control" id="registrationNo"  placeholder="Enter Registration No">
                                    <div class="error" id="registrationNoErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-4'>
                            <div class="mb-3">
                                <label for="website" class="form-label">Website<strong style="color:red;">*</strong></label>
                                    <input type="text" name="website" class="form-control" id="organizationWebsite"  placeholder="Enter Website">
                                    <div class="error" id="organizationWebsiteErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            
                        </div>
                        <div class='row'>
                            <div class='col-4'>
                                <div class="mb-3">
                                    <label for="post_office_box" class="form-label">P.O. Box<strong style="color:red;">*</strong></label>
                                    <input type="text" name="post_office_box" class="form-control" id="postOfficeBox"  placeholder="Enter P.O. Box">
                                    <div class="error" id="postOfficeBoxErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-4'>
                                <div class="mb-3">
                                    <label for="org_bank_account" class="form-label">Bank Account<strong style="color:red;">*</strong></label>
                                    <input type="number" name="org_bank_account" class="form-control" id="orgBankAccount"  placeholder="Enter Organization Address">
                                    <div class="error" id="orgBankAccountErr" style="color:red;"></div>
                                </div>
                            </div>
                            <div class='col-4'>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Organization Parent <strong style="color:red;"></strong></label>
                                    <select id="selectparentName" class="form-control select2" data-toggle="select2" data-width="100%">

                                    </select>
                                    <div class="error" id="parentNameErr" style="color:red;"></div>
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
                                    <input type="number"  step="any" name="ssf_percent" class="form-control" id="ssfPercent"  placeholder="Enter Stipend Percentage">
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
                                    <input type="number" step="any" name="hsf_percent" class="form-control" id="hsfPercent"  placeholder="Enter ZHSF Percentage">
                                    <div class="error" id="hsfPercentErr" style="color:red;"></div>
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
                                    <label for="organization_address" class="form-label">Select Address <strong style="color:red;"></strong></label>
                                    <select id="organizationAddress" name="organization_address" class="form-control select2" data-toggle="select2" data-width="100%">

                                    </select>
                                    <div class="error" id="organizationAddressErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="organizationSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end organizations modal -->

        <!-- start edit organization modal -->
        <div class="modal fade" id="edit-organizations-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Organization</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit organizations modal -->

        <!--start change password Modal -->
        <div class="modal fade" id="add-org-logo-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Organization Document </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="addOrgLogoForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="organizationUploadType" class="form-label">Upload Type <strong style="color:red;">*</strong></label>
                                        <select name="organizationUploadType" id="organizationUploadType" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="organizationUploadTypeErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="organization_logo" class="form-label">Organization Document<strong style="color:red;"> *</strong></label>
                                            <input type="file" name="organization_logo" class="form-control" id="organizationLogo"  placeholder="Upload Organization Logo">
                                        <div class="error" id="organizationLogoErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-danger btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadOrgLogoSubmit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- start view all organization detail modal -->
        <div class="modal fade" id="view-organization-more-details-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All User Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindOrganizationModatData">
                                 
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

            // View all Parent organiztion and display in form
            $(document).on('click','#addorganization',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getOrganizationParent",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Parent</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['organization_id']+"\">"+ response[prop]['organization_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectparentName").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all ssf and display in form
            $(document).on('click', '#addorganization', function () {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getSsfData",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Fund Source</option>";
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

             // View all District and display in form
             $(document).on('click','#addorganization',function(){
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
                        $("select#organizationAddress").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all organization upload type and display in form
            $(document).on('click', '#addOrgLogo', function () {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getOrganizationUploadType",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Upload Type</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['upload_type_id']+"\">"+ response[prop]['upload_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#organizationUploadType").html(temp);
                    },
                    error: function (response) {
                        console.log("Error fetching Social Service Fund", response);
                    }
                });
            });

            // View all hsf and display in form
            $(document).on('click', '#addorganization', function () {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getHsfData",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Fund Source</option>";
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

            $(document).on('click', '#organizationName', function(e){
                printError("organizationNameErr", "");
            });
            $(document).on('click', '#organizationAbraviation', function(e){
                printError("abraviationErr", "");
            });
            $(document).on('change', '#organizationPhoneNo', function(e){
                printError("organizationPhoneNoErr", "");
            });
            $(document).on('click', '#organizationEmail', function(e){
                printError("organizationEmailErr", "");
            });
            $(document).on('change', '#selectparentName', function(e){
                printError("parentNameErr", "");
            });
            $(document).on('change', '#postOfficeBox', function(e){
                printError("postOfficeBoxErr", "");
            });
            $(document).on('change', '#organizationAddress', function(e){
                printError("organizationAddressErr", "");
            });
            $(document).on('change', '#registrationNo', function(e){
                printError("registrationNoErr", "");
            });
            $(document).on('change', '#organizationWebsite', function(e){
                printError("organizationWebsiteErr", "");
            });
            $(document).on('change', '#orgBankAccount', function(e){
                printError("orgBankAccountErr", "");
            });
            $(document).on('change', '#ssfId', function(e){
                printError("ssfIdErr", "");
            });
            $(document).on('change', '#hsfId', function(e){
                printError("hsfIdErr", "");
            });
            $(document).on('click', '#ssfPercent', function(e){
                printError("ssfPercentErr", "");
            });
            $(document).on('click', '#hsfPercent', function(e){
                printError("hsfPercentErr", "");
            });
            $(document).on('change', '#selectDistrictId', function(e){
                printError("selectDistrictIdErr", "");
            });
            
            // Organization validation and save
            $(document).on('click', '#organizationSubmit', function(e){
                e.preventDefault();

                var organizationName = document.getElementById("organizationName").value;
                var organizationAbraviation = document.getElementById("organizationAbraviation").value;
                var organizationEmail = document.getElementById("organizationEmail").value;
                var organizationPhoneNo = document.getElementById("organizationPhoneNo").value;
                var registrationNo = document.getElementById("registrationNo").value;
                var organizationWebsite = document.getElementById("organizationWebsite").value;
                var selectlocationName = document.getElementById("organizationAddress").value;
                var selectparentName = document.getElementById("selectparentName").value;
                var postOfficeBox = document.getElementById("postOfficeBox").value;
                var orgBankAccount = document.getElementById("orgBankAccount").value;
                var ssfPercent = document.getElementById("ssfPercent").value;
                var hsfPercent = document.getElementById("hsfPercent").value;
                var ssfId = document.getElementById("ssfId").value;
                var hsfId = document.getElementById("hsfId").value;
                var selectDistrictId = document.getElementById("selectDistrictId").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 =
                    flag11 = flag12 = flag13 = flag14 = flag15 = true; 

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regexwebsite =  /^(\w+[\-\.])*\w(\w+\.)+[A-Za-z]+$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(organizationName == "")
                {
                    printError("organizationNameErr", "Please Enter Organization Name *");
                    flag1 = false;
                }
                else if(regex.test(organizationName) === false)
                {
                    printError("organizationNameErr", "Organization Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(organizationAbraviation == "")
                {
                    printError("abraviationErr", "Please Enter Organization Abraviation *");
                    flag2 = false;
                }
                // else if(regex.test(organizationAbraviation) === false)
                // {
                //     printError("abraviationErr", "Organization Abraviation Does not Contain Number *");
                //     flag2 = false;
                // }
                else if(organizationPhoneNo == "")
                {
                    printError("organizationPhoneNoErr", "Please Enter Phone No *");
                    flag3= false;
                }
                else if(regexPhone.test(organizationPhoneNo) === false && regexPhone1.test(organizationPhoneNo) === false) {
                    printError("organizationPhoneNoErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag3= false;
                }
                else if(organizationEmail == "")
                {
                    printError("organizationEmailErr", "Please Enter Postal Address *");
                    flag4 = false;
                }
                else if(regexemail.test(organizationEmail) === false)
                {
                    printError("organizationEmailErr", "Invalid Email *");
                    flag4 = false;
                }
                else if(registrationNo == "")
                {
                    printError("registrationNoErr", "Please Enter Registration No *");
                    flag5 = false;
                }
                else if(regexPhone.test(registrationNo) === false && regexPhone1.test(registrationNo) === false) {
                    printError("registrationNoErr", "Invalid Registration No,Please Enter Correct Registration No*");
                    flag5= false;
                }
                else if(organizationWebsite == "")
                {
                    printError("organizationWebsiteErr", "Please Enter Website *");
                    flag6 = false;
                }
                else if(regexwebsite.test(organizationWebsite) === false)
                {
                    printError("organizationWebsiteErr", "Invalid Website *");
                    flag6 = false;
                }
                else if(orgBankAccount == "")
                {
                    printError("orgBankAccountErr", "Please Enter Bank Account No *");
                    flag9 = false;
                }
                else if(postOfficeBox == "")
                {
                    printError("postOfficeBoxErr", "Please Enter P.O Box *");
                        flag8 = false;
                }
                else if(ssfId == "")
                {
                    printError("ssfIdErr", "Please Select Social Service Fund *");
                    flag11 = false;
                }
                else if(ssfPercent == "")
                {
                    printError("ssfPercentErr", "Please Enter SSF Percentage *");
                    flag12 = false;
                }
                else if(hsfId == "")
                {
                    printError("hsfIdErr", "Please Select Health Service Fund *");
                    flag13 = false;
                }
                else if(hsfPercent == "")
                {
                    printError("hsfPercentErr", "Please Enter HSF Percentage *");
                    flag14 = false;
                }
                else if(selectDistrictId == "")
                {
                    printError("locationNameErr", "Please Select District *");
                        flag15 = false;
                }
                else if(selectlocationName == "")
                {
                    printError("locationNameErr", "Please Enter Physical Address *");
                        flag7 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true &&  flag8 == true && flag10 == true && flag11 == true && flag12 == true && flag13 == true && flag14 == true&& flag15 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        url: "{{ route('insert-organization') }}",
                        type: "POST",
                        dataType: "json",
                        data: {organizationName:organizationName,organizationAbraviation:organizationAbraviation,organizationEmail:organizationEmail,organizationPhoneNo:organizationPhoneNo,selectparentName:selectparentName,selectlocationName:selectlocationName,organizationWebsite:organizationWebsite,registrationNo:registrationNo,postOfficeBox:postOfficeBox,orgBankAccount:orgBankAccount,ssfPercent:ssfPercent,hsfPercent:hsfPercent,hsfId:hsfId,ssfId:ssfId,_token},
                        success: function(response){
                            if(response['statusCode'] == 201)
                            {
                                $('#organizations-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "organization Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            window.location.href='{{ route("organization") }}';
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#organizations-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Some information Already Exist",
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
                                $('#organizations-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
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

            //Organization edit data
            function organizationEditFunction(organizationId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let organization_id = null;
                var url= "{{ route('edit-organization',':id') }}";
                urls = url.replace(':id',organizationId);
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
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<input type=\"hidden\" name=\"organization_id\" id=\"organizationId\" value=\""+response[0][0]['organization_id'] +"\">";
                                            temp +="<label for=\"organization_name\" class=\"form-label\">Organization Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"organization_name\" class=\"form-control\" id=\"editorganizationName\"  placeholder=\"Enter Organization Name\" value=\""+response[0][0]['organization_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editorganizationNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"abraviation\" class=\"form-label\">Organization Abraviation <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"abraviation\" class=\"form-control\" id=\"editAbraviation\"  placeholder=\"Enter Organization Abraviation\" value=\""+response[0][0]['abraviation'] +"\">";
                                            temp +="<div class=\"error\" id=\"editabraviationErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"organization_phone_no\" class=\"form-label\">Phone No <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"organization_phone_no\" class=\"form-control\" id=\"editorganizationPhoneNo\"  placeholder=\"Enter Phone No\" value=\""+response[0][0]['organization_phone_no'] +"\">";
                                            temp +="<div class=\"error\" id=\"editorganizationPhoneNoErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";

                                temp +="<div class=\"row\">";
                                   
                                    
                                temp +="</div>";

                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"organization_email\" class=\"form-label\">organization_email <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"organization_email\" class=\"form-control\" id=\"editorganizationEmail\"  placeholder=\"Enter organization_email\" value=\""+response[0][0]['organization_email'] +"\">";
                                            temp +="<div class=\"error\" id=\"editorganizationEmailErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"registration_no\" class=\"form-label\">Registration No <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"registration_no\" class=\"form-control\" id=\"editregistrationNo\"  placeholder=\"Enter Registration No\" value=\""+response[0][0]['registration_no'] +"\">";
                                            temp +="<div class=\"error\" id=\"editregistrationNoErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"website\" class=\"form-label\">Website <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"website\" class=\"form-control\" id=\"editorganizationWebsite\"  placeholder=\"Enter Website\" value=\""+response[0][0]['website'] +"\">";
                                            temp +="<div class=\"error\" id=\"editorganizationWebsiteErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";

                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"postOfficeBox\" class=\"form-label\">P.O. Box <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"postOfficeBox\" class=\"form-control\" id=\"editPostOfficeBox\"  placeholder=\"Enter Organization Post Office\" value=\""+response[0][0]['organization_address'] +"\">";
                                            temp +="<div class=\"error\" id=\"editPostOfficeBoxErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +=" </div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"org_bank_account\" class=\"form-label\">Bank Account <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"number\" name=\"org_bank_account\" class=\"form-control\" id=\"editOrgBankAccount\"  placeholder=\"Enter Bank Account\" value=\""+response[0][0]['org_bank_account'] +"\">";
                                            temp +="<div class=\"error\" id=\"editOrgBankAccountErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +=" </div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editselectparentName\" class=\"form-label\">Select Parent <strong style=\"color:red;\"></strong></label>";
                                            temp +="<select name=\"editselectparentName\" id=\"editselectparentName\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                temp +="<option value=\"\" selected disabled >Select Parent</option>";
                                                temp +="<option value=\""+response[0][0]['organization_id'] +"\">"+ response[0][0]['organization_name'] +"</option>";
                                                $.each(response[1], function(prop, value) {
                                                    if(response[0][0]['organization_id'] === response[1][prop]['organization_id']){
                                                        
                                                    }
                                                    else{
                                                        temp +="<option value=\""+response[1][prop]['organization_id']+"\">"+ response[1][prop]['organization_name'] +"</option>";
                                                    }
                                                });
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editparentNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +=" </div>";
                                temp +=" </div>";
                                
                                temp +="<div class='row'>";
                                    temp +="<div class='col-6'>";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editSsfId\" class=\"form-label\">SSF Type <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select name=\"editSsfId\" id=\"editSsfId\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                temp +="<option value=\""+response[0][0]['ssf_id'] +"\">"+ response[0][0]['ssf_name'] +"</option>";
                                                $.each(response[3], function(prop, value) {
                                                    if(response[0][0]['ssf_id'] === response[3][prop]['ssf_id']){
                                                        
                                                    }
                                                    else{
                                                        temp +="<option value=\""+response[3][prop]['ssf_id']+"\">"+ response[3][prop]['ssf_name'] +"</option>";
                                                    }
                                                });
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editSsfIdErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class='col-6'>";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"edit_ssf_percent\" class=\"form-label\">SSF Percentage <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"number\"  step=\"any\" name=\"edit_ssf_percent\" class=\"form-control\" id=\"editSsfPercent\" value=\""+response[0][0]['ssf_percent']+"\" placeholder=\"Enter Stipend Percentage\">";
                                            temp +="<div class=\"error\" id=\"editSsfPercentErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";

                                temp +="<div class='row'>";
                                    temp +="<div class='col-6'>";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editHsfId\" class=\"form-label\">HSF Type <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select name=\"editHsfId\" id=\"editHsfId\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                
                                                temp +="<option value=\""+response[0][0]['hsf_id'] +"\">"+ response[0][0]['hsf_name'] +"</option>";
                                                $.each(response[4], function(prop, value) {
                                                    if(response[0][0]['hsf_id'] === response[4][prop]['hsf_id']){
                                                        
                                                    }
                                                    else{
                                                        temp +="<option value=\""+response[4][prop]['hsf_id'] +"\">"+ response[4][prop]['hsf_name'] +"</option>";
                                                    }
                                                });
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editHsfIdErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class='col-6'>";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"edit_hsf_percent\" class=\"form-label\">HSF Percentage<strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"number\" step=\"any\" name=\"edit_hsf_percent\" class=\"form-control\" id=\"editHsfPercent\" value=\""+response[0][0]['hsf_percent']+"\" placeholder=\"Enter ZHSF Percentage\">";
                                            temp +="<div class=\"error\" id=\"editHsfPercentErr\" style=\"color:red;\"></div>";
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
                            $.each(response[5], function (prop, value) {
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
                            temp += `<label for="organization_address" class="form-label">Select Address <strong style="color:red;"></strong></label>`;
                            temp += `<select id="editorganizationAddress" name="organization_address" class="form-control select2" data-toggle="select2" data-width="100%">`;
                            temp += `<option value="${response[0][0]['location_id']}">${response[0][0]['lable']}</option>`;
                            $.each(response[6], function (prop, value) {
                                if (response[0][0]['location_id'] !== value['location_id']) {
                                    temp += `<option value="${value['location_id']}">${value['lable']}</option>`;
                                }
                            });
                            temp += "</select>";
                            temp += `<div class="error" id="editbankAddressErr" style="color:red;"></div>`;
                            temp += "</div>";
                            temp += "</div>";
                            temp += "</div>";
                            
                            temp +="</div>";
                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editorganizationSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                        $(".select2").select2({
                            minimumResultsForSearch: 0,
                            dropdownParent: $('#edit-organizations-modal') // replace with your modal ID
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
                        $("select#editorganizationAddress").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#editorganizationName', function(e){
                printError("editorganizationNameErr", "");
            });
            $(document).on('click', '#editAbraviation', function(e){
                printError("editabraviationErr", "");
            });
            $(document).on('change', '#editorganizationPhoneNo', function(e){
                printError("editorganizationPhoneNoErr", "");
            });
            $(document).on('click', '#editorganizationEmail', function(e){
                printError("editorganizationEmailErr", "");
            });
            $(document).on('click', '#editselectparentName', function(e){
                printError("editparentNameErr", "");
            });
            $(document).on('change', '#editorganizationAddress', function(e){
                printError("editorganizationAddressErr", "");
            });
            $(document).on('change', '#editregistrationNo', function(e){
                printError("editregistrationNoErr", "");
            });
            $(document).on('change', '#editorganizationWebsite', function(e){
                printError("editorganizationWebsiteErr", "");
            });
            $(document).on('click', '#editPostOfficeBox', function(e){
                printError("editPostOfficeBoxErr", "");
            });
            $(document).on('click', '#editOrgBankAccount', function(e){
                printError("editOrgBankAccountErr", "");
            });
            $(document).on('change', '#editSsfId', function(e){
                printError("editSsfIdErr", "");
            });
            $(document).on('change', '#editHsfId', function(e){
                printError("editHsfIdErr", "");
            });
            $(document).on('change', '#editSelectDistrictId', function(e){
                printError("editSelectDistrictIdErr", "");
            });
            $(document).on('click', '#editSsfPercent', function(e){
                printError("editSsfPercentErr", "");
            });
            $(document).on('click', '#editHsfPercent', function(e){
                printError("editHsfPercentErr", "");
            });

            //Update organization validation
            $(document).on('click', '#editorganizationSubmit', function(e){
                e.preventDefault();
                var organizationId = document.getElementById("organizationId").value;
                var organizationName = document.getElementById("editorganizationName").value;
                var organizationAbraviation = document.getElementById("editAbraviation").value;
                var organizationEmail = document.getElementById("editorganizationEmail").value;
                var organizationPhoneNo = document.getElementById("editorganizationPhoneNo").value;
                var registrationNo = document.getElementById("editregistrationNo").value;
                var organizationWebsite = document.getElementById("editorganizationWebsite").value;
                var selectparentName = document.getElementById("editselectparentName").value;
                var selectlocationName = document.getElementById("editorganizationAddress").value;
                var editSelectDistrictId = document.getElementById("editSelectDistrictId").value;
                var postOfficeBox = document.getElementById("editPostOfficeBox").value;
                var orgBankAccount = document.getElementById("editOrgBankAccount").value;
                var ssfPercent = document.getElementById("editSsfPercent").value;
                var hsfPercent = document.getElementById("editHsfPercent").value;
                var ssfId = document.getElementById("editSsfId").value;
                var hsfId = document.getElementById("editHsfId").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 =
                    flag11 = flag12 = flag13 = flag14 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regexwebsite =  /^(\w+[\-\.])*\w(\w+\.)+[A-Za-z]+$/;
                var regex  = /^[a-zA-Z'’-]+(?: [a-zA-Z'’-]+)*$/;

                if(organizationName == "")
                {
                    printError("editorganizationNameErr", "Please Enter Organization Name *");
                    flag1 = false;
                }
                else if(regex.test(organizationName) === false)
                {
                    printError("editorganizationNameErr", "Organization Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(organizationAbraviation == "")
                {
                    printError("editabraviationErr", "Please Enter Organization Abraviation *");
                    flag2 = false;
                }
                // else if(regex.test(organizationAbraviation) === false)
                // {
                //     printError("editabraviationErr", "Organization Abraviation Does not Contain Number *");
                //     flag2 = false;
                // }
                else if(organizationPhoneNo == "")
                {
                    printError("editorganizationPhoneNoErr", "Please Enter Phone No *");
                    flag3= false;
                }
                else if(regexPhone.test(organizationPhoneNo) === false && regexPhone1.test(organizationPhoneNo) === false) {
                    printError("editorganizationPhoneNoErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag3= false;
                }
                else if(organizationEmail == "")
                {
                    printError("editorganizationEmailErr", "Please Enter Postal Address *");
                    flag4 = false;
                }
                else if(regexemail.test(organizationEmail) === false)
                {
                    printError("editorganizationEmailErr", "Invalid Email *");
                    flag4 = false;
                }
                else if(registrationNo == "")
                {
                    printError("editregistrationNoErr", "Please Enter Registration No *");
                    flag5 = false;
                }
                else if(regexPhone.test(registrationNo) === false && regexPhone1.test(registrationNo) === false) {
                    printError("editregistrationNoErr", "Invalid Registration No,Please Enter Correct Registration No*");
                    flag5= false;
                }
                else if(organizationWebsite == "")
                {
                    printError("editorganizationWebsiteErr", "Please Enter Website *");
                    flag6 = false;
                }
                else if(regexwebsite.test(organizationWebsite) === false)
                {
                    printError("editorganizationWebsiteErr", "Invalid Website *");
                    flag6 = false;
                }
                else if(orgBankAccount == "")
                {
                    printError("editOrgBankAccountErr", "Please Enter Bank Account No *");
                    flag9 = false;
                }
                else if(postOfficeBox == "")
                {
                    printError("editPostOfficeBoxErr", "Please Enter P.O Box *");
                        flag8 = false;
                }
                else if(ssfId == "")
                {
                    printError("editSsfIdErr", "Please Select Social Service Fund *");
                    flag10 = false;
                }
                else if(ssfPercent == "")
                {
                    printError("editSsfPercentErr", "Please Enter SSF Percentage *");
                    flag11 = false;
                }
                else if(hsfId == "")
                {
                    printError("editHsfIdErr", "Please Select Health Service Fund *");
                    flag12 = false;
                }
                else if(hsfPercent == "")
                {
                    printError("editHsfPercentErr", "Please Enter HSF Percentage *");
                    flag13 = false;
                }
                else if(editSelectDistrictId == "")
                {
                    printError("editSelectDistrictIdErr", "Please Select District *");
                    flag14 = false;
                }
                else if(selectlocationName == "")
                {
                    printError("editorganizationAddressErr", "Please Enter Physical Address *");
                        flag7 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true  && flag8 == true  && flag9 == true  && flag10 == true && flag11 == true && flag12 == true && flag13 == true && flag14 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    
                    var url= "{{ route('update-organization',':id') }}";
                    urls = url.replace(':id',organizationId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {organizationName:organizationName,organizationAbraviation:organizationAbraviation,organizationEmail:organizationEmail,organizationPhoneNo:organizationPhoneNo,selectparentName:selectparentName,selectlocationName:selectlocationName,registrationNo:registrationNo,organizationWebsite:organizationWebsite,postOfficeBox:postOfficeBox,orgBankAccount:orgBankAccount,ssfPercent:ssfPercent,hsfPercent:hsfPercent,hsfId:hsfId,ssfId:ssfId,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-organizations-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Organization Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            window.location.href='{{ route("organization") }}';
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#edit-organizations-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Some information Already Exist",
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
                                $('#edit-organizations-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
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

            // Block user or deleted
            function organizationBlockFunction(organizationID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('delete-organization',':id') }}";
                url = url.replace(':id',organizationID);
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
                                data:{_token, organizationID:organizationID
                                },
                                success: function(response) {
                                    if(response['statusCode'] == 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "Organization Blocked Successfully !.",
                                        type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                                window.location.href='{{ route("organization") }}';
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
                                                window.location.href='{{ route("organization") }}';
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
            function organizationUnBlockFunction(organizationID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('activate-organization',':id') }}";
                url = url.replace(':id',organizationID);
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
                                data:{_token, organizationID:organizationID
                                },
                                success: function(response) {
                                    if(response['statusCode'] == 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "Organization Activated Successfully !.",
                                        type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                                window.location.href='{{ route("organization") }}';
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
                                                window.location.href='{{ route("organization") }}';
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

            $(document).on('click', '#organizationLogo', function(e){
                printError("organizationLogoErr", "");
            });
            $(document).on('change', '#organizationUploadType', function(e){
                printError("organizationUploadTypeErr", "");
            });

            //Change org logo validation
            $(document).on('click', '#uploadOrgLogoSubmit', function(e){
                e.preventDefault();

                var organizationLogoFile = document.getElementById("organizationLogo").value;
                var organizationUploadType = document.getElementById("organizationUploadType").value;

                flag1 = true;
                flag2 = true;
                
                var regexPng = [".png", ".jpeg"];
                var regexPdf = [".pdf"];

                if(organizationUploadType == 21)
                {
                    organizationLogoFilePng = organizationLogoFile.substring(organizationLogoFile.lastIndexOf('.'));

                    if(organizationLogoFilePng == "")
                    {
                        printError("organizationLogoErr", "Please Upload Organization logo file*");
                        flag1 = false;
                    }
                    else if(regexPng.indexOf(organizationLogoFilePng) < 0)
                    {
                        printError("organizationLogoErr", "Upload file extension is Invalid, Pleease Upload png or jpeg file*");
                        flag1 = false;
                    }
                }
                else {
                    organizationLogoFilePdf = organizationLogoFile.substring(organizationLogoFile.lastIndexOf('.'));

                    if(organizationLogoFilePdf == "")
                    {
                        printError("organizationLogoErr", "Please Upload Organization Document file*");
                        flag2 = false;
                    }
                    else if(regexPdf.indexOf(organizationLogoFilePdf) < 0)
                    {
                        printError("organizationLogoErr", "Upload file extension is Invalid, Pleease Upload pdf file*");
                        flag2 = false;
                    }
                }

                if(flag1 == true && flag2 == true) {
                    let  formData = new FormData($('#addOrgLogoForm')[0]);

                    $.ajax({
                        url: "{{ route('uploadOrgLogo') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            
                            if(response['statusCode'] === 201)
                            {
                                $('#add-org-logo-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Organization Document uploaded Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            window.location.href='{{ route("organization") }}';
                                        }
                                });
                            }
                            else if(response['statusCode'] === 407)
                            {
                                $('#add-signature-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Fail to upload organization Document, Please upload the file ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#add-org-logo-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not authorized ",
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

            //view staff details data
            function viewOrganizationDetailFunction(organizationId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                var url = "{{ route('getOrganizationDetails', ':id') }}";
                var urls = url.replace(':id', organizationId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        console.log(response.organization[0]['id']); 

                        if (response.statusCode === 200) {
                            var temp = "";
                            var stipand = (response.organization[0]['stipend_percent'] * response.organization[0]['salary_amount'])/100;
                            temp += "<div class='modal-body'>";
                            temp += "<h4>Organization Details</h4>";
                                temp += "<div class=\"row\">";
                                    temp += "<div class=\"col-md-2 d-none d-lg-block pt-3\" align=\"center\"> ";
                                        if (response.organization[0]['organization_logo'] != null) {
                                            temp += "<img alt='User Picture' src='/uploads/organizationDocuments/" + response.organization[0]['organization_logo'] + "' class='img-circle img-responsive' width='50%'>";
                                            temp += "<center>";
                                        }
                                    temp += "</div>";
                                    temp += "<div class=\"user col-md-10 col-lg-10\"> ";
                                        temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                                        temp += "<thead>";
                                            temp += "<tr>";
                                                temp += "<th>Organization Name :</th>";
                                                    temp += "<td><code>" + response.organization[0]['organization_name'] + "</code></td>";
                                                temp += "<th>Abbreviation:</th>";
                                                    temp += "<td><code>" + response.organization[0]['abraviation'] + "</code></td>";
                                                temp += "<th>Address :</th>";
                                                    temp += "<td><code>" + response.organization[0]['organization_address'] + "</code></td>";
                                            temp += "</tr>";

                                            temp += "<tr>";
                                                temp += "<th>Phone Number :</th>";
                                                    temp += "<td><code>" + response.organization[0]['organization_phone_no'] + "</code></td>";
                                                temp += "<th>Email :</th>";
                                                    temp += "<td><code>" + response.organization[0]['organization_email'] + "</code></td>";
                                                temp += "<th>Website :</th>";
                                                    temp += "<td><code>" + response.organization[0]['website'] + "</code></td>";
                                            temp += "</tr>";

                                            temp += "<tr>";
                                                temp += "<th>Registration Number :</th>";
                                                    temp += "<td><code>" + response.organization[0]['registration_no'] + "</code></td>";
                                                temp += "<th>P.O.Box Number :</th>";
                                                    temp += "<td><code>" + response.organization[0]['post_office_box'] + "</code></td>";
                                                temp += "<th>Account Number :</th>";
                                                    temp += "<td><code>" + response.organization[0]['org_bank_account'] + "</code></td>";
                                            temp += "</tr>";
                                            temp += "<tr>";
                                                temp += "<th>Social Service Fund :</th>";
                                                    temp += "<td><code>" + response.organization[0]['ssf_name'] + "</code></td>";
                                                temp += "<th>Social Service Fund Percentage :</th>";
                                                    temp += "<td colspan=\"3\"><code>" + response.organization[0]['ssf_percent'] + "%</code></td>";
                                            temp += "</tr>";

                                            temp += "<tr>";
                                                temp += "<th>Health Service Fund :</th>";
                                                    temp += "<td><code>" + response.organization[0]['hsf_name'] + "</code></td>";
                                                temp += "<th>Health Service Fund Percentage :</th>";
                                                    temp += "<td colspan=\"3\"><code>" + response.organization[0]['hsf_percent'] + "%</code></td>";
                                            temp += "</tr>";

                                            temp += "<tr>";
                                                temp += "<th>Director Name :</th>";
                                                    temp += "<td><code>" + response.organization[0]['first_name'] + " "  + response.organization[0]['middle_name']  + " "  + response.organization[0]['last_name']  +  "</code></td>";
                                                temp += "<th>Phone Number :</th>";
                                                    temp += "<td><code>" + response.organization[0]['phone_no'] + "</code></td>";
                                                temp += "<th>Director Email:</th>";
                                                    temp += "<td><code>" + response.organization[0]['email']  +"</code></td>";
                                               
                                            temp += "</tr>";
                                        temp += "</thead>";
                                        temp += "</table>";
                                    temp += "</div>";
                                temp += "</div>";
                            temp += "</div>";
                            temp += "<div class='modal-body'>";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead><tr class='modalTable'><th>File Name</th><th>View File</th></tr></thead><tbody>";
                            $.each(response.organizationDocuments, function(index, value) {
                                temp += "<tr><td>" + value.upload_name + "</td><td>";
                                temp += "<div class='col-auto'>";
                                temp += "<a href='/uploads/organizationDocuments/" + value.upload_file + "' target='_blank' class='btn btn-link btn-sm text-muted'>";
                                temp += "<i class='fa fa-download'></i></a>";
                                temp += "<a href='/uploads/organizationDocuments/" + value.upload_file + "' target='_blank' class='text-muted fw-bold'>" + value.upload_name + "</a>";
                                temp += "</div></td></tr>";
                            });

                            temp += "</tbody></table></div>";
                            temp+= "<div class=\"text-end\">";
                                temp+= "<button type=\"button\" id=\"closedModal\" class=\"btn btn-md float-left\" data-bs-dismiss=\"modal\">";
                                        temp+= "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close";
                                temp+= "</button> &nbsp; &nbsp;";
                            temp+= "</div>";
                            
                            $("div#bindOrganizationModatData").html(temp);
                        } else {
                            console.error("Unauthorized access or unexpected response:", response);
                        }
                    },
                    error: function(response) {
                        console.error("Error fetching data:", response);
                    }
                });
            }




        </script>
    @endsection
