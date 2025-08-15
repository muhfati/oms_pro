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
                                <li class="breadcrumb-item active">Role</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Roles</h4>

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
                            <strong>Roles :</strong>Roles Management.
                        </div>
                    </div>
                @endif
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            @can('Create Role')
                                <button type="button" id="addRole" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#roles-modal">
                                    <i class="mdi mdi-plus-circle"></i> Add Role
                                </button>
                            @endcan
                            <h4 class="header-title mb-4">Manage Roles</h4>

                            <div class="table-responsive">
                                <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                    <thead>
                                    <tr>
                                        <th>S/No</th>
                                        <th>Role Name</th>
                                        <th>Created By</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($roles as $role)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$role->name}}</td>
                                                <td>{{$role->first_name}}&nbsp;{{$role->last_name}}</td>
                                                <td>
                                                    @if(auth()->user()->id === $role->created_by)
                                                        <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewRolesPermissionFunction('{{$role->id}}')" data-bs-toggle="modal" data-bs-target="#view-role-more-modal" title="View More">
                                                            <i class="mdi mdi-eye"></i>
                                                        </button>&nbsp;&nbsp;
                                                        @can('Delete Role')
                                                            <button type="button" onclick="roleDeleteFunction('{{$role->id}}')" class="btn btn-danger waves-effect waves-light" title="Block Role"><i class="mdi mdi-delete"></i></button>&nbsp;&nbsp; 
                                                        @endcan
                                                        @can('Update Role')
                                                            <!-- <button id="editSalaryScale" type="button" class="btn btn-primary waves-effect waves-light" onclick="roleEditFunction('{{$role->id}}')" data-bs-toggle="modal" data-bs-target="#edit-roles-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;  -->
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

        <!-- start role modal -->
        <div class="modal fade" id="roles-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Role</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorMsg"> <strong>
                            </div>
                        </div><hr>
                        <form role="form" id="roleForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <div class="mb-3">
                                <div class="error" id="roleInernalErr" style="color:red;"></div>
                                <label for="name" class="form-label">Role Name <strong style="color:red;">*</strong></label>
                                <input type="text" name="role_name" class="form-control" id="roleName"  placeholder="Enter role name">
                                <div class="error" id="roleErr" style="color:red;"></div>
                                
                            </div>
                            <div class="mb-3">
                                <div class="error" id="roleBackErr" style="color:red;"></div>
                                <div class="form-group row" style="width: 100%; height: 60%; overflow-y: auto;" id="permissionList" name="permission[]">
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="permissionSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
         <!-- end role modal -->

        <!-- start edit role modal -->
        <div class="modal fade" id="edit-roles-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Role</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                        
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit role modal -->

        <!-- start edit role modal -->
        <div class="modal fade" id="view-role-more-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">View More Role</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindRoleModatData">
                        
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit role modal -->

    @endsection
    @section('datatable-js')
        <!-- third party js -->
        <script src="{{asset('assets/adminAssets/libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
        <script src="{{asset('assets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js')}}"></script>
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

            // View all permission and display in form
            $(document).on('click','#addRole',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let assignedPermissions = @json($permission_list ?? []);
                $.ajax({
                    url: '/getPermission', 
                    method: 'GET',
                    success: function(response) {
                        let html = '';
                        let x = 0;

                        response.forEach((perm, index) => {
                            const isChecked = assignedPermissions.includes(perm.name) ? 'checked' : '';

                            html += `
                                <div class="col-lg-2 mb-2" for="checkbox${x}">
                                    <input type="checkbox" name="permission[]" value="${perm.name}" id="checkbox${x}" ${isChecked}>
                                    <label for="checkbox${x}">&nbsp;${perm.name}</label>
                                </div>
                            `;

                            x++;

                            // Optional: insert clearfix or break row after every 5 checkboxes
                            if ((x % 6) === 0) {
                                html += `<div class="w-100"></div>`;
                            }
                        });

                        $('#permissionList').html(html);
                    },
                    error: function() {
                        $('#permissionList').html('<div class="text-danger">Unable to load permissions.</div>');
                    }
                });
            });

            //clear add role form error
            $(document).on('click', '#roleName', function(e){
                printError("roleErr", "");
            });

            // Roles validation and save
            $(document).on('click', '#permissionSubmit', function(e){
                e.preventDefault();
                let errorMessage = "";
                var rolename = document.getElementById("roleName").value;

                let flag1 = flag2 = true;

                var regex = /^[a-z A-Z']{3,50}$/;
                if(rolename == "")
                {
                    printError("roleBackErr", "");
                    printError("roleErr", "Please Enter Role Name *");
                    flag = false;
                }
                else if(regex.test(rolename) === false)
                {
                    printError("roleBackErr", "");
                    printError("roleErr", "Role Name Does not Contain Number *");
                    flag = false;
                }
                else if ($('input[name="permission[]"]:checked').length === 0) {
                    flag1 = false;
                    errorMessage += "Please select at least one permission \n";
                }

                if (!flag1) {
                    printError("roleBackErr", errorMessage);
                }

                if(flag == true && flag1 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let formData = new FormData($('#roleForm')[0]);
                    
                    $.ajax({
                        url: "{{ route('insert-roles') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['message'] == 'Role With Permission Saved Successfully')
                            {
                                $('#roles-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Role Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            window.location.href='{{ route("roles") }}';
                                        }
                                });
                            }
                            else if(response['message'] == 'Internal Server Error'){

                                printError("roleInernalErr", "");
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="Internal Server Error, Plese Contact Admin !";
                                temp+="</div>";
                                $("#roleInernalErr").html(temp);

                            }
                            else
                            {
                                printError("roleErr", "");
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="Role Name Already Exist";
                                temp+="</div>";
                                $("#roleBackErr").html(temp);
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

            // role delete data
            function roleDeleteFunction(roleID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-roles',':id') }}";
                url = url.replace(':id',roleID);
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to recover this data !",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes, Block it!",
                    cancelButtonText: "No, cancel",
                    closeOnConfirm: false,
                    closeOnCancel: false
                    },
                    function(isConfirm){
                        if (isConfirm) {
                            $.ajax({
                                type:'DELETE',
                                url:url,
                                dataType: 'json',
                                data:{_token,roleID : roleID
                                },
                                success: function(response) {
                                    if(response['message'] == 'Role Deleted Successfully'){
                                        swal({
                                        title: "Good job !",
                                        text: "Role Has Been Blocked !.",
                                        type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                                window.location.href='{{ route("roles") }}';
                                            }
                                        });
                                    }else{

                                    }
                                }
                            });

                        } else {
                            swal("Cancelled", "Your Cencel To Delete It :)", "error");
                        }
                });
            }

            //role edit data
            function roleEditFunction(roleID) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                let url = "{{ route('edit-roles', ':id') }}";
                let urls = url.replace(':id', roleID);
                
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        if (response.statusCode === 200) {
                            let role = response.role;
                            let permissions = response.permissions;
                            let assignedPermissions = role.map(r => r.permission_name);
                            let temp = '';
                            let x = 0;
                            temp += `
                                <div class='row'>
                                    <div class='col-12' style="color:#005cbf;font-size: 15px">
                                        <strong>Make Sure All Information Are Correct Before To Submit The Form</strong>
                                        <strong id="errorMsg"></strong>
                                    </div>
                                </div>
                                <hr>`;
                            temp += `<form role="form" id="editRoleForm" enctype="multipart/form-data" method="POST" action="">`;

                                temp += `<div class="mb-3">
                                            <label for="name" class="form-label">
                                                Role Name <strong style="color:red;">*</strong>
                                            </label>
                                            <input type="hidden" name="role_id" class="form-control" id="roleId" value="${role[0].id}">
                                            <input type="text" name="editRoleName" class="form-control" id="editRoleName" value="${role[0].name}">
                                            <div class="error" id="editRoleNameErr" style="color:red;"></div>
                                            <div class="error" id="roleBackErr" style="color:red;"></div>
                                        </div>`;

                                temp += `<div class="mb-3 row">`;

                                permissions.forEach((perm, index) => {
                                    const isChecked = assignedPermissions.includes(perm.permission_name) ? 'checked' : '';
                                    temp += `
                                        <div class="col-lg-2 mb-2">
                                            <input type="checkbox" name="editPermission[]" value="${perm.permission_name}" id="editCheckbox${x}" ${isChecked}>
                                            <label for="editCheckbox${x}">&nbsp;${perm.permission_name}</label>
                                        </div>`;
                                    x++;

                                    if ((x % 6) === 0) {
                                        temp += `<div class="w-100"></div>`;
                                    }
                                });

                                temp += `</div>
                                        <div class="error" id="selecPermissionErr" style="color:red;"></div>
                                        <div class="text-end">
                                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal">
                                                <i class="fa fa-times-circle" aria-hidden="true"></i> Close
                                            </button>
                                            &nbsp;&nbsp;
                                            <button class="ladda-button btn btn-success btn-md" id="roleEditSubmit" type="submit" data-style="expand-left">
                                                <i class="fa fa-check-circle"></i> Save Data
                                            </button>
                                        </div>`;
                            
                            temp += `</form>`;
                            $("div#bindModatData").html(temp);
                        }
                    },
                    error: function (response) {
                        console.error("Error fetching role data:", response);
                    }
                });
            }

            // After injecting the form, bind the submit event
            $(document).off('submit', '#editRoleForm').on('submit', '#editRoleForm', function(e) {
                e.preventDefault(); 

                var formData = new FormData(this);

                $.ajax({
                    url: "{{ route('updateRoles') }}",
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    contentType: false,
                    processData: false,
                    success: function(response){
                        if (response['statusCode'] === 201) {
                            $('#edit-roles-modal').modal('hide');

                            swal({
                                title: "Good job !",
                                text: "Role Update Successfully !",
                                type: "success"
                            }, function(isConfirm) {
                                if (isConfirm) {
                                    location.reload();
                                }
                            });
                        } else {
                            $('#edit-roles-modal').modal('hide');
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
                        console.error("Update Error:", response.responseText);
                    }
                });
            });

            function viewRolesPermissionFunction(roleID) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                let url = "{{ route('edit-roles', ':id') }}";
                let urls = url.replace(':id', roleID);
                
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        if (response.statusCode === 200) {
                            console.log(response);
                            let role = response.role;
                            let permissions = response.permissions;
                            let assignedPermissions = role.map(r => r.permission_name);
                            let temp = '';
                            let x = 0;
                            temp += `
                                <div class='row'>
                                    <div class='col-12' style="color:#005cbf;font-size: 15px">
                                        <strong>Make Sure All Information Are Correct Before To Submit The Form</strong>
                                        <strong id="errorMsg"></strong>
                                    </div>
                                </div>
                                <hr>`;
                            temp += `<form role="form" id="editRoleForm" enctype="multipart/form-data" method="POST" action="">`;

                                temp += `<div class="mb-3">
                                            <label for="name" class="form-label">
                                                Role Name <strong style="color:red;">*</strong>
                                            </label>
                                            <input type="hidden" name="role_id" class="form-control" id="roleId" value="${role[0].id}">
                                            <input type="text" name="editRoleName" class="form-control" id="editRoleName" value="${role[0].name}" readonly=\"readonly\">
                                            <div class="error" id="editRoleNameErr" style="color:red;"></div>
                                        </div>`;

                                temp += `<div class="mb-3 row">`;

                                permissions.forEach((perm, index) => {
                                    const isChecked = assignedPermissions.includes(perm.permission_name) ? 'checked' : '';
                                    temp += `
                                        <div class="col-lg-2 mb-2">
                                            <input type="checkbox" name="editPermission[]" value="${perm.permission_name}" id="editCheckbox${x}" ${isChecked}>
                                            <label for="editCheckbox${x}">&nbsp;${perm.permission_name}</label>
                                        </div>`;
                                    x++;

                                    if ((x % 6) === 0) {
                                        temp += `<div class="w-100"></div>`;
                                    }
                                });

                                temp += `</div>
                                        <div class="error" id="selecPermissionErr" style="color:red;"></div>
                                        <div class="text-end">
                                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal">
                                                <i class="fa fa-times-circle" aria-hidden="true"></i> Close
                                            </button>
                                            &nbsp;&nbsp;
                                        </div>`;
                            
                            temp += `</form>`;
                            $("div#bindRoleModatData").html(temp);
                        }
                    },
                    error: function (response) {
                        console.error("Error fetching role data:", response);
                    }
                });
            }
        </script>
    @endsection
