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
                                <li class="breadcrumb-item active">Stage and Status</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Stage and Status</h4>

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
                            <strong>Satge and Status :</strong>Stage and Status Management.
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
                                    <h3 class="header-title mb-4">Manage Stage and Status</h3>
                                </div>
                                @if(auth()->user()->hasRole('ROLE ADMIN'))
                                    @if(auth()->user()->can('Create Stage'))
                                        <div class="col-sm-8">
                                            <div class="text-sm-end mt-2 mt-sm-0">
                                                <a href="{{asset('uploads/template/stage.xlsx')}}" class="text-muted fw-bold">
                                                    <i class='fa fa-download'></i> Download Template</a>
                                                &nbsp;&nbsp;
                                                <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#stage-status-model">
                                                    <i class='fa fa-upload'></i> Upload Stage and Status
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
                                        <th>Status Name</th>
                                        <th>Status Code</th>
                                        <th>Stage Name</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($stageStatus as $stageStatus)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$stageStatus->status_name}}</td>
                                                <td>{{$stageStatus->status_code}}</td>
                                                <td>{{$stageStatus->stage_name}}</td>
                                                <td>{{$stageStatus->first_name}}&nbsp;{{$stageStatus->last_name}}</td>
                                                <td>
                                                    @if($stageStatus->deleted_at == null)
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
                                                    @if($stageStatus->deleted_at == null)
                                                        @can('Update Stage')
                                                            <button id="editBank" type="button" class="btn btn-primary waves-effect waves-light" onclick="stageStatusEditFunction('{{$stageStatus->stage_id}}')" data-bs-toggle="modal" data-bs-target="#edit-stage-status-model">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Stage')
                                                            <button type="button" onclick="stageStatusBlockFunction('{{$stageStatus->stage_id}}')" id='stageStatusId' class="btn btn-danger waves-effect waves-light" title="Edit Stage"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @can('Delete Stage')
                                                            <button type="button" onclick="stageStatusUnBlockFunction('{{$stageStatus->stage_id}}')" id='stageStatusId' class="btn btn-success waves-effect waves-light" title="UnBlock Bank"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

        <!--start bank detail Modal -->
        <div class="modal fade" id="stage-status-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Stage with Status</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="stageStatusForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Upload Stage<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="stageStatusUpload" >
                                <div class="error" id="stageStatusUploadErr" style="color:red;"></div>
                                <div class="error" id="stageStatusUploadBackErr" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadStageStatusSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!--end stageStatus detail Modal -->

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

            $(document).on('click', '#stageStatusUpload', function(e){
                printError("stageStatusNameErr", "");
            });

            //Upload stageStatus validation
            $(document).on('click', '#uploadStageStatusSubmit', function(e){
                e.preventDefault();

                var stageStatus = document.getElementById("stageStatusUpload").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                stageStatusExcel = stageStatus.substring(stageStatus.lastIndexOf('.'));
                if(stageStatus == "")
                {
                    printError("stageStatusUploadBackErr", "");
                    printError("stageStatusUploadErr", "Please Upload stage with status File *");
                    flag = false;
                }
                else if(regex.indexOf(stageStatusExcel) < 0)
                {
                    printError("stageStatusUploadBackErr", "");
                    printError("stageStatusUploadErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }
                
                if(flag == true ) {
                    let  formData = new FormData($('#stageStatusForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-stage') }}",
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
                                        text: "Stage Status Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['message'] == 'Internal Server Error')
                            {
                                printError("stageStatusErr", "");
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="Some stageStatus Name Already Exist, Check Uploaded Excel File Data";
                                temp+="</div>";
                                $("#stageStatusBackErr").html(temp);
                            }
                            else
                            {
                                printError("stageStatusErr", "");
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="stageStatus Name Already Exist";
                                temp+="</div>";
                                $("#stageStatusBackErr").html(temp);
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

            // stageStatus block data
            function stageStatusBlockFunction(stageStatusId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-stage',':id') }}";
                url = url.replace(':id',stageStatusId);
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
                                data:{stageStatusId : stageStatusId
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Stage with Status Blocked Succefully !.",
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

            // stageStatus unblock data
            function stageStatusUnBlockFunction(stageStatusId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-stage',':id') }}";
                urls = url.replace(':id',stageStatusId);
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
                                data:{stageStatusId : stageStatusId
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Stage with Status Activated Succefully !.",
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
