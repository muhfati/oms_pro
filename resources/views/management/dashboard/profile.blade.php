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
                            <!-- <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item active">Approved Employee</li>
                            </ol> -->
                        </div>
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
                            <strong>Your Profile :</strong>All Your Information.
                        </div>
                    </div>
                @endif
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-lg-12 order-lg-1 order-2">
                    <div class="card mb-2">
                        <div class="card-body">
                            @if(sizeof($profile)   > 0)
                                <div class="row">
                                    <div class="col-md-4 d-none d-lg-block pt-4" align="center"> 
                                        @if($profile[0]->upload_file)
                                            <img alt="User Pic" src="{{asset('uploads/userProfiles/'.$profile[0]->upload_file)}}" class="img-circle img-responsive mb-4" width="50%"> 
                                            <br>
                                            <br>
                                            <center><img alt="User Pic" src="{{asset('uploads/userProfiles/'.$profile[0]->signature)}}" class="img-circle img-responsive" width="50%"> </center>
                                        @else
                                            <img alt="User Pic" src="{{asset('assets/img/user.png')}}" class="img-circle img-responsive" width="50%"> 
                                        @endif
                                    </div>
                                    <div class="user col-md-8 col-lg-8"> 
                                        <table class="table table-hover">
                                            <tbody>  
                                                <tr>
                                                    <td>Payroll No :</td>
                                                    <td><code>{{$profile[0]->payroll_no}}</code></td>
                                                    <td>Bank Account :</td>
                                                    <td><code>{{$profile[0]->bank_account_no}} - {{$profile[0]->abraviation}}</code></td>
                                                </tr>
                                                <tr>
                                                    <td>Full Name :</td>
                                                    <td><code>{{$profile[0]->first_name}} &nbsp; {{$profile[0]->middle_name}} &nbsp; {{$profile[0]->last_name}}</code></td>
                                                    <td>Email :</td>
                                                    <td><code>{{$profile[0]->email}}</code></td>
                                                </tr>
                                                <tr>
                                                    <td>Address :</td>
                                                    <td><code>{{$profile[0]->address}}</code></td>
                                                    <td>Phone No :</td>
                                                    <td><code>{{$profile[0]->phone_no}}</code></td>
                                                </tr>
                                                <tr>
                                                    <td>Title :</td>
                                                    <td><code>{{$profile[0]->title}}</code></td>
                                                    <td>Working Area :</td>
                                                    <td>
                                                        <?php 
                                                            $user_id = auth()->user()->id;

                                                            $organizations =  DB::select("SELECT user_hierarchies.organization_id,admin_hierarchies.admin_hierarchy_name,admin_hierarchies.admin_hierarchy_id   FROM user_hierarchies INNER JOIN admin_hierarchies ON admin_hierarchies.admin_hierarchy_id = user_hierarchies.admin_hierarchy_id INNER JOIN organizations ON organizations.organization_id = user_hierarchies.organization_id INNER JOIN users ON users.id = user_hierarchies.user_id WHERE user_hierarchies.user_id = '$user_id'");

                                                            if(sizeof($organizations) == 0){
                                                                $admin_hierarchy_id = 0;
                                                            }
                                                            else{
                                                                $admin_hierarchy_id = $organizations[0]->admin_hierarchy_name;
                                                                
                                                            }
                                                        ?>
                                                        <code>{{$admin_hierarchy_id}}</code>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Employment Type :</td>
                                                    <td><code>{{$profile[0]->employment_type_name}}</code></td>
                                                    <td>Employment Date :</td>
                                                    <td><code>{{$profile[0]->employment_date}}</code></td>
                                                </tr>
                                                <tr>
                                                    <td>Education level :</td>
                                                    <td><code>{{$profile[0]->education_level_name}}</code></td>
                                                    <td>Role :</td>
                                                    <td><code>{{$profile[0]->name}}</code></td>
                                                </tr>
                                                <tr>
                                                    <td>Salary Scale :</td>
                                                    <td><code>{{$profile[0]->scale_code}}</code></td>
                                                    <td>Stipend Percentage :</td>
                                                    <td><code>{{number_format(($profile[0]->stipend_percent * $profile[0]->salary_amount)/100)}} {{$profile[0]->unit}}</code></td>
                                                </tr>
                                                <tr>
                                                    <td>Salary Amout :</td>
                                                    <td><code>{{number_format($profile[0]->salary_amount)}} {{$profile[0]->unit}}</code></td>
                                                    <td>Tax Percentage :</td>
                                                    <td><code>{{number_format(($profile[0]->tax_percent * $profile[0]->salary_amount)/100)}} {{$profile[0]->unit}}</code></td>
                                                </tr>
                                                <tr>
                                                    <td>TIN Number :</td>
                                                    <td><code>{{$profile[0]->tin_number}}</code></td>
                                                    <td>SSF Number :</td>
                                                    <td><code>{{$profile[0]->ssf_number}}</code></td>
                                                </tr>
                                                <tr>
                                                    <td>HSF Number :</td>
                                                    <td colspan="3"><code>{{$profile[0]->hsf_number}}</code></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row">
                                    <h4 class="modal-title" id="myCenterModalLabel">Next Of Kin</h4>
                                    <div class="user col-md-12 col-lg-12"> 
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S/N</th>
                                                    <th>Full Name</th>
                                                    <th>Address </th>
                                                    <th>Phone No</th>
                                                    <th>Gender</th>
                                                    <th class="hidden-sm">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($staffNextOfKins as $index => $staffNextOfKin)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $staffNextOfKin->first_name }} {{ $staffNextOfKin->middle_name }} {{ $staffNextOfKin->last_name }}</td>
                                                        <td>{{ $staffNextOfKin->address }}</td>
                                                        <td>{{ $staffNextOfKin->phone_number }}</td>
                                                        <td>{{ $staffNextOfKin->gender }}</td>
                                                        <td>
                                                        @if($staffNextOfKin->deleted_at == null)
                                                            @can('User Profile')
                                                                <button type="button" class="btn btn-primary waves-effect waves-light" onclick="nextOfKinEditFunction('{{$staffNextOfKin->staff_next_of_kin_id}}')" data-bs-toggle="modal" data-bs-target="#edit-next-of-kin-modal"  title="Edit Next Of Kin">
                                                                    <i class="mdi mdi-pencil"></i>
                                                                </button>&nbsp;&nbsp;
                                                            @endcan
                                                            @can('User Profile')
                                                                <button type="button" onclick="nextOfKinBlockFunction('{{$staffNextOfKin->staff_next_of_kin_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Next Of Kin"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                            @endcan
                                                        @else
                                                            @can('User Profile')
                                                                <button type="button" onclick="nextOfKinUnBlockFunction('{{$staffNextOfKin->staff_next_of_kin_id}}')" id='maritalID' class="btn btn-success waves-effect waves-light" title="UnBlock Next Of Kin"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>
                                                            @endcan
                                                        @endif
                                                        
                                                    </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <center>
                                        <a href="#">
                                            <button type="button" id="addEmployee" class="btn btn-md btn-blue waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#change-password-modal">
                                            <i class="fas fa-user-lock"></i> Change Password
                                            </button>&nbsp;&nbsp;
                                        </a>

                                        <a href="#">
                                            <button type="button" id="addEmployeeSignature" class="btn btn-md btn-info waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#add-signature-modal">
                                                <i class="mdi mdi-plus-circle"></i> Edit Profile Details
                                            </button>&nbsp;&nbsp;
                                        </a>

                                        <a href="#">
                                            <button type="button" id="addNextOfKin" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#add-next-of-kin-modal">
                                                <i class="mdi mdi-plus-circle"></i> Add Next of Kin
                                            </button>&nbsp;&nbsp;
                                        </a>

                                        <a href="{{route('confidential')}}" class="menu-link">
                                            <button type="button" id="confidential" class="btn btn-md btn-warning waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#add-next-of-kin-modal">
                                            <i class="mdi mdi-eye"></i> Confidential
                                            </button>&nbsp;&nbsp;
                                        </a>
                                            
                                        </a>
                                        </center>
                                    </div>
                                </div>
                            @else
                                <div class="row">  
                                    No data found

                                    <a href="#">
                                        <button type="button" id="addEmployeeSignature" class="btn btn-md btn-info waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#add-signature-modal">
                                            <i class="mdi mdi-plus-circle"></i>  Add Profile Details
                                        </button>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div> <!-- end card-->
                </div>
            </div>
            <!-- end row -->
        </div>
        <!-- container -->

         <!--start change password Modal -->
         <div class="modal fade" id="change-password-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Change Password Form</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="changePasswordForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Old Password<strong style="color:red;"> *</strong></label>
                                <div class="input-group-text">
                                    <input type="password" name="oldPassword" class="form-control" id="oldPassword"  placeholder="Enter Old Password, Exm Asdzs@34#">
                                
                                    <i class="toggle-password fa fa-eye fa-eye-slash" data-target="#oldPassword"></i>
                                </div>
                                <div class="error" id="oldPasswordErr" style="color:red;"></div>
                                <div class="error" id="oldPasswordBackErr" style="color:red;"></div>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">New Password<strong style="color:red;"> *</strong></label>
                                <div class="input-group-text">
                                    <input type="password" name="newPassword" class="form-control" id="newPassword"  placeholder="Enter New Password, Exm Asdzs@34# ">
                                    <i class="toggle-password fa fa-eye fa-eye-slash" data-target="#newPassword"></i>
                                </div>
                                <div class="error" id="newPasswordErr" style="color:red;"></div>
                                <div class="error" id="newPasswordBackErr" style="color:red;"></div>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Confirm Password<strong style="color:red;"> *</strong></label>
                                <div class="input-group-text">
                                    <input type="password" name="password_confirmation" class="form-control" id="confirm"  placeholder="Enter Confirm Password, Exm Asdzs@34#">
                                    <i class="toggle-password fa fa-eye fa-eye-slash" data-target="#confirm"></i>
                                </div>
                                <div class="error" id="passwordConfirmationErr" style="color:red;"></div>
                                <div class="error" id="passwordConfirmationBackErr" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-danger btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="changePasswordSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!--start signature and bank account Modal -->
        <div class="modal fade" id="add-signature-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Update Profile</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="addSignatureForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="bankAccount" class="form-label">Bank Account<strong style="color:red;"> *</strong></label>
                                        <input type="text" name="bankAccount" class="form-control" id="bankAccount" placeholder="Enter Bank Account">
                                        <div class="error" id="bankAccountErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="bankName" class="form-label">Select Bank<strong style="color:red;"> *</strong></label>
                                        <select name="bankName" id="bankName" class="form-control select2" data-toggle="select2" data-width="100%">
                                                
                                        </select>
                                        <div class="error" id="bankNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="tinNumber" class="form-label">TIN Number<strong style="color:red;"> *</strong></label>
                                        <input type="text" name="tinNumber" class="form-control" id="tinNumber" placeholder="Enter TIN Number">
                                        <div class="error" id="tinNumberErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="ssfNumber" class="form-label">Social Service Fund Number<strong style="color:red;"> *</strong></label>
                                        <input type="text" name="ssfNumber" class="form-control" id="ssfNumber" placeholder="Enter SSF Number">
                                        <div class="error" id="ssfNumberErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="hsfNumber" class="form-label">Health Service Fund Number<strong style="color:red;"> *</strong></label>
                                        <input type="text" name="hsfNumber" class="form-control" id="hsfNumber" placeholder="Enter HSF Number ">
                                        <div class="error" id="hsfNumberErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="pictureFile" class="form-label">Passport Picture<strong style="color:red;"> *</strong></label>
                                        <input type="file" accept=".jpg,.jpeg,.png" name="pictureFile" class="form-control" id="pictureFile"  placeholder="Upload Signature">
                                        <div class="error" id="pictureFileErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="identificationFile" class="form-label">Identification Card<strong style="color:red;"> *</strong></label>
                                    <input type="file" accept=".pdf" name="identificationFile" class="form-control" id="identificationFile"  placeholder="Upload Signature">
                                <div class="error" id="identificationFileErr" style="color:red;"></div>
                            </div>
                            <div class="mb-3">
                                <label for="signatureFile" class="form-label">Signature<strong style="color:red;"> *</strong></label>
                                    <input type="file" accept=".jpg,.jpeg,.png" name="signatureFile" class="form-control" id="signatureFile"  placeholder="Upload Signature">
                                <div class="error" id="signatureFileErr" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-danger btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadSignatureSubmit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!--start Next of kin Modal -->
        <div class="modal fade" id="add-next-of-kin-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Next Of Kin </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="addNextOfKinForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="firstName" class="form-label">First Name<strong style="color:red;"> *</strong></label>
                                        <input type="text" name="firstName" class="form-control" id="firstName" placeholder="Enter First Name">
                                        <div class="error" id="firstNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="middleName" class="form-label">Middle Name<strong style="color:red;"> *</strong></label>
                                        <input type="text" name="middleName" class="form-control" id="middleName" placeholder="Enter Middle Name">
                                        <div class="error" id="middleNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="lastName" class="form-label">Last Name<strong style="color:red;"> *</strong></label>
                                        <input type="text" name="lastName" class="form-control" id="lastName" placeholder="Enter Last Name">
                                        <div class="error" id="lastNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="address" class="form-label">Address<strong style="color:red;"> *</strong></label>
                                        <input type="text" name="address" class="form-control" id="address" placeholder="Enter Address">
                                        <div class="error" id="addressErr" style="color:red;"></div>
                                    </div>
                                </div>
                                
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="phoneNo" class="form-label">Phone Number<strong style="color:red;"> *</strong></label>
                                        <input type="number" name="phoneNo" class="form-control" id="phoneNo" placeholder="Enter Phone Number ">
                                        <div class="error" id="phoneNoErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="selectGender" class="form-label">Select Gender <strong style="color:red;">*</strong></label>
                                        <select name="selectGender" id="selectGender" class="form-control select2" data-toggle="select2" data-width="100%">
                                            <option value="" selected disabled >Select Gender </option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                        <div class="error" id="selectGenderErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="selectRelationship" class="form-label">Select Relationship <strong style="color:red;">*</strong></label>
                                        <select name="selectRelationship" id="selectRelationship" class="form-control select2" data-toggle="select2" data-width="100%">
                                            
                                        </select>
                                        <div class="error" id="selectRelationshipErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="houseNo" class="form-label">House Number<strong style="color:red;"> *</strong></label>
                                        <input type="text" name="houseNo" class="form-control" id="houseNo" placeholder="Enter House Number ">
                                        <div class="error" id="houseNoErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-danger btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="addNextOfKinSubmit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="edit-next-of-kin-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Next Of Kin </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindNextOfKin">
                        
                    </div>
                </div>
            </div>
        </div>
    <!--end employee-modal Modal -->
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
        <script type="text/javascript">
            
            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                }
            })

            $(function() {
                $("i.toggle-password").click(function() {
                    var $pwField = $($(this).data().target);
                    this.classList.toggle("fa-eye-slash")
                    var TorP = $pwField.attr('type') == 'password' ? 'text' : 'password';
                    $pwField.attr('type', TorP);
                });
            });

            $(document).on('click','#addEmployeeSignature',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let userId = $(this).val(); 
                $.ajax({
                    url: "/getBank",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Bank</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['bank_id'] +"\">"+ response[prop]['bank_name']+ " - "+response[prop]['abraviation']+"</option>";
                                });
                        temp +="</select>";
                        $("select#bankName").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#oldPassword', function(e){
                printError("oldPasswordBackErr", "");
                printError("oldPasswordErr", "");
            });
            $(document).on('click', '#newPassword', function(e){
                printError("newPasswordBackErr", "");
                printError("newPasswordErr", "");
            });
            $(document).on('click', '#confirm', function(e){
                printError("passwordConfirmationBackErr", "");
                printError("passwordConfirmationErr", "");
            });

            //Change password validation
            $(document).on('click', '#changePasswordSubmit', function(e){
                e.preventDefault();

                var oldPassword = document.getElementById("oldPassword").value;
                var newPassword = document.getElementById("newPassword").value;
                var passwordConfirmation = document.getElementById("confirm").value;

                let flag1 = flag2 = flag3 = true;

                var regexPassword =  /^(?=.*[0-9])(?=.*[!@#$%^&*])[a-zA-Z0-9!@#$%^&*]{6,16}$/;

                if(oldPassword == "")
                {
                    printError("oldPasswordBackErr", "");
                    printError("oldPasswordErr", "Please Enter Old Password ");
                    flag1 = false;
                }
                else if(newPassword == "")
                {
                    printError("newPasswordBackErr", "");
                    printError("newPasswordErr", "Please Enter New Password ");
                    flag2 = false;
                }
                else if(regexPassword.test(newPassword) === false)
                {
                    printError("oldPasswordBackErr", "");
                    printError("oldPasswordErr", "Weak Password, Pleease Enter Stroang Password Eg Asdg@123 ");
                    flag2 = false;
                }
                else if(passwordConfirmation == "")
                {
                    printError("passwordConfirmationBackErr", "");
                    printError("passwordConfirmationErr", "Please Enter Confirm Password ");
                    flag3 = false;
                }
                else if(regexPassword.test(passwordConfirmation) === false)
                {
                    printError("passwordConfirmationBackErr", "");
                    printError("passwordConfirmationErr", "Weak Password, Pleease Enter Stroang Password Eg Asdg@123 ");
                    flag3 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#changePasswordForm')[0]);

                    $.ajax({
                        url: "{{ route('changePassword') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            
                            if(response['message'] == 'Change Password Successfully')
                            {
                                $('#change-password-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Password Change Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            window.location.href='{{ route("profile") }}';
                                        }
                                });
                            }
                            else if(response['message'] == 'Invalid Old Password')
                            {
                                console.log(response['message']);
                                var temp='';
                                temp+="<div class=\"error\"  style=\"color:red;\">Incorrect Old Password, Enter Correct Old Password </div>";
                                $("#oldPasswordBackErr").html(temp);
                            }
                            else if(response['message'] == 'New Password and Old Password not Match')
                            {
                               
                                var temp='';
                                temp+="<div class=\"error\"  style=\"color:red;\">New Password and OlConfirmd Password not Match </div>";
                                $("#oldPasswordBackErr").html(temp);
                            }
                            else
                            {
                                printError("oldPasswordErr", "");
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="Change Password Faile";
                                temp+="</div>";
                                $("#oldPasswordBackErr").html(temp);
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

            $(document).on('click', '#bankAccount', function(e){
                printError("bankAccountErr", "");
            });
            $(document).on('click', '#bankName', function(e){
                printError("bankNameErr", "");
            });
            $(document).on('click', '#pictureFile', function(e){
                printError("pictureFileErr", "");
            });
            $(document).on('click', '#identificationFile', function(e){
                printError("identificationFileErr", "");
            });
            $(document).on('click', '#signatureFile', function(e){
                printError("signatureFileErr", "");
            });
            $(document).on('click', '#ssfNumber', function(e){
                printError("ssfNumberErr", "");
            });
            $(document).on('click', '#hsfNumber', function(e){
                printError("hsfNumberErr", "");
            });
            $(document).on('click', '#tinNumber', function(e){
                printError("tinNumberErr", "");
            });

            //update profile validation
            $(document).on('click', '#uploadSignatureSubmit', function(e){
                e.preventDefault();

                var bankAccount = document.getElementById("bankAccount").value;
                var bankName = document.getElementById("bankName").value;
                var pictureFile = document.getElementById("pictureFile").value;
                var identificationFile = document.getElementById("identificationFile").value;
                var signatureFile = document.getElementById("signatureFile").value;
                var ssfNumber = document.getElementById("ssfNumber").value;
                var hsfNumber = document.getElementById("hsfNumber").value;
                var tinNumber = document.getElementById("tinNumber").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = true;
                
                var regexPng = [".png", ".jpeg",".jpg"];
                var regexPdf = [".pdf", ];

                pictureFilePng = pictureFile.substring(pictureFile.lastIndexOf('.'));
                identificationFilePdf = identificationFile.substring(identificationFile.lastIndexOf('.'));
                signatureFilePng = signatureFile.substring(signatureFile.lastIndexOf('.'));

                if(bankAccount == "")
                {
                    printError("bankAccountErr", "Please Enter Bank Account*");
                    flag4 = false;
                }
                else if(bankName == "")
                {
                    printError("bankNameErr", "Please Select Bank *");
                    flag5 = false;
                }
                else if(tinNumber == "")
                {
                    printError("tinNumberErr", "Please Enter TIN Number *");
                    flag6 = false;
                }
                else if(ssfNumber == "")
                {
                    printError("ssfNumberErr", "Please Enter Social Service Fund *");
                    flag7 = false;
                }
                else if(hsfNumber == "")
                {
                    printError("hsfNumberErr", "Please Enter Health Service Fund *");
                    flag8 = false;
                }
                else if(pictureFilePng == "")
                {
                    printError("pictureFileErr", "Please Upload Passport pictrue file*");
                    flag1 = false;
                }
                else if(regexPng.indexOf(pictureFilePng) < 0)
                {
                    printError("pictureFileErr", "Upload file extension is Invalid, Pleease Upload png or jpeg file*");
                    flag1 = false;
                }
                else if(identificationFilePdf == "")
                {
                    printError("identificationFileErr", "Please Upload Identification file*");
                    flag2 = false;
                }
                else if(regexPdf.indexOf(identificationFilePdf) < 0)
                {
                    printError("identificationFileErr", "Upload file extension is Invalid, Pleease Upload pdf file*");
                    flag2 = false;
                }
                else if(signatureFilePng == "")
                {
                    printError("signatureFileErr", "Please Upload Signature file*");
                    flag1 = false;
                }
                else if(regexPng.indexOf(signatureFilePng) < 0)
                {
                    printError("signatureFileErr", "Upload file extension is Invalid, Pleease Upload png or jpeg file*");
                    flag1 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true && flag8 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#addSignatureForm')[0]);

                    $.ajax({
                        url: "{{ route('uploadSignature') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            
                            if(response['statusCode'] === 201)
                            {
                                $('#add-signature-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Profile Updated Succefully.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 407)
                            {
                                $('#add-signature-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Fail to update profile, Please upload the file ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#add-signature-modal').modal('hide');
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

            // View all relationship and display in form
            $(document).on('click','#addNextOfKin',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let userId = $(this).val(); 
                $("#moreDetailsHiddenUserID").val(userId); 
                $.ajax({
                    url: "/getRelationship",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Relationship</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['relation_id'] +"\">"+ response[prop]['relation_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectRelationship").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#firstName', function(e){
                printError("firstNameErr", "");
            });
            $(document).on('click', '#middleName', function(e){
                printError("middleNameErr", "");
            });
            $(document).on('click', '#lastName', function(e){
                printError("lastNameErr", "");
            });
            $(document).on('click', '#address', function(e){
                printError("addressErr", "");
            });
            $(document).on('click', '#phoneNo', function(e){
                printError("phoneNoErr", "");
            });
            $(document).on('change', '#selectGender', function(e){
                printError("selectGenderErr", "");
            });
            $(document).on('click', '#houseNo', function(e){
                printError("houseNoErr", "");
            });
            $(document).on('change', '#selectRelationship', function(e){
                printError("selectRelationshipErr", "");
            });

            //Add Next of Kin validation
            $(document).on('click', '#addNextOfKinSubmit', function(e){
                e.preventDefault();

                // alter('in validation');
                var firstName = document.getElementById("firstName").value;
                var middleName = document.getElementById("middleName").value;
                var lastName = document.getElementById("lastName").value;
                var address = document.getElementById("address").value;
                var phoneNo = document.getElementById("phoneNo").value;
                var selectGender = document.getElementById("selectGender").value;
                var houseNo = document.getElementById("houseNo").value;
                var relationship = document.getElementById("selectRelationship").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regex = /^[a-z A-Z']{3,25}$/;

                if(firstName == "")
                {
                    printError("firstNameErr", "Please Enter First Name *");
                    flag1 = false;
                }
                else if(regex.test(firstName) === false)
                {
                    printError("firstNameErr", "First Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(middleName == "")
                {
                    printError("middleNameErr", "Please Enter Middle Name *");
                    flag2 = false;
                }
                else if(regex.test(middleName) === false)
                {
                    printError("middleNameErr", "Middle Name Does not Contain Number *");
                    flag2 = false;
                }
                else if(lastName == "")
                {
                    printError("lastNameErr", "Please Enter Last Name *");
                    flag3 = false;
                }
                else if(regex.test(lastName) === false)
                {
                    printError("lastNameErr", "Last Name Does not Contain Number *");
                    flag3 = false;
                }
                else if(address == "")
                {
                    printError("addressNameErr", "Please Enter Address Name *");
                    flag4 = false;
                }
                else if(regex.test(address) === false)
                {
                    printError("addressNameErr", "Address Name Does not Contain Number *");
                    flag4 = false;
                }
                else if(phoneNo == "")
                {
                    printError("phoneNoErr", "Please Enter Phone Number *");
                    flag5= false;
                }
                else if(regexPhone.test(phoneNo) === false && regexPhone1.test(phoneNo) === false) {
                    printError("phoneNoErr", "Invalid Phone No,Please Enter Correct Phone Number *");
                    flag5= false;
                }
                else if(selectGender == "")
                {
                    printError("selectGenderErr", "Please Select Gender *");
                        flag6 = false;
                }
                else if(houseNo == "")
                {
                    printError("houseNoErr", "Please Enter Next Of Kin House Number *");
                    flag3 = false;
                }
                else if(relationship == "")
                {
                    printError("selectRelationshipErr", "Please Select Next of Kin Relationship *");
                    flag8 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true  && flag6 == true && flag7 == true && flag8 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#addNextOfKinForm')[0]);

                    $.ajax({
                        url: "{{ route('addNextOfKin') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            
                            if(response['statusCode'] === 201)
                            {
                                $('#add-next-of-kin-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Next of Kin Saved Succefully.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 405)
                            {
                                $('#add-next-of-kin-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Fail to Add Next of Kin , The number of next of kin reach the limit",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#add-next-of-kin-modal').modal('hide');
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

            //next of Kin edit data
            function nextOfKinEditFunction(nextOfKinId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('getEditNextOfKin',':id') }}";
                urls = url.replace(':id',nextOfKinId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    // data: {roleID:nextOfKinId,_token},
                    success: function(response){
                        console.log(response);
                        var temp = '';
                        if(response[1]['statusCode'] === 200){
                            temp +="<div class=\"modal-body\">";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                                        temp +="<strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>";
                                        temp +="<strong id=\"errorMsg\"> <strong>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<hr>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<input type=\"hidden\" name=\"staff_next_of_kin_id\" id=\"staffNextOfKinId\" value=\""+response[0]['staff_next_of_kin_id'] +"\">";

                                            temp +="<label for=\"first_name\" class=\"form-label\">First Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"first_name\" class=\"form-control\" id=\"editFirstName\"  placeholder=\"Enter First name\" value=\""+response[0]['first_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editFirstNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"middle_name\" class=\"form-label\">Middle Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"middle_name\" class=\"form-control\" id=\"editMiddleName\"  placeholder=\"Enter Middle name\" value=\""+response[0]['middle_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editMiddleNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"last_name\" class=\"form-label\">Last Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"last_name\" class=\"form-control\" id=\"editLastName\"  placeholder=\"Enter Last name\" value=\""+response[0]['last_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editLastNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"adress\" class=\"form-label\">Address <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"adress\" class=\"form-control\" id=\"editAdresstName\"  placeholder=\"Enter Address\" value=\""+response[0]['address'] +"\">";
                                            temp +="<div class=\"error\" id=\"editAdresstNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";   
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"phone_no\" class=\"form-label\">Phone No <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"phone_no\" class=\"form-control\" id=\"editPhoneNo\"  placeholder=\"Enter Phone No\" value=\""+response[0]['phone_number'] +"\">";
                                            temp +="<div class=\"error\" id=\"editPhoneNoErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editSelectGender\" class=\"form-label\">Gender <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select id=\"editSelectGender\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                            temp +="<option value=\" "+response[0]['gender'] +"\">"+ response[0]['gender'] +"</option>";
                                                if(response[0]['gender'] === 'Male')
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
                                temp +="</div>";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editSelectRelationship\" class=\"form-label\">Gender <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<select id=\"editSelectRelationship\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                            temp +="<option value=\" "+response[0]['relation_id'] +"\">"+ response[0]['relation_name'] +"</option>";
                                                $.each(response[2], function(prop, value) {
                                                    if(response[0]['relation_id'] === response[2][prop]['relation_id']){

                                                    }
                                                    else{
                                                        temp +="<option value=\" "+response[2][prop]['relation_id'] +"\">"+ response[2][prop]['relation_name'] +"</option>";
                                                    }
                                                });
                                            temp +="</select>";
                                            temp +="<div class=\"error\" id=\"editSelectRelationshipErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"editHouseNo\" class=\"form-label\">House Number <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"editHouseNo\" class=\"form-control\" id=\"editHouseNo\"  placeholder=\"Enter Address\" value=\""+response[0]['house_no'] +"\">";
                                            temp +="<div class=\"error\" id=\"editHouseNoErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";

                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editNextOfKinSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindNextOfKin").html(temp);
                        $(".select2").select2();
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
            $(document).on('click', '#editPhoneNo', function(e){
                printError("editPhoneNoErr", "");
            });
            $(document).on('change', '#editSelectGender', function(e){
                printError("editSelectGenderErr", "");
            });
            $(document).on('click', '#editHouseNo', function(e){
                printError("editHouseNoErr", "");
            });
            $(document).on('change', '#editSelectRelationship', function(e){
                printError("editSelectRelationshipErr", "");
            });

            //Update User details validation
            $(document).on('click', '#editNextOfKinSubmit', function(e){
                e.preventDefault();
                var staffNextOfKinId = document.getElementById("staffNextOfKinId").value;
                var firstName = document.getElementById("editFirstName").value;
                var middleName = document.getElementById("editMiddleName").value;
                var lastName = document.getElementById("editLastName").value;
                var adressName = document.getElementById("editAdresstName").value;
                var phoneNo = document.getElementById("editPhoneNo").value;
                var selectGender = document.getElementById("editSelectGender").value;
                var houseNo = document.getElementById("editHouseNo").value;
                var relationship = document.getElementById("editSelectRelationship").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regextin = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regextin1 =/^([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;
                var regex = /^[a-z A-Z']{3,25}$/;

                if(firstName == "")
                {
                    printError("editFirstNameErr", "Please Enter First Name *");
                    flag1 = false;
                }
                else if(regex.test(firstName) === false)
                {
                    printError("editFirstNameErr", "First Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(middleName == "")
                {
                    printError("editMiddleNameErr", "Please Enter Middle Name *");
                    flag2 = false;
                }
                else if(regex.test(middleName) === false)
                {
                    printError("editMiddleNameErr", "Middle Name Does not Contain Number *");
                    flag2 = false;
                }
                else if(lastName == "")
                {
                    printError("editLastNameErr", "Please Enter Last Name *");
                    flag3 = false;
                }
                else if(regex.test(lastName) === false)
                {
                    printError("editLastNameErr", "Last Name Does not Contain Number *");
                    flag3 = false;
                }
                else if(adressName == "")
                {
                    printError("editAdresstNameErr", "Please Enter Address Name *");
                    flag4 = false;
                }
                else if(regex.test(adressName) === false)
                {
                    printError("editAdresstNameErr", "Address Name Does not Contain Number *");
                    flag4 = false;
                }
                else if(phoneNo == "")
                {
                    printError("editPhoneNoErr", "Please Enter Phone No *");
                    flag5= false;
                }
                else if(regexPhone.test(phoneNo) === false && regexPhone1.test(phoneNo) === false) {
                   
                    printError("editPhoneNoErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag5= false;
                }
                else if(selectGender == "")
                {
                    printError("editSelectGenderErr", "Please Select Gender *");
                        flag6 = false;
                }
                else if(houseNo == "")
                {
                    printError("editHouseNoErr", "Please Enter House Number *");
                        flag7 = false;
                }
                else if(relationship == "")
                {
                    printError("editSelectRelationshipErr", "Please Select Next of Kin Relationship *");
                    flag8 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true  && flag8 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    var url= "{{ route('updateNextOfKin',':id') }}";
                    urls = url.replace(':id',staffNextOfKinId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {firstName:firstName,middleName:middleName,lastName:lastName,adressName:adressName,phoneNo:phoneNo,selectGender:selectGender,houseNo:houseNo,relationship:relationship,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] === 201)
                            {
                                $('#edit-users-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Next Of Kin Updated Succefully !.",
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

            // Block user or deleted
            function nextOfKinBlockFunction(nextOfKinId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('destroyNextOfKin',':id') }}";
                url = url.replace(':id',nextOfKinId);
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to recover this imaginary file!",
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
                                data:{_token, nextOfKinId:nextOfKinId
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "Next Of Kin Blocked Successfully !.",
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
