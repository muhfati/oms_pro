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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Staff</a></li>
                                <li class="breadcrumb-item active">Employee & Volunteer</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Employee and Volunteer</h4>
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
                            <strong>Employee and Volunteer :</strong> Employee and Volunteer Management.
                        </div>
                    </div>
                @endif
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            @if(auth()->user()->can('Create User'))
                                <button type="button" id="addUser" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#users-modal">
                                    <i class="mdi mdi-plus-circle"></i> Add Employee
                                </button>
                            @endif
                            <h4 class="header-title mb-4">Manage Employee and Volunteer</h4>

                            @if(auth()->user()->hasRole('ROLE ADMIN'))
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Full Name</th>
                                            <th>Phone No</th>
                                            <th>Email</th>
                                            <th>Organization Name</th>
                                            <th>Title</th>
                                            <th>Working Area</th>
                                            <th>Roles</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; ?>
                                            @foreach($accounts as $staff)
                                                <tr>
                                                    <td>{{$i}}</td>
                                                    <td>{{$staff->first_name}}&nbsp;{{$staff->middle_name}}&nbsp;{{$staff->last_name}}</td>
                                                    <td>{{$staff->phone_no}}</td>
                                                    <td><a href='#'>{{$staff->email}}</a></td>
                                                    <td>
                                                        @if($staff->organization_name == null)
                                                            {{'ZANZIBAR HEALTH SERVICE FUND'}}
                                                        @else
                                                            {{$staff->organization_name}}
                                                        @endif
                                                    </td>
                                                    <td>{{$staff->title}}</td>
                                                    <td>{{$staff->admin_hierarchy_name}}</td>
                                                    <td>{{$staff->name}}</td>
                                                    <td>
                                                        @if($staff->deleted_at == null)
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
                                                        @if($staff->deleted_at == null)
                                                            @can('Update User')
                                                                <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewUserDetailFunction('{{$staff->id}}')" data-bs-toggle="modal" data-bs-target="#view-staff-more-details-model" title="View More">
                                                                    <i class="mdi mdi-eye"></i>
                                                                </button>&nbsp;&nbsp;
                                                                <button type="button" class="btn btn-primary waves-effect waves-light" onclick="userEditFunction('{{$staff->id}}')" data-bs-toggle="modal" data-bs-target="#edit-users-modal">
                                                                    <i class="mdi mdi-pencil"></i>
                                                                </button>&nbsp;&nbsp;
                                                                @if(!auth()->user()->hasRole('ROLE ADMIN'))
                                                                    <button type="button" class="btn btn-warning waves-effect waves-light" onclick="resetPassword('{{$staff->id}}')">
                                                                        <i class="mdi mdi-key"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endif
                                                                <button type="button" class="btn btn-primary waves-effect waves-light" onclick="userConsoleAccessFunction('{{$staff->id}}')" data-bs-toggle="modal" data-bs-target="#console-access-modal" title="Enable Console Access">
                                                                   <i class="mdi mdi-cog"></i>
                                                                </button>&nbsp;&nbsp;
                                                            @endcan
                                                           
                                                            @can('Delete User')
                                                                <button type="button" onclick="userBlockFunction('{{$staff->id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Account"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                            @endcan
                                                        @else
                                                            @can('Delete User')
                                                                <button type="button" onclick="userUnBlockFunction('{{$staff->id}}')" id='maritalID' class="btn btn-success waves-effect waves-light" title="UnBlock Account">
                                                                    <i class="fa fa-toggle-on" aria-hidden="true"></i>
                                                                </button>
                                                                &nbsp;&nbsp;
                                                           
                                                                <button type="button" onclick="publishAccount('{{$staff->id}}')" id="publishAccount" class="btn btn-primary waves-effect waves-light" title="Published Account">
                                                                    <i class="fa fa-check"></i>
                                                                </button>
                                                            @endcan
                                                               
                                                        @endif
                                                        
                                                    </td>
                                                </tr>
                                                <?php $i = $i+1;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Payroll No</th>
                                            <th>Full Name</th>
                                            <th>Phone No</th>
                                            <th>Email</th>
                                            <th>Title</th>
                                            <!-- <th>Working Area</th> -->
                                            <th>Roles</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; ?>
                                            @foreach($accounts as $staff)
                                                <tr>
                                                    <td>{{$i}}</td>
                                                    <td>{{$staff->payroll_no}}</td>
                                                    <td>{{$staff->first_name}}&nbsp;{{$staff->middle_name}}&nbsp;{{$staff->last_name}}</td>
                                                    <td>{{$staff->phone_no}}</td>
                                                    <td><a href='#'>{{$staff->email}}</a></td>
                                                    <td>{{$staff->title}}</td>
                                                    <!-- <td>{{$staff->admin_hierarchy_name}}</td> -->
                                                    <td>{{$staff->name}}</td>
                                                    <td>
                                                        @if($staff->deleted_at == null)
                                                            <!-- <div class="progress mb-0">
                                                                <div class="progress-bar bg-success" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                            </div> -->
                                                            Active
                                                        @else
                                                            <!-- <div class="progress mb-0">
                                                                <div class="progress-bar bg-danger" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                            </div> -->
                                                            @if($staff->status == 'LEAVE')
                                                                {{$staff->status}}
                                                            @else
                                                                Account Blocked
                                                            @endif
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($staff->deleted_at == null)
                                                            @can('Update User')
                                                                <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewUserDetailFunction('{{$staff->id}}')" data-bs-toggle="modal" data-bs-target="#view-staff-more-details-model" title="View More">
                                                                    <i class="mdi mdi-eye"></i>
                                                                </button>&nbsp;&nbsp;
                                                                <button type="button" class="btn btn-primary waves-effect waves-light" onclick="userEditFunction('{{$staff->id}}')" data-bs-toggle="modal" data-bs-target="#edit-users-modal" title="Edit Details" id="EditStaff">
                                                                    <i class="mdi mdi-pencil"></i>
                                                                </button>&nbsp;&nbsp;
                                                                @if(auth()->user()->can('HR Module'))
                                                                    <button type="button" id="addStaffDetails" class="btn btn-md btn-info waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#add-staff-detail-modal" value="{{$staff->id}}" title="Add Employment Detail">
                                                                    <i class="mdi mdi-plus-circle"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endif
                                                                <button type="button" class="btn btn-warning waves-effect waves-light" onclick="resetPassword('{{$staff->id}}')" title="Reset Password">
                                                                    <i class="mdi mdi-key"></i>
                                                                </button>&nbsp;&nbsp;
                                                                @if($staff->name == 'FUND SOURCE ROLE')
                                                                    <button type="button" id="assignFundSource" class="btn btn-md btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#assign-fund-source-modal" value="{{$staff->id}}" title="Assign Fund Source">
                                                                    <i class="mdi mdi-plus-circle"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endif
                                                            @endcan
                                                            @php
                                                                $restrictedNames = [
                                                                    "Asset And Project Service -Admin",
                                                                    "Project Service -Admin",
                                                                    "Project And Human Resource Service -Admin",
                                                                    "Human Rsource Service -Admin",
                                                                    "Human Rsource And Asset Service -Admin",
                                                                    "Asset Service -Admin",
                                                                    "All Service -Admin",
                                                                ];
                                                            @endphp

                                                            @if(auth()->user()->can('Delete User') && !in_array($staff->name, $restrictedNames))
                                                                <button type="button" onclick="userBlockFunction('{{ $staff->id }}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Account">
                                                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                                                </button>&nbsp;&nbsp;
                                                            @endif
                                                        @else
                                                            @can('Delete User')
                                                                <button type="button" onclick="userUnBlockFunction('{{$staff->id}}')" id='maritalID' class="btn btn-success waves-effect waves-light" title="UnBlock Account"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                            @endcan
                                                        @endif
                                                        
                                                    </td>
                                                </tr>
                                                <?php $i = $i+1;?>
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

        <!-- start add user modal -->
        <div class="modal fade" id="users-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add User Account</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                            <div class='row'>
                                <div class='col-12' style="color:#005cbf;font-size: 15px">
                                    <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                    <strong id="errorMsg"> <strong>
                                </div>
                            </div><hr>
                            <form role="form" id="userForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                                <h4> Personal Details</h4>
                                <div class='row'>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="firstName" class="form-label">First Name <strong style="color:red;">*</strong></label>
                                            <input type="text" name="firstName" class="form-control" id="firstName"  placeholder="Enter First name">
                                            <div class="error" id="firstErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="middleName" class="form-label">Middle Name <strong style="color:red;">*</strong></label>
                                            <input type="text" name="middleName" class="form-control" id="middleName"  placeholder="Enter Middle name">
                                            <div class="error" id="middleErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="lastName" class="form-label">Last Name <strong style="color:red;">*</strong></label>
                                            <input type="text" name="lastName" class="form-control" id="lastName"  placeholder="Enter Last name">
                                            <div class="error" id="lastErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class='row'>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="selectGender" class="form-label">Gender <strong style="color:red;">*</strong></label>
                                            <select name="selectGender" id="selectGender" class="form-control select2" data-toggle="select2" data-width="100%">
                                                <option value="" selected disabled >Select Gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                            <div class="error" id="selectGenderErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="addressName" class="form-label">Address <strong style="color:red;">*</strong></label>
                                            <input type="text" name="addressName" class="form-control" id="addressName"  placeholder="Enter Address">
                                            <div class="error" id="addressNameErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="phoneNo" class="form-label">Phone No <strong style="color:red;">*</strong></label>
                                            <input type="text" name="phoneNo" class="form-control" id="phoneNo"  placeholder="Enter Phone No">
                                            <div class="error" id="phoneNoErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class='row'>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="emailName" class="form-label">Email <strong style="color:red;">*</strong></label>
                                            <input type="text" name="emailName" class="form-control" id="emailName"  placeholder="Enter Email">
                                            <div class="error" id="emailErr" style="color:red;"></div>
                                            <div class="error" id="emailBackErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="dobName" class="form-label">DOB <strong style="color:red;">*</strong></label>
                                            <input type="date" name="dobName" class="form-control" id="dobName"  placeholder="Enter DOB">
                                            <div class="error" id="dobErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="selectEmployemntType" class="form-label">Employment Type <strong style="color:red;">*</strong></label>
                                            <select name="selectEmployemntType" id="selectEmployemntType" class="form-control select2" data-toggle="select2" data-width="100%">

                                            </select>
                                            <div class="error" id="selectEmployemntTypeErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class='row'>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="employmentDate" class="form-label">Employment Date <strong style="color:red;">*</strong></label>
                                            <input type="date" name="employmentDate" class="form-control" id="employmentDate" max="<?php echo date('Y-m-d'); ?>" placeholder="Enter Title">
                                            <div class="error" id="employmentDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="contractEndDate" class="form-label">Contract End Date <strong style="color:red;">*</strong></label>
                                            <input type="date" name="contractEndDate" class="form-control" id="contractEndDate"  placeholder="Enter Contract End Date"  min="<?php echo date('Y-m-d'); ?>">
                                            <div class="error" id="contractEndDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="titleName" class="form-label">Title Name <strong style="color:red;">*</strong></label>
                                            <input type="text" name="titleName" class="form-control" id="titleName"  placeholder="Enter Title">
                                            <div class="error" id="titleErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class='row'>
                                    <div class='col-6'>
                                        <div class="mb-3">
                                            <label for="selectOrganizationArea" class="form-label">Organization <strong style="color:red;">*</strong></label>
                                            <select name="selectOrganizationArea" id="selectOrganizationArea" class="form-control select2" data-toggle="select2" data-width="100%">

                                            </select>
                                            <div class="error" id="selectOrganizationAreaErr" style="color:red;"></div>
                                        </div>
                                    </div>

                                    <div class='col-6'>
                                        <div class="mb-3">
                                            <label for="selectWorkingArea" class="form-label">Working Area <strong style="color:red;">*</strong></label>
                                            <select name="selectWorkingArea" id="selectWorkingArea" class="form-control select2" data-toggle="select2" data-width="100%">

                                            </select>
                                            <div class="error" id="selectWorkingAreaErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class='row'>
                                    <div class='col-12'>
                                        <div class="mb-3">
                                            <label for="selectroleName" class="form-label">Role Name <strong style="color:red;">*</strong></label>
                                            <select name="selectroleName" id="selectroleName" class="form-control select2" data-toggle="select2" data-width="100%">

                                            </select>
                                            <div class="error" id="userRoleErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class='row' id="fundSourceBind" style="display:none;">
                                    
                                </div>
                                <div class="text-end">
                                    <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                    <button class="ladda-button btn btn-success btn-md" id="accountSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- start edit user modal -->
        <div class="modal fade" id="edit-users-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit User Account</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
            </div>
        </div>

        <!-- start view all user detail modal -->
        <div class="modal fade" id="view-staff-more-details-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All User Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindStaffModatData">
                                 
                    </div>
                </div>
            </div>
        </div>

        <!--start assign fund source Modal -->
        <div class="modal fade" id="assign-fund-source-modal" tabindex="-1" role="dialog" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Assign User Fund Source Form</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                                <div class='col-12' style="color:#005cbf;font-size: 15px">
                                    <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                    <strong id="errorMsg"> <strong>
                                </div>
                            </div><hr>
                        <form role="form" id="assignFundSourceForm" enctype="multipart/form-data" method="POST" action="">
                            <input type="hidden" name="user_id" id="hiddenUserID">
                            <div class="mb-3">
                                <label for="fund_source_id" class="form-label">Fund Source <strong style="color:red;">*</strong></label>
                                <select name="fund_source_id" id="selectAssignFundSource" class="form-control select2" data-toggle="select2" data-width="100%">
                                    <option value="" selected disabled>Select Fund Source</option>
                                </select>
                                <div class="error" id="selectAssignFundSourceErr" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-danger btn-md" data-bs-dismiss="modal">
                                    <i class="fa fa-times-circle" aria-hidden="true"></i> Close
                                </button>
                                &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="assignFundSourceSubmit" data-style="expand-left">
                                    <i class="fa fa-check-circle"></i> Save Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!--start add user more detail Modal -->
        <div class="modal fade" id="add-staff-detail-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Staff Employment Detail</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorMsg"> <strong>
                            </div>
                        </div><hr>
                        <form role="form" id="addStaffDetailForm" enctype="multipart/form-data" method="POST" action="">
                            <input type="hidden" name="user_id" id="moreDetailsHiddenUserID">
                            
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="bindPayroll" class="form-label">Payroll No <strong style="color:red;">*</strong></label>
                                        <input type="text" name="bindPayroll" class="form-control" id="bindPayroll" readonly>
                                        <div class="error" id="bindPayrollErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="bindLastName" class="form-label">Employee Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="bindLastName" class="form-control" id="bindLastName" readonly>
                                        <div class="error" id="bindLastNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="employmentType" class="form-label">Employment Type <strong style="color:red;">*</strong></label>
                                        <input type="text" name="employmentType" class="form-control" id="employmentType" readonly>
                                        <div class="error" id="employmentTypeErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="selectWorkingStatus" class="form-label">Employment Status <strong style="color:red;">*</strong></label>
                                        <select name="selectWorkingStatus" id="selectWorkingStatus" class="form-control select2" data-toggle="select2" data-width="100%">
                                            <option value="" selected disabled >Select Working Status</option>
                                            <option value="Full-time">Full-time</option>
                                            <option value="Part-time">Part-time</option>
                                        </select>
                                        <div class="error" id="selectWorkingStatusErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="bindcontractEndDate" class="form-label">Contract End Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="bindcontractEndDate" class="form-control" id="bindcontractEndDate"  placeholder="Enter Contract End Date"  min="<?php echo date('Y-m-d'); ?>" >
                                        <div class="error" id="bindcontractEndDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="contractFileName" class="form-label">Contract File <strong style="color:red;">*</strong></label>
                                        <input type="file" name="contractFileName" class="form-control" id="contractFileName"  placeholder="Enter Contract File">
                                        <div class="error" id="contractFileNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                 <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="jobDescriptionFileName" class="form-label">Job Description File <strong style="color:red;">*</strong></label>
                                        <input type="file" name="jobDescriptionFileName" class="form-control" id="jobDescriptionFileName"  placeholder="Enter Job Description File">
                                        <div class="error" id="jobDescriptionFileNameErr" style="color:red;"></div>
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
                                        <label for="certificateFileName" class="form-label">Certificate File <strong style="color:red;">*</strong></label>
                                        <input type="file" name="certificateFileName" class="form-control" id="certificateFileName"  placeholder="Enter Certificate File">
                                        <div class="error" id="certificateFileNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="transcriptFileName" class="form-label">Transcript File <strong style="color:red;">*</strong></label>
                                        <input type="file" name="transcriptFileName" class="form-control" id="transcriptFileName"  placeholder="Enter Transcript file">
                                        <div class="error" id="transcriptFileNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="salaryScaleCode" class="form-label">Salary Scale <strong style="color:red;">*</strong></label>
                                        <select name="salary_scale_id" id="salaryScaleCode" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="salaryScaleCodeErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="deduction" class="form-label">Select Staff Deduction <strong style="color:red;">*</strong></label>
                                <select id="deductionList" class="form-control select2 select2-multiple" data-toggle="select2" data-width="100%" multiple="multiple" data-placeholder="Choose ..." name="deduction[]">

                                </select>
                                <div class="error" id="deductionListErr" style="color:red;"></div>
                            </div>

                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-danger btn-md" data-bs-dismiss="modal">
                                    <i class="fa fa-times-circle" aria-hidden="true"></i> Close
                                </button>
                                &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="addStaffMoreSubmit" data-style="expand-left">
                                    <i class="fa fa-check-circle"></i> Save Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!--start add user allowance detail Modal -->
        <div class="modal fade" id="add-staff-allowance-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Staff Allowance</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorMsg"> <strong>
                            </div>
                        </div><hr>
                        <form role="form" id="addStaffAllowanceForm" enctype="multipart/form-data" method="POST" action="">
                            <input type="hidden" name="allowanceUserId" id="allowanceUserID">
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="bindAllowancePayroll" class="form-label">Payroll No <strong style="color:red;">*</strong></label>
                                        <input type="text" name="bindAllowancePayroll" class="form-control" id="bindAllowancePayroll" readonly>
                                        <div class="error" id="bindAllowancePayrollErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="bindAllowanceLastName" class="form-label">Employee Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="bindAllowanceLastName" class="form-control" id="bindAllowanceLastName" readonly>
                                        <div class="error" id="bindAllowanceLastNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="selectProjectId" class="form-label">Select Project <strong style="color:red;">*</strong></label>
                                        <select name="selectProjectId" id="selectProjectId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectProjectIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="allowancePercent" class="form-label">Allowance Percentage<strong style="color:red;">*</strong></label>
                                        <input type="number" step="any" name="allowancePercent" class="form-control" id="allowancePercent"  placeholder="Enter Allowance Percentage">
                                        <div class="error" id="allowancePercentErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-danger btn-md" data-bs-dismiss="modal">
                                    <i class="fa fa-times-circle" aria-hidden="true"></i> Close
                                </button>
                                &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="addStaffAllowanceSubmit" data-style="expand-left">
                                    <i class="fa fa-check-circle"></i> Save Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- start edit employment modal -->
        <div class="modal fade" id="edit-employment-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit User Account</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindEmploymentModatData">
                                 
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="console-access-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Enable Console Access</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                            <div class='row'>
                                <div class='col-12' style="color:#005cbf;font-size: 15px">
                                    <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                    <strong id="errorMsg"> <strong>
                                </div>
                            </div><hr>
                            <form role="form" id="consoleAccessForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                                
                                <div class="mb-3">
                                    <input type="hidden" name="user_id" id="userId">
                                    <label class="form-label fw-bold">Console password</label>
                                    <div class="form-check">
                                    <input class="form-check-input" type="radio" name="passwordOption" id="autoPassword" checked>
                                    <label class="form-check-label" for="autoPassword">
                                        Autogenerated password
                                    </label>
                                    </div>
                                    <div class="form-check">
                                    <input class="form-check-input" type="radio" name="passwordOption" id="customPassword">
                                    <label class="form-check-label" for="customPassword">
                                        Custom password
                                    </label>
                                    </div>
                                </div>

                                <div id="customPasswordInput" class="mb-3" style="display:none;">

                                    <div class="form-group position-relative">
                                        <input type="password" name="custom_password" class="form-control" placeholder="Enter custom password"
                                            id="customPasswordInputField" required />

                                        <i class="toggle-password fa fa-eye-slash"
                                        style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"
                                        data-target="#customPasswordInputField"></i>
                                    </div>
                                    <div class="error pull-left" id="newPasswordErr" style="color:red;"></div>
                                </div>

                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="forceChangePassword" name="forceChangePassword">
                                    <label class="form-check-label" for="forceChangePassword">
                                    User must create new password at next sign-in<br>
                                    <small class="text-muted">
                                        Users automatically get the
                                        <a href="#" target="_blank">IAMUserChangePassword</a>
                                        policy to allow them to change their own password.
                                    </small>
                                    </label>
                                </div>
                                <div class="text-end">
                                    <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Cancel</button> &nbsp;
                                    <button class="ladda-button btn btn-success btn-md" id="consoleAccessSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Enable console access</button>
                                </div>
                            </form>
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

             document.addEventListener("DOMContentLoaded", function () {
                const toggleIcons = document.querySelectorAll('.toggle-password');

                toggleIcons.forEach(icon => {
                    icon.addEventListener('click', function () {
                        const input = document.querySelector(this.dataset.target);
                        if (input.type === 'password') {
                        input.type = 'text';
                        this.classList.remove('fa-eye-slash');
                        this.classList.add('fa-eye');
                        } else {
                        input.type = 'password';
                        this.classList.remove('fa-eye');
                        this.classList.add('fa-eye-slash');
                        }
                    });
                });
            });

            const autoRadio = document.getElementById('autoPassword');
            const customRadio = document.getElementById('customPassword');
            const customInputDiv = document.getElementById('customPasswordInput');

            autoRadio.addEventListener('change', () => {
                if (autoRadio.checked) {
                customInputDiv.style.display = 'none';
                }
            });

            customRadio.addEventListener('change', () => {
                if (customRadio.checked) {
                customInputDiv.style.display = 'block';
                }
            });

            function userConsoleAccessFunction(userId) { 
                $("#userId").val(userId); 
            }

            $(document).on('click', '#customPasswordInputField', function(e){
                printError("newPasswordErr", "");
            });
            // user employment details validation
            $(document).on('click', '#consoleAccessSubmit', function(e){
                e.preventDefault();

                let flag1 = true;
                let passwordOption = $('input[name="passwordOption"]:checked').attr('id');

                if(passwordOption === 'customPassword') {
                    var newPassword = document.getElementById("customPasswordInputField").value;
                    var regexPassword =  /^(?=.*[0-9])(?=.*[!@#$%^&*])[a-zA-Z0-9!@#$%^&*]{6,16}$/;

                    if(!newPassword)
                    {
                        printError("newPasswordErr", "Please Enter New Password ");
                        flag1 = false;
                    }
                    else if(!regexPassword.test(newPassword))
                    {
                        printError("newPasswordErr", "Weak Password, Please Enter Strong Password");
                        flag1 = false;
                    }
                }

                if(flag1) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let formData = new FormData($('#consoleAccessForm')[0]);
                    $("#overlay").fadeIn(300);

                    $.ajax({
                        url: "{{ route('consoleAccess') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType: false,
                        processData: false,
                        success: function(response){
                            
                            if(response['statusCode'] === 201)
                            {
                                $('#console-access-modal').modal('hide');
                                    swal({
                                    title: "Good job!",
                                    html: true,  // Enable HTML rendering
                                    text: "Staff Account Password reseted Successfully. <br><br> Username: <b>"
                                    + response['username']
                                    + "</b><br> First Time Password: <b>"
                                    + response['password']
                                    + "</b><br><br>"
                                    + "<a href='/exportUserDetails/"
                                    + response['user_id']
                                    + "/"
                                    + response['password']
                                    + "' class='btn btn-warning' "
                                    + "style='padding:10px 15px;color:white;text-decoration:none;background-color:#ffc107;' "
                                    + "target='_blank'>Download Credential</a>",

                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['message'] == 'Phone Number or Email Alread Exist')
                            {
                               $('#console-access-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Phone Number or TIN Number Alread Exist",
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
                                $('#console-access-modal').modal('hide');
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
                            // handle error
                        }
                    });
                }

                return flag1;
            });

            // View all education level and display in form
            $(document).on('click','#addStaffDetails',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let userId = $(this).val(); 
                $("#moreDetailsHiddenUserID").val(userId); 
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

            // View all read only details and display in form
            $(document).on('click','#addStaffDetails',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let userId = $(this).val(); 
                var url= "{{ route('edit-account',':id') }}";
                urls = url.replace(':id',userId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        
                        $("#bindLastName").val(response[0][0]['first_name'] + ' ' + response[0][0]['middle_name'] + ' ' + response[0][0]['last_name']);
                        $("#bindPayroll").val(response[0][0]['payroll_no']); 
                        $("#bindcontractEndDate").val(response[0][0]['contract_end_date']); 
                        // $("#bindEmail").val(response[0][0]['email']); 
                        $("#employmentType").val(response[0][0]['employment_type_name']); 
                        
                    },
                    error: function (response){
                    }
                });
            });

            // View all Deduction and display in form
            $(document).on('click','#addStaffDetails',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getTaxDeduction",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        console.log(response);
                        var temp = '';
                        temp +="<select class=\"form-control select2 select2-multiple\" data-toggle=\"select2\" data-width=\"100%\" multiple=\"multiple\" data-placeholder=\"Choose ...\" name=\"deduction[]\">"
                            temp +="<optgroup label=\"Select Deduction\">";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['tax_deduction_id']+"\">"+ response[prop]['tax_deduction_name'] +" - "+response[prop]['deduction_percent']+"%</option>";
                                });
                            temp +="</optgroup>";
                        temp +="</select>";
                        $("select#deductionList").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all role and display in form
            $(document).on('click','#addUser',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getRole",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Roles</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['id']+"\">"+ response[prop]['name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectroleName").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all employment type and display in form
            $(document).on('click','#addUser',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getEmploymenttype",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Employment Type</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['employment_type_id']+"\">"+ response[prop]['employment_type_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectEmployemntType").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all Organization and display in form
            $(document).on('click','#addUser',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getOrganization",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Organization</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['organization_id']+"\">"+ response[prop]['organization_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectOrganizationArea").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all salary Scale and display in form
            $(document).on('click','#addStaffDetails',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getSalaryScale",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" name=\"salary_scale_id\"data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Salry Scale</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['salary_scale_id']+"\">"+ response[prop]['scale_code'] +" - "+ response[prop]['education_level_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#salaryScaleCode").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // Open modal and fetch data
            $(document).on('click', '#assignFundSource', function () {
                let userId = $(this).val(); 
                $("#hiddenUserID").val(userId); 

                $.ajax({
                    url: "/getOrganizationFundSource",
                    type: "GET",
                    dataType: 'json',
                    success: function (response) {
                        let options = '<option value="" selected disabled>Select Fund Source</option>';
                        $.each(response, function (index, item) {
                            options += `<option value="${item.fund_source_id}">${item.source_name}</option>`;
                        });

                        $("select#selectAssignFundSource").html(options);
                    },
                    error: function () {
                        console.error("Failed to fetch fund sources.");
                    }
                });
            });

            // View all staff read only and display in form
            $(document).on('click','#addStaffAllowances',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let userId = $(this).val(); 
                var url= "{{ route('edit-account',':id') }}";
                urls = url.replace(':id',userId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        
                        $("#bindAllowanceLastName").val(response[0][0]['first_name'] + ' ' + response[0][0]['middle_name'] + ' ' + response[0][0]['last_name']);
                        $("#bindAllowancePayroll").val(response[0][0]['payroll_no']); 
                        $("#allowanceUserID").val(userId); 
                        
                    },
                    error: function (response){
                    }
                });
            });

            // View all staff project and display in form
            $(document).on('click','#addStaffAllowances',function(){
                var userId =$(this).val();
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('getStaffProject',':id') }}";
                urls = url.replace(':id',userId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\" >";
                        temp +="<option value=\"\" selected disabled >Select Project</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['project_id']+"\">"+ response[prop]['project_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectProjectId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $('#assign-fund-source-modal').on('shown.bs.modal', function () {
                $(this).focus();
            });

            // assign fundsource details validation
            $(document).on('click', '#assignFundSourceSubmit', function(e){
                e.preventDefault();

                var selectAssignFundSource = document.getElementById("selectAssignFundSource").value;
                var hiddenUserID = document.getElementById("hiddenUserID").value;

                flag1 = true;

                if(selectAssignFundSource == "")
                {
                    printError("firstErr", "Please Select Fund Source *");
                    flag1 = false;
                }

                if(flag1 == true) 
                {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#assignFundSourceForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "{{ route('assignUserFundSource') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#assign-fund-source-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Staff Assigned Fund Source Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#assign-fund-source-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#users-modal').modal('hide');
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

            // view current place of work according to selected category
            $(document).on('change','#selectOrganizationArea',function(){
                var organizationId =$(this).val();
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('getDepartmentFromOrganization',':id') }}";
                urls = url.replace(':id',organizationId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Working Area</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['admin_hierarchy_id']+"\">"+ response[prop]['admin_hierarchy_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectWorkingArea").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View Fund Source
            $(document).on('change', '#selectroleName', function () {
                var roleName = $(this).val();
                let _token = $('meta[name="csrf-token"]').attr('content');

                // Show fund source input only for specific roles
                if (
                    roleName === '71' ||
                    roleName === '60' ||
                    roleName === '39'||
                    roleName === '30' ||
                    roleName === '21' ||
                    roleName === '11' || 
                    roleName === '72'
                ) {
                    var fundSourceBind = document.getElementById("fundSourceBind");
                    fundSourceBind.style.display = "block";

                    var url = "{{ route('getFundSource') }}";

                    $.ajax({
                        url: url,
                        type: "GET",
                        dataType: 'json',
                        success: function (response) {
                            var temp = '';
                            temp += "<div class='col-12'>";
                            temp += "<div class=\"mb-3\">";
                            temp += "<label for=\"selectFundSource\" class=\"form-label\">Fund Source <strong style=\"color:red;\">*</strong></label>";
                            temp += "<select id=\"selectFundSource\" name=\"selectFundSource\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                            temp += "<option value=\"\" selected disabled>Select Fund Source</option>";

                            $.each(response, function (index, value) {
                                temp += "<option value=\"" + value.fund_source_id + "\">" + value.source_name + "</option>";
                            });

                            temp += "</select>";
                            temp += "<div class=\"error\" id=\"selectFundSourceErr\" style=\"color:red;\"></div>";
                            temp += "</div>";
                            temp += "</div>";

                            $("div#fundSourceBind").html(temp);
                            $('#selectFundSource').select2({
                                width: '100%'
                            });
                        },
                        error: function (xhr) {
                            console.error("Failed to load fund sources.");
                        }
                    });
                } else {
                    document.getElementById("fundSourceBind").style.display = "none";
                }
            });


            $(document).on('click', '#firstName', function(e){
                printError("firstErr", "");
            });
            $(document).on('click', '#middleName', function(e){
                printError("middleErr", "");
            });
            $(document).on('click', '#lastName', function(e){
                printError("lastErr", "");
            });
            $(document).on('click', '#addressName', function(e){
                printError("addressNameErr", "");
            });
            $(document).on('click', '#emailName', function(e){
                printError("emailErr", "");
            });
            $(document).on('click', '#dobName', function(e){
                printError("dobErr", "");
            });
            $(document).on('click', '#titleName', function(e){
                printError("titleErr", "");
            });
            $(document).on('click', '#phoneNo', function(e){
                printError("phoneNoErr", "");
            });
            $(document).on('change', '#selectWorkingArea', function(e){
                printError("selectWorkingAreaErr", "");
            });
            $(document).on('change', '#selectroleName', function(e){
                printError("userRoleErr", "");
            });
            $(document).on('change', '#selectGender', function(e){
                printError("selectGenderErr", "");
            });
            $(document).on('change', '#selectOrganizationArea', function(e){
                printError("selectOrganizationAreaErr", "");
            });
            $(document).on('change', '#employmentDate', function(e){
                printError("employmentDateErr", "");
            });
            $(document).on('change', '#selectEmployemntType', function(e){
                printError("selectEmployemntTypeErr", "");
            });
            $(document).on('click', '#contractEndDate', function(e){
                printError("contractEndDateErr", "");
            });

            // User details validation
            $(document).on('click', '#accountSubmit', function(e){
                e.preventDefault();

                var firstname = document.getElementById("firstName").value;
                var middlename = document.getElementById("middleName").value;
                var lastname = document.getElementById("lastName").value;
                var addressname = document.getElementById("addressName").value;
                var emailname = document.getElementById("emailName").value;
                var dobname = document.getElementById("dobName").value;
                var titlename = document.getElementById("titleName").value;
                var phoneno = document.getElementById("phoneNo").value;
                var selectWorkingArea = document.getElementById("selectWorkingArea").value;
                var selectrolename = document.getElementById("selectroleName").value;
                var selectGender = document.getElementById("selectGender").value;
                var selectOrganizationArea = document.getElementById("selectOrganizationArea").value;
                var employmentDate = document.getElementById("employmentDate").value;
                var selectEmployemntType = document.getElementById("selectEmployemntType").value;
                var contractEndDate = document.getElementById("contractEndDate").value;

                if(selectrolename === '71' ||
                selectrolename=== '60' ||
                selectrolename === '39'||
                selectrolename === '30' ||
                selectrolename === '21' ||
                selectrolename === '11' || 
                selectrolename === '72')
                {
                    var selectFundSource = document.getElementById("selectFundSource").value;
                }
                else{
                     var selectFundSource = 'null';
                }

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 =
                    flag11 = flag12 = flag13 = flag14 = flag15 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regex = /^[a-z A-Z']{3,25}$/;

                if(firstname == "")
                {
                    printError("firstErr", "Please Enter First Name *");
                    flag1 = false;
                }
                else if(regex.test(firstname) === false)
                {
                    printError("firstErr", "First Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(middlename == "")
                {
                    printError("middleErr", "Please Enter Middle Name *");
                    flag2 = false;
                }
                else if(regex.test(middlename) === false)
                {
                    printError("middleErr", "Middle Name Does not Contain Number *");
                    flag2 = false;
                }
                else if(lastname == "")
                {
                    printError("lastErr", "Please Enter Last Name *");
                    flag3 = false;
                }
                else if(regex.test(lastname) === false)
                {
                    printError("lastErr", "Last Name Does not Contain Number *");
                    flag3 = false;
                }
                else if(selectGender == "")
                {
                    printError("selectGenderErr", "Please Select Gender *");
                        flag4 = false;
                }
                else if(addressname == "")
                {
                    printError("addressNameErr", "Please Enter Address Name *");
                    flag5 = false;
                }
                else if(regex.test(addressname) === false)
                {
                    printError("addressNameErr", "Address Name Does not Contain Number *");
                    flag5 = false;
                }
                else if(phoneno == "")
                {
                    printError("phoneNoErr", "Please Enter Phone No *");
                    flag6= false;
                }
                else if(regexPhone.test(phoneno) === false && regexPhone1.test(phoneno) === false) {
                    printError("phoneNoErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag6= false;
                }
                else if(emailname == "")
                {
                    printError("emailErr", "Please Enter Email Address *");
                    flag7 = false;
                }
                else if(regexemail.test(emailname) === false)
                {
                    printError("emailErr", "Invalid Email Address *");
                    flag7 = false;
                }
                else if(dobname == "")
                {
                        printError("dobErr", "Please Select Date Of Birth *");
                        flag8 = false;
                }
                else if(selectEmployemntType == "")
                {
                    printError("selectEmployemntTypeErr", "Please Select Atleast One Employemnt Type *");
                        flag9 = false;
                }
                else if(employmentDate == "")
                {
                        printError("employmentDateErr", "Please Select Employment Date *");
                        flag10 = false;
                }
                else if(contractEndDate == "")
                {
                    printError("contractEndDateErr", "Please Enter Contract End Date *");
                    flag15 = false;
                }
                else if(titlename == "")
                {
                    printError("titleErr", "Please Enter Title Name *");
                    flag11 = false;
                }
                else if(regex.test(titlename) === false)
                {
                    printError("titleErr", "Title Name Does not Contain Number *");
                    flag11 = false;
                }
                else if(selectOrganizationArea == "")
                {
                    printError("selectOrganizationAreaErr", "Please Select Organization *");
                        flag12 = false;
                }
                else if(selectWorkingArea == "")
                {
                    printError("selectWorkingAreaErr", "Please Select Atleast One Working Area *");
                        flag13 = false;
                }
                else if(selectrolename == "")
                {
                    printError("userRoleErr", "Please Select Atleast One Role *");
                        flag14 = false;
                }
                

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true && flag8 == true && flag9 == true && flag10 == true && flag11 == true && flag12 == true&& flag13 == true && flag14 == true  && flag15 == true) {
                    
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#userForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "{{ route('insert-account') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#users-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Staff Account Saved Successfully, Your First Time Password: "+response['password'],
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['message'] == 'Phone Number or Email Alread Exist')
                            {
                                $('#users-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Phone Number or TIN Number Alread Exist",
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
                                $('#users-modal').modal('hide');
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

            //user edit data
            function userEditFunction(roleID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('edit-account',':id') }}";
                urls = url.replace(':id',roleID);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    // data: {roleID:roleID,_token},
                    success: function(response){
                        var temp = '';
                        if(response[4]['statusCode'] === 200){
                            temp +="<div class=\"modal-body\">";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                                        temp +="<strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>";
                                        temp +="<strong id=\"errorMsg\"> <strong>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<hr>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<input type=\"hidden\" name=\"user_id\" id=\"staffId\" value=\""+response[0][0]['id'] +"\">";
                                            temp +="<input type=\"hidden\" name=\"editSelectOrganizationArea\" id=\"editSelectOrganizationArea\" value=\""+response[0][0]['organization_id'] +"\">";

                                            temp +="<label for=\"first_name\" class=\"form-label\">First Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"first_name\" class=\"form-control\" id=\"editFirstName\"  placeholder=\"Enter First name\" value=\""+response[0][0]['first_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editFirstNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"middle_name\" class=\"form-label\">Middle Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"middle_name\" class=\"form-control\" id=\"editMiddleName\"  placeholder=\"Enter Middle name\" value=\""+response[0][0]['middle_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editMiddleNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"last_name\" class=\"form-label\">Last Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"last_name\" class=\"form-control\" id=\"editLastName\"  placeholder=\"Enter Last name\" value=\""+response[0][0]['last_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editLastNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"adress\" class=\"form-label\">Address <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"adress\" class=\"form-control\" id=\"editAdresstName\"  placeholder=\"Enter Address\" value=\""+response[0][0]['address'] +"\">";
                                            temp +="<div class=\"error\" id=\"editAdresstNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"email\" class=\"form-label\">Email <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"email\" class=\"form-control\" id=\"editEmailName\"  placeholder=\"Enter Email\" value=\""+response[0][0]['email'] +"\">";
                                            temp +="<div class=\"error\" id=\"editEmailNameErr\" style=\"color:red;\"></div>";
                                            temp +="<div class=\"error\" id=\"editEmailBackErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"dob_name\" class=\"form-label\">DOB <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"date\" name=\"dob_name\" class=\"form-control\" id=\"editDobName\"  placeholder=\"Enter DOB\" value=\""+response[0][0]['date_of_birth'] +"\">";
                                            temp +="<div class=\"error\" id=\"editDobNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editSelectGender\" class=\"form-label\">Gender <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select id=\"editSelectGender\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                            temp +="<option value=\""+response[0][0]['gender']+"\">"+ response[0][0]['gender'] +"</option>";
                                                if(response[0][0]['gender'] === 'Male')
                                                {
                                                    temp +="<option value=\"Female\">Female</option>";
                                                }
                                                else{
                                                    temp +="<option value=\"Male\">Male</option>";
                                                }
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editSelectGenderErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"phone_no\" class=\"form-label\">Phone No <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"phone_no\" class=\"form-control\" id=\"editPhoneNo\"  placeholder=\"Enter Phone No\" value=\""+response[0][0]['phone_no'] +"\">";
                                            temp +="<div class=\"error\" id=\"editPhoneNoErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"title_name\" class=\"form-label\">Title Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"title_name\" class=\"form-control\" id=\"editTitleName\"  placeholder=\"Enter Title name\" value=\""+response[0][0]['title'] +"\">";
                                            temp +="<div class=\"error\" id=\"editTitleNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"employment_date\" class=\"form-label\">Employment Date<strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"date\" name=\"employment_date\" class=\"form-control\" id=\"editEmploymentDate\"  placeholder=\"Enter Employment Date\" value=\""+response[0][0]['employment_date'] +"\">";
                                            temp +="<div class=\"error\" id=\"editEmploymentDateErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"contract_end_date\" class=\"form-label\">Contract End Date<strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"date\" name=\"contract_end_date\" class=\"form-control\" id=\"editContractEndDate\"  placeholder=\"Enter Contract End Date\" value=\""+response[0][0]['contract_end_date'] +"\">";
                                            temp +="<div class=\"error\" id=\"editContractEndDateErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editSelectEmployemntType\" class=\"form-label\">Employemnt Type <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select id=\"editSelectEmployemntType\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                temp +="<option value=\""+response[0][0]['employment_type_id']+"\">"+ response[0][0]['employment_type_name'] +"</option>";
                                                $.each(response[1], function(prop, value) {
                                                    if(response[0][0]['employment_type_id'] !== response[1][prop]['employment_type_id']){
                                                        temp +="<option value=\""+response[1][prop]['employment_type_id']+"\">"+ response[1][prop]['employment_type_name'] +"</option>"; 
                                                    }
                                                });
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editSelectEmployemntTypeErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editSelectWorkingArea\" class=\"form-label\">Working Area <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select id=\"editSelectWorkingArea\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                temp +="<option value=\""+response[0][0]['admin_hierarchy_id']+"\">"+ response[0][0]['admin_hierarchy_name'] +"</option>";
                                                $.each(response[2], function(prop, value) {
                                                    if(response[0][0]['admin_hierarchy_id'] !== response[2][prop]['admin_hierarchy_id']){
                                                        temp +="<option value=\""+response[2][prop]['admin_hierarchy_id']+"\">"+ response[2][prop]['admin_hierarchy_name'] +"</option>"; 
                                                    }
                                                });
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editSelectWorkingAreaErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"name\" class=\"form-label\">Role Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select id=\"editSelectroleName\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                            temp +="<option value=\""+response[0][0]['role_id']+"\">"+ response[0][0]['name'] +"</option>";
                                                $.each(response[3], function(prop, value) {
                                                    if(BigInt(response[0][0]['role_id']) !== BigInt(response[3][prop]['id'])){
                                                        temp +="<option value=\""+response[3][prop]['id']+"\">"+ response[3][prop]['name'] +"</option>";
                                                    }
                                                });
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editSelectroleNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                if(response[0][0]['role_id'] === 71 ||
                                response[0][0]['role_id']=== 60 ||
                                response[0][0]['role_id'] === 39||
                                response[0][0]['role_id'] === 30 ||
                                response[0][0]['role_id'] === 21 ||
                                response[0][0]['role_id'] === 11 || 
                                response[0][0]['role_id'] === 72)
                                {
                                    temp +="<div class=\"row\" id=\"editFundSourceBind\">";
                                        temp += "<div class='col-12'>";
                                            temp += "<div class=\"mb-3\">";
                                                temp += "<label for=\"editSelectFundSource\" class=\"form-label\">Fund Source <strong style=\"color:red;\">*</strong></label>";
                                                temp += "<select id=\"editSelectFundSource\" name=\"editSelectFundSource\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp += "<option value=\"" + response[0][0]['fund_source_id'] + "\">" + response[0][0]['source_name'] + "</option>";
                                                    $.each(response[5], function (index, value) {
                                                        if(response[0][0]['fund_source_id'] === value.fund_source_id ){

                                                        }
                                                        else{
                                                            temp += "<option value=\"" + value.fund_source_id + "\">" + value.source_name + "</option>";
                                                        }
                                                    });
                                                temp += "</select>";
                                                temp += "<div class=\"error\" id=\"editSelectFundSourceErr\" style=\"color:red;\"></div>";
                                            temp += "</div>";
                                        temp += "</div>";
                                    temp +="</div>";
                                }
                               
                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editAccountSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                    },
                    error: function (response){
                    }
                });

            }

            $(document).on('click', '#editFirstName', function(e){
                printError("editFirstNameErr", "");
            });
            $(document).on('click', '#editMiddleName', function(e){
                printError("editMiddleNameErr", "");
            });
            $(document).on('click', '#editLastName', function(e){
                printError("editLastNameErr", "");
            });
            $(document).on('change', '#editAdresstName', function(e){
                printError("editAdresstNameErr", "");
            });
            $(document).on('click', '#editEmailName', function(e){
                printError("editEmailNameErr", "");
            });
            $(document).on('click', '#editDobName', function(e){
                printError("editDobNameErr", "");
            });
            $(document).on('click', '#editTitleName', function(e){
                printError("editTitleNameErr", "");
            });
            $(document).on('click', '#editPhoneNo', function(e){
                printError("editPhoneNoErr", "");
            });
            $(document).on('click', '#editEmploymentDate', function(e){
                printError("editEmploymentDateErr", "");
            });
            $(document).on('change', '#editSelectroleName', function(e){
                printError("editSelectroleNameErr", "");
            });
            $(document).on('change', '#editSelectGender', function(e){
                printError("editSelectGenderErr", "");
            });
            $(document).on('change', '#editSelectEmployemntType', function(e){
                printError("editSelectEmployemntTypeErr", "");
            });
            $(document).on('change', '#editSelectWorkingArea', function(e){
                printError("editSelectWorkingAreaErr", "");
            });
            $(document).on('click', '#editContractEndDate', function(e){
                printError("editContractEndDateErr", "");
            });
            
            //Update User details validation
            $(document).on('click', '#editAccountSubmit', function(e){
                e.preventDefault();
                var staffId = document.getElementById("staffId").value;
                var firstname = document.getElementById("editFirstName").value;
                var middlename = document.getElementById("editMiddleName").value;
                var lastname = document.getElementById("editLastName").value;
                var adressname = document.getElementById("editAdresstName").value;
                var emailname = document.getElementById("editEmailName").value;
                var dobname = document.getElementById("editDobName").value;
                var titlename = document.getElementById("editTitleName").value;
                var phoneno = document.getElementById("editPhoneNo").value;
                var employmentDate = document.getElementById("editEmploymentDate").value;
                var selectrolename = document.getElementById("editSelectroleName").value;
                var selectEmployemntType = document.getElementById("editSelectEmployemntType").value;
                var selectGender = document.getElementById("editSelectGender").value;
                var selectWorkingArea = document.getElementById("editSelectWorkingArea").value;
                var selectOrganizationArea = document.getElementById("editSelectOrganizationArea").value;
                var contractEndDate = document.getElementById("editContractEndDate").value;

                if(selectrolename === '71' ||
                selectrolename=== '60' ||
                selectrolename === '39'||
                selectrolename === '30' ||
                selectrolename === '21' ||
                selectrolename === '11' || 
                selectrolename === '72')
                {
                    var selectFundSource = document.getElementById("editSelectFundSource").value;
                }
                else{
                    // alert('else block '+ selectrolename);
                    var selectFundSource = 'null';
                }

                // alert('view selected fundsource '+selectFundSource);
                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 =
                    flag11 = flag12 = flag13 = flag14 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regex = /^[a-z A-Z']{3,25}$/;

                if(firstname == "")
                {
                    printError("editFirstNameErr", "Please Enter First Name *");
                    flag1 = false;
                }
                else if(regex.test(firstname) === false)
                {
                    printError("editFirstNameErr", "First Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(middlename == "")
                {
                    printError("editMiddleNameErr", "Please Enter Middle Name *");
                    flag2 = false;
                }
                else if(regex.test(middlename) === false)
                {
                    printError("editMiddleNameErr", "Middle Name Does not Contain Number *");
                    flag2 = false;
                }
                else if(lastname == "")
                {
                    printError("editLastNameErr", "Please Enter Last Name *");
                    flag3 = false;
                }
                else if(regex.test(lastname) === false)
                {
                    printError("editLastNameErr", "Last Name Does not Contain Number *");
                    flag3 = false;
                }
                else if(adressname == "")
                {
                    printError("editAdresstNameErr", "Please Enter Address Name *");
                    flag4 = false;
                }
                else if(regex.test(adressname) === false)
                {
                    printError("editAdresstNameErr", "Address Name Does not Contain Number *");
                    flag4 = false;
                }
                else if(emailname == "")
                {
                    printError("editEmailNameErr", "Please Enter Email Address *");
                    flag5 = false;
                }
                else if(regexemail.test(emailname) === false)
                {
                    printError("editEmailNameErr", "Invalid Email Address *");
                    flag5 = false;
                }
                else if(dobname == "")
                {
                        printError("editDobNameErr", "Please Select Date Of Birth *");
                        flag6 = false;
                }
                else if(selectGender == "")
                {
                    printError("editSelectGenderErr", "Please Select Gender *");
                        flag7 = false;
                }
                else if(phoneno == "")
                {
                    printError("editPhoneNoErr", "Please Enter Phone No *");
                    flag8= false;
                }
                else if(regexPhone.test(phoneno) === false && regexPhone1.test(phoneno) === false) {
                   
                    printError("editPhoneNoErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag8= false;
                }
                else if(titlename == "")
                {
                    printError("editTitleNameErr", "Please Enter Title Name *");
                    flag9 = false;
                }
                else if(regex.test(titlename) === false)
                {
                    printError("editTitleNameErr", "Title Name Does not Contain Number *");
                    flag9 = false;
                }
                else if(employmentDate == "")
                {
                        printError("editEmploymentDateErr", "Please Select Employment Date *");
                        flag10 = false;
                }
                else if(contractEndDate == "")
                {
                    printError("editContractEndDateErr", "Please Enter Contract End Date *");
                    flag14 = false;
                }
                else if(selectEmployemntType == "")
                {
                    printError("editSelectEmployemntTypeErr", "Please Select Employemnt Type *");
                        flag11 = false;
                }
                else if(selectWorkingArea == "")
                {
                    printError("selectWorkingAreaErr", "Please Select Working Area *");
                        flag13 = false;
                }
                else if(selectrolename == "")
                {
                    printError("editSelectroleNameErr", "Please Select Atlist One Role *");
                        flag12 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true && flag8 == true && flag9 == true && flag10 == true && flag11 == true && flag12 == true && flag13 == true  && flag14 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    var url= "{{ route('update-account',':id') }}";
                    urls = url.replace(':id',staffId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {firstname:firstname,middlename:middlename,lastname:lastname,adressname:adressname,emailname:emailname,dobname:dobname,titlename:titlename,phoneno:phoneno,selectrolename:selectrolename,employmentDate:employmentDate,contractEndDate:contractEndDate,selectEmployemntType:selectEmployemntType,selectGender:selectGender,selectOrganizationArea:selectOrganizationArea,selectWorkingArea:selectWorkingArea,selectFundSource:selectFundSource,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] === 201)
                            {
                                $('#edit-users-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Staff Account Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#edit-users-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Serve Error, Some Data Alread Exist",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 401)
                            {
                                $('#edit-users-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are Not Authorized",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="Email Address Already Exist";
                                temp+="</div>";
                                $("#editEmailBackErr").html(temp);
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

            // UnBlock user or deleted
            function userUnBlockFunction(staffID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('activate-account',':id') }}";
                url = url.replace(':id',staffID);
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
                                url:url,
                                dataType: 'json',
                                data:{_token, staffID:staffID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "User Account Activated Successfully !.",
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

            //Reset Password
            function resetPassword(user_id) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                swal({
                title: "Are you sure?",
                text: "You want To Resend This User Password?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#0275d8",
                confirmButtonText: "Yes, Reset !",
                cancelButtonText: "No, Cancel !",
                closeOnConfirm: false,
                closeOnCancel: false
                },
                function(isConfirm){
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ route('resetPassword') }}",
                            type: "POST",
                            dataType: "html",
                            data: {user_id: user_id,_token},
                            success: function(response){

                                swal({
                                    title: "Successfully! New Password Is:",
                                    text: response,
                                    type: "success"
                                },function(isConfirm){
                                    if (isConfirm) {
                                        // window.location.href='/pendingMember';
                                    }
                                });
                            },
                            error: function(response) {
                            }
                        });
                    }else{
                        swal("Cancelled", "You Cencel To Reset Password", "error");

                    }
                })
            }

            //Delete Staff Deduction 
            function deleteDeduction(staffDeductionId) {
                $('#view-staff-more-details-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');
                swal({
                title: "Are you sure?",
                text: "You want to deleted the deduction !",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, Delete !",
                cancelButtonText: "No, cancel !",
                inputPlaceholder: "Reason for Delete",
                closeOnConfirm: false,
                closeOnCancel: true
                },
                function(comment){
                    if (comment == "" || comment == null) {
                        swal.showInputError("You need to provide a reason for denying");
                        return false;
                    }else if (comment.length > 80) {
                        swal.showInputError("You must not exeed 80 character");
                        return false;
                    }else{
                        $.ajax({
                            url: "{{ route('deleteStaffDeduction') }}",
                            type: "POST",
                            dataType: "html",
                            data: {staffDeductionId: staffDeductionId, comment:comment,_token},
                            success: function(response){
                                if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Denied !",
                                        text: "The staff deduction has been deleted successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                    });
                                }else if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Denied !",
                                        text: "The staff deduction has been deleted successfully.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                    });
                                }
                                else
                                {
                                    swal("Error", "Failed to deny the staff deduction", "error");
                                }
                            },
                            error: function(response) {
                            }
                        });
                    }
                })
            }

            //Delete Staff Allowance 
            function deleteStipend(staffStipendId) {
                $('#view-staff-more-details-model').modal('hide');
                let _token = $('meta[name="csrf-token"]').attr('content');
                swal({
                title: "Are you sure?",
                text: "You want to deleted the Allowance !",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, Delete !",
                cancelButtonText: "No, cancel !",
                inputPlaceholder: "Reason for Delete",
                closeOnConfirm: false,
                closeOnCancel: true
                },
                function(comment){
                    if (comment == "" || comment == null) {
                        swal.showInputError("You need to provide a reason for denying");
                        return false;
                    }else if (comment.length > 80) {
                        swal.showInputError("You must not exeed 80 character");
                        return false;
                    }else{
                        $.ajax({
                            url: "{{ route('deleteStaffAllowance') }}",
                            type: "POST",
                            dataType: "html",
                            data: {staffStipendId: staffStipendId, comment:comment,_token},
                            success: function(response){
                                if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Denied !",
                                        text: "The staff allowance has been deleted successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                    });
                                }else if(response === '{"statusCode":201}')
                                {
                                    swal({
                                        title: "Denied !",
                                        text: "The staff allowance has been deleted successfully.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                    });
                                }
                                else
                                {
                                    swal("Error", "Failed to deny the staff allowance", "error");
                                }
                            },
                            error: function(response) {
                            }
                        });
                    }
                })
            }

            $(document).on('change', '#selectEducationLevelId', function(e){
                printError("selectEducationLevelIdErr", "");
            });
            $(document).on('change', '#selectWorkingStatus', function(e){
                printError("selectWorkingStatusErr", "");
            });
            $(document).on('click', '#contractFileName', function(e){
                printError("contractFileNameErr", "");
            });
            $(document).on('click', '#jobDescriptionFileName', function(e){
                printError("jobDescriptionFileNameErr", "");
            });
            $(document).on('click', '#certificateFileName', function(e){
                printError("certificateFileNameErr", "");
            });
            $(document).on('click', '#transcriptFileName', function(e){
                printError("transcriptFileNameErr", "");
            });
            $(document).on('change', '#salaryScaleCode', function(e){
                printError("salaryScaleCodeErr", "");
            });
            $(document).on('change', '#bindcontractEndDate', function(e){
                printError("bindcontractEndDateErr", "");
            });

            // user employment details validation
            $(document).on('click', '#addStaffMoreSubmit', function(e){
                e.preventDefault();

                var selectWorkingStatus = document.getElementById("selectWorkingStatus").value;
                var selectEducationLevelId = document.getElementById("selectEducationLevelId").value;
                var contractFileName = document.getElementById("contractFileName").value;
                var jobDescriptionFileName = document.getElementById("jobDescriptionFileName").value;
                var certificateFileName = document.getElementById("certificateFileName").value;
                var transcriptFileName = document.getElementById("transcriptFileName").value;
                var salaryScaleCode = document.getElementById("salaryScaleCode").value;
                var contractEndDate = document.getElementById("bindcontractEndDate").value;

                let flag15 = flag16 = flag17 = flag18 = flag19 = flag20 =
                    flag21 = flag22 = flag23 = true;

                var regexPdf = [".pdf", ".pdf"];
                var regexPng = [".png", ".jpeg"];

                contractFileNamePdf = contractFileName.substring(contractFileName.lastIndexOf('.'));
                jobDescriptionFileNamePdf = jobDescriptionFileName.substring(jobDescriptionFileName.lastIndexOf('.'));
                certificateFileNamePdf = certificateFileName.substring(certificateFileName.lastIndexOf('.'));
                transcriptFileNamePdf = transcriptFileName.substring(transcriptFileName.lastIndexOf('.'));

                if(selectWorkingStatus == "")
                {
                    printError("selectWorkingStatusErr", "Please Select Working Status *");
                    flag15 = false;
                }
                else if(contractEndDate == "")
                {
                    printError("bindcontractEndDateErr", "Please Select COntract End Date  *");
                    flag23 = false;
                }

                if(contractFileNamePdf == "")
                {
                    printError("contractFileNameErr", "Please Upload Contract file*");
                    flag16 = false;
                }
                else if(regexPdf.indexOf(contractFileNamePdf) < 0)
                {
                    printError("contractFileNameErr", "Upload file extension is Invalid, Pleease Upload pdf file*");
                    flag16 = false;
                }
                else if(contractFileNamePdf != ""){
                    let files=$('#contractFileName')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("contractFileNameErr", "Uploaded file exceed maximum size 1MB"); 
                            flag16 = false;
                        }
                    } 
                }

                if(jobDescriptionFileNamePdf == "")
                {
                    printError("jobDescriptionFileNameErr", "Please Upload Job Description file*");
                    flag17 = false;
                }
                else if(regexPdf.indexOf(jobDescriptionFileNamePdf) < 0)
                {
                    printError("jobDescriptionFileNameErr", "Upload file extension is Invalid, Pleease Upload pdf file*");
                    flag17 = false;
                }
                else if(jobDescriptionFileNamePdf != ""){
                    let files=$('#jobDescriptionFileName')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("jobDescriptionFileNameErr", "Uploaded file exceed maximum size 1MB"); 
                            flag17 = false;
                        }
                    } 
                }

                if(selectEducationLevelId == "")
                {
                    printError("selectEducationLevelIdErr", "Please Select Education Level *");
                        flag19 = false;
                }
                else if(salaryScaleCode == "")
                {
                    printError("salaryScaleCodeErr", "Please Enter High Education Deduction Percentage *");
                        flag22 = false;
                }

                if(certificateFileNamePdf == "")
                {
                    printError("certificateFileNameErr", "Please Select Contract file*");
                    flag20 = false;
                }
                else if(regexPdf.indexOf(certificateFileNamePdf) < 0)
                {
                    printError("certificateFileNameErr", "Upload file extension is Invalid, Pleease Upload pdf file*");
                    flag20 = false;
                }
                else if(certificateFileNamePdf != ""){
                    let files=$('#certificateFileName')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("certificateFileNameErr", "Uploaded file exceed maximum size 1MB"); 
                            flag20 = false;
                        }
                    } 
                }

                if(transcriptFileNamePdf == "")
                {
                    printError("transcriptFileNameErr", "Please Upload Transcript file*");
                    flag21 = false;
                }
                else if(regexPdf.indexOf(transcriptFileNamePdf) < 0)
                {
                    printError("transcriptFileNameErr", "Upload file extension is Invalid, Pleease Upload pdf file*");
                    flag21 = false;
                }
                else if(transcriptFileNamePdf != ""){
                    let files=$('#transcriptFileName')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("transcriptFileNameErr", "Uploaded file exceed maximum size 1MB"); 
                            flag21 = false;
                        }
                    } 
                }

                if(flag15 == true && flag16 == true && flag17 == true && flag19 == true && flag20 == true && flag21 == true && flag22 == true && flag23 == true) {
                    
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#addStaffDetailForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "{{ route('addStaffMoreDetail') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#add-staff-detail-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Staff Detail Added Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 400)
                            {
                                $('#add-staff-detail-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "No Data Found",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#add-staff-detail-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Serve Error, Please Contact System Administrator",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#add-staff-detail-modal').modal('hide');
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

            $(document).on('click', '#allowancePercent', function(e){
                printError("allowancePercentErr", "");
            });
            $(document).on('change', '#selectProjectId', function(e){
                printError("selectProjectIdErr", "");
            });

            // user allowance details validation
            $(document).on('click', '#addStaffAllowanceSubmit', function(e){
                e.preventDefault();
                var allowancePercent = document.getElementById("allowancePercent").value;
                var selectProjectId = document.getElementById("selectProjectId").value;

                let flag1 = flag2 = true;

                if(selectProjectId == "")
                {
                    printError("selectProjectIdErr", "Please Select Project *");
                    flag1 = false;
                }
                else if(allowancePercent == "")
                {
                    printError("allowancePercentErr", "Please Enter Allowance Percentage *");
                    flag2 = false;
                }

                if(flag1 == true && flag2 == true) {
                    
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#addStaffAllowanceForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "{{ route('addStaffAllowance') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#add-staff-allowance-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Staff Allowance Added Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 400)
                            {
                                $('#add-staff-allowance-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "No Data Found",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#add-staff-allowance-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Serve Error, Please Contact System Administrator",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#add-staff-allowance-modal').modal('hide');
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

            //employment edit data
            function employmentEditFunction(staffId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('getEditStaffEmployment',':id') }}";
                urls = url.replace(':id',staffId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    // data: {roleID:roleID,_token},
                    success: function(response){
                        var temp = '';
                        if(response[4]['statusCode'] === 200){
                            temp +="<div class=\"modal-body\">";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                                        temp +="<strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>";
                                        temp +="<strong id=\"errorMsg\"> <strong>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<hr>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<input type=\"hidden\" name=\"user_id\" id=\"staffId\" value=\""+response[0][0]['id'] +"\">";
                                            temp +="<input type=\"hidden\" name=\"editSelectOrganizationArea\" id=\"editSelectOrganizationArea\" value=\""+response[0][0]['organization_id'] +"\">";

                                            temp +="<label for=\"first_name\" class=\"form-label\">First Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"first_name\" class=\"form-control\" id=\"editFirstName\"  placeholder=\"Enter First name\" value=\""+response[0][0]['first_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editFirstNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"middle_name\" class=\"form-label\">Middle Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"middle_name\" class=\"form-control\" id=\"editMiddleName\"  placeholder=\"Enter Middle name\" value=\""+response[0][0]['middle_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editMiddleNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"last_name\" class=\"form-label\">Last Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"last_name\" class=\"form-control\" id=\"editLastName\"  placeholder=\"Enter Last name\" value=\""+response[0][0]['last_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editLastNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"adress\" class=\"form-label\">Address <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"adress\" class=\"form-control\" id=\"editAdresstName\"  placeholder=\"Enter Address\" value=\""+response[0][0]['address'] +"\">";
                                            temp +="<div class=\"error\" id=\"editAdresstNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"email\" class=\"form-label\">Email <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"email\" class=\"form-control\" id=\"editEmailName\"  placeholder=\"Enter Email\" value=\""+response[0][0]['email'] +"\">";
                                            temp +="<div class=\"error\" id=\"editEmailNameErr\" style=\"color:red;\"></div>";
                                            temp +="<div class=\"error\" id=\"editEmailBackErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"dob_name\" class=\"form-label\">DOB <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"date\" name=\"dob_name\" class=\"form-control\" id=\"editDobName\"  placeholder=\"Enter DOB\" value=\""+response[0][0]['date_of_birth'] +"\">";
                                            temp +="<div class=\"error\" id=\"editDobNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editSelectGender\" class=\"form-label\">Gender <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select id=\"editSelectGender\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                            temp +="<option value=\""+response[0][0]['gender']+"\">"+ response[0][0]['gender'] +"</option>";
                                                if(response[0][0]['gender'] === 'Male')
                                                {
                                                    temp +="<option value=\"Female\">Female</option>";
                                                }
                                                else{
                                                    temp +="<option value=\"Male\">Male</option>";
                                                }
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editSelectGenderErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"phone_no\" class=\"form-label\">Phone No <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"phone_no\" class=\"form-control\" id=\"editPhoneNo\"  placeholder=\"Enter Phone No\" value=\""+response[0][0]['phone_no'] +"\">";
                                            temp +="<div class=\"error\" id=\"editPhoneNoErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"title_name\" class=\"form-label\">Title Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"title_name\" class=\"form-control\" id=\"editTitleName\"  placeholder=\"Enter Title name\" value=\""+response[0][0]['title'] +"\">";
                                            temp +="<div class=\"error\" id=\"editTitleNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"employment_date\" class=\"form-label\">Employment Date<strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"date\" name=\"employment_date\" class=\"form-control\" id=\"editEmploymentDate\"  placeholder=\"Enter Employment Date\" value=\""+response[0][0]['employment_date'] +"\">";
                                            temp +="<div class=\"error\" id=\"editEmploymentDateErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"contract_end_date\" class=\"form-label\">Contract End Date<strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"date\" name=\"contract_end_date\" class=\"form-control\" id=\"editContractEndDate\"  placeholder=\"Enter Contract End Date\" value=\""+response[0][0]['contract_end_date'] +"\">";
                                            temp +="<div class=\"error\" id=\"editContractEndDateErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-4\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editSelectEmployemntType\" class=\"form-label\">Employemnt Type <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select id=\"editSelectEmployemntType\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                temp +="<option value=\""+response[0][0]['employment_type_id']+"\">"+ response[0][0]['employment_type_name'] +"</option>";
                                                $.each(response[1], function(prop, value) {
                                                    if(response[0][0]['employment_type_id'] !== response[1][prop]['employment_type_id']){
                                                        temp +="<option value=\""+response[1][prop]['employment_type_id']+"\">"+ response[1][prop]['employment_type_name'] +"</option>"; 
                                                    }
                                                });
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editSelectEmployemntTypeErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editSelectWorkingArea\" class=\"form-label\">Working Area <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select id=\"editSelectWorkingArea\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                temp +="<option value=\""+response[0][0]['admin_hierarchy_id']+"\">"+ response[0][0]['admin_hierarchy_name'] +"</option>";
                                                $.each(response[2], function(prop, value) {
                                                    if(response[0][0]['admin_hierarchy_id'] !== response[2][prop]['admin_hierarchy_id']){
                                                        temp +="<option value=\""+response[2][prop]['admin_hierarchy_id']+"\">"+ response[2][prop]['admin_hierarchy_name'] +"</option>"; 
                                                    }
                                                });
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editSelectWorkingAreaErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"name\" class=\"form-label\">Role Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select id=\"editSelectroleName\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                            temp +="<option value=\""+response[0][0]['role_id']+"\">"+ response[0][0]['name'] +"</option>";
                                                $.each(response[3], function(prop, value) {
                                                    if(BigInt(response[0][0]['role_id']) !== BigInt(response[3][prop]['id'])){
                                                        temp +="<option value=\""+response[3][prop]['id']+"\">"+ response[3][prop]['name'] +"</option>";
                                                    }
                                                });
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editSelectroleNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editAccountSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                    },
                    error: function (response){
                    }
                });

            }

            //publish organization admin account
            function publishAccount(staffID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('publish-account',':id') }}";
                url = url.replace(':id',staffID);
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to recover this imaginary file!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#0275d8",
                    confirmButtonText: "Yes, Publish it !",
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
                                data:{_token, staffID:staffID,is_published:true
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        html: true,
                                        text: "Staff Account Password reseted Successfully. <br><br> Username: <b>"
                                        + response['user_name']
                                        + "</b><br> First Time Password: <b>"
                                        + response['password']
                                        + "</b><br><br>"
                                        + "<a href='/exportUserDetails/"
                                        + response['user_id']
                                        + "/"
                                        + response['password']
                                        + "' class='btn btn-warning' "
                                        + "style='padding:10px 15px;color:white;text-decoration:none;background-color:#ffc107;' "
                                        + "target='_blank'>Download Credential</a>",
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
