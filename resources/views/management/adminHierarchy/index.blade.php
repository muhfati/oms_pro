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
                                <li class="breadcrumb-item active">Admin Hierarchies</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Admin Hierarchies</h4>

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
                            <strong>Admin Hierarchy :</strong> Admin Hierarchies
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
                                @can('Create Admin Hierarchy')
                                    <div class="row mb-2">
                                        <div class="col-sm-4">
                                            <h3 class="header-title mb-4">Manage Admin Hierarchy</h3>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="text-sm-end mt-2 mt-sm-0">
                                                <a href="{{asset('uploads/template/admin_hierarchy.xlsx')}}" class="text-muted fw-bold">
                                                    <i class='fa fa-download'></i> Download Template
                                                </a>
                                                &nbsp; &nbsp;
                                                <button type="button" id="uploadAminHierarchy" class="btn btn-md btn-success waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#admin-hierarchy-modal">
                                                    <i class='fa fa-upload'></i> Upload Admin Hierarchy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endcan
                            @endif
                            <div class="table-responsive">
                                <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                    <thead>
                                    <tr>
                                        <th>S/No</th>
                                        <th>Hierarchy Name</th>
                                        <th>Parent Name</th>
                                        <th>Organization Name</th>
                                        <th>Is Working Area</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($adminHierarchies as $adminHierarchy)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$adminHierarchy->admin_hierarchy_name}}</td>
                                                <td>{{$adminHierarchy->parent_name}}</td>
                                                <td>{{$adminHierarchy->organization_name}}</td>
                                                <td>
                                                    @if($adminHierarchy->is_working_area == 1)
                                                        <strong style="color:green;">True</strong>
                                                    @else
                                                        <strong style="color:red;">False</strong>
                                                    @endif
                                            </td>
                                                <td>{{$adminHierarchy->first_name}}&nbsp;{{$adminHierarchy->last_name}}</td>
                                                <td>
                                                    @if($adminHierarchy->deleted_at == null)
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
                                                    @if($adminHierarchy->deleted_at == null)
                                                        @can('Delete Admin Hierarchy')
                                                            <button type="button" onclick="hierarchyBlockFunction('{{$adminHierarchy->admin_hierarchy_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Admin Hierarchys" title="Edit Admin Hierarchy"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @can('Delete Admin Hierarchy')
                                                            <button type="button" onclick="hierarchyUnBlockFunction('{{$adminHierarchy->admin_hierarchy_id}}')" id='maritalID' class="btn btn-success waves-effect waves-light" title="UnBlock Admin Hierarchys"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

        <!--start adminHierarchy detail Modal -->
        <div class="modal fade" id="admin-hierarchy-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Admin Hierarchy</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="adminHierarchyForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <div class="error" id="backendError" style="color:red;"></div>
                                <label for="name" class="form-label">Upload adminHierarchy<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="adminHierarchy" >
                                <div class="error" id="adminHierarchyErr" style="color:red;"></div>
                                
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="adminHierarchySubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!--end adminHierarchy detail Modal -->

        <!-- start edit adminHierarchy modal -->
        <div class="modal fade" id="edit-admin-hierarchy-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Admin Hierarchy</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit adminHierarchy modal -->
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

            $(document).on('click', '#uploadAminHierarchy', function(e){
                printError("backendError", "");
            });

            //Upload Admin Hierarchy validation
            $(document).on('click', '#adminHierarchySubmit', function(e){
                e.preventDefault();
                
                var adminHierarchy = document.getElementById("adminHierarchy").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                adminHierarchyExcel = adminHierarchy.substring(adminHierarchy.lastIndexOf('.'));
                if(adminHierarchy == "")
                {
                    printError("adminHierarchyErr", "Please Upload Admin Hierarchy File *");
                    flag = false;
                }
                else if(regex.indexOf(adminHierarchyExcel) < 0)
                {
                    
                    printError("adminHierarchyErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#adminHierarchyForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-adminHierarchy') }}",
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
                                        text: "Admin Hierarchy Saved Succefully !.",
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
                                        text: "Internal Server error, Some Admin Hierarchy Already Exist, Check Uploaded Excel File Data",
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
                                $('#admin-hierarchy-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not authorized",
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

            // Admin Hierarchy block data
            function hierarchyBlockFunction(adminHierarchyID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-adminHierarchy',':id') }}";
                url = url.replace(':id',adminHierarchyID);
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
                                data:{adminHierarchyID : adminHierarchyID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Admin Hierarchy Blocked Succefully !.",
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

                        } else{
                            swal("Cancelled", "Your imaginary file is safe :)", "error");
                        }
                });
            }

            // Admin Hierarchy unblock data
            function hierarchyUnBlockFunction(adminHierarchyID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-adminHierarchy',':id') }}";
                urls = url.replace(':id',adminHierarchyID);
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
                                data:{adminHierarchyID : adminHierarchyID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Admin Hierarchy Activated Succefully !.",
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
