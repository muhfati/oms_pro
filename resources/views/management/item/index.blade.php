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
                                <li class="breadcrumb-item active">Item</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Items</h4>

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
                            <strong>Item: </strong> Item Management.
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
                                    <h3 class="header-title mb-4">Manage Item</h3>
                                </div>
                                @if(auth()->user()->can('Create Item'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <a href="{{asset('uploads/template/fund_source.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Download Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#activity-item-modal">
                                                <i class='fa fa-upload'></i> Upload Activity Item
                                            </button>
                                            &nbsp;&nbsp;
                                            <button type="button" id="addactivityItem" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#activity-item-name">
                                                <i class="mdi mdi-plus-circle"></i> Add Activity Item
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
                                        <th>Item Name</th>
                                        <th>Item Code</th>
                                        <th>Organization Name</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($items as $activityItem)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$activityItem->item_name}}</td>
                                                <td>{{$activityItem->item_code}}</td>
                                                <td>{{$activityItem->organization_name}}</td>
                                                <td>{{$activityItem->first_name}}&nbsp;{{$activityItem->last_name}}</td>
                                                <td>
                                                    @if($activityItem->deleted_at == null)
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
                                                    @if($activityItem->deleted_at == null)
                                                        @can('Update Fund Source')
                                                            <button type="button" class="btn btn-primary waves-effect waves-light" onclick="activityItemEditFunction('{{$activityItem->item_id}}')" data-bs-toggle="modal" data-bs-target="#edit-activity-item-modal">
                                                                <i class="mdi mdi-pencil"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @can('Delete Fund Source')
                                                            <button type="button" onclick="activityItemBlockFunction('{{$activityItem->item_id}}')" id='activityItemId' class="btn btn-danger waves-effect waves-light" title="Block Fund Source" title="Edit Employment Type"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endcan
                                                    @else
                                                        @can('Delete Fund Source')
                                                            <button type="button" onclick="activityItemUnBlockFunction('{{$activityItem->item_id}}')" id='activityItemId' class="btn btn-success waves-effect waves-light" title="UnBlock Employment Type"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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

        <!--start activityItem detail Modal -->
        <div class="modal fade" id="activity-item-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Activity Item</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="activityItemForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Fund Source<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="activityItem" >
                                <div class="error" id="activityItemErr" style="color:red;"></div>
                                <div class="error" id="backendError" style="color:red;"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadActivityItemSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!--end activityItem detail Modal -->

         <!-- start empoyer modal form -->
         <div class="modal fade" id="activity-item-name" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Activity Item Details</h4>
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
                                    <label for="item_name" class="form-label">Activity Item Name <strong style="color:red;">*</strong></label>
                                    <input type="text" name="item_name" class="form-control" id="activityItemName"  placeholder="Enter Activity Item Name">
                                    <div class="error" id="activityItemNameErr" style="color:red;"></div>
                                    
                                </div>
                            </div>
                            <div class='col-6'>
                                <div class="mb-3">
                                    <label for="item_code" class="form-label">Activity Item Code<strong style="color:red;">*</strong></label>
                                    <input type="text" name="item_code" class="form-control" id="activityItemCode"  placeholder="Enter Activity Item Code">
                                    <div class="error" id="activityItemCodeErr" style="color:red;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                            <button class="ladda-button btn btn-success btn-md" id="activityItemSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

        <!-- start edit activityItem modal -->
        <div class="modal fade" id="edit-activity-item-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Activity Item</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end edit activityItem modal -->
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

            //Upload Fund Source validation
            $(document).on('click', '#uploadActivityItemSubmit', function(e){
                e.preventDefault();

                var activityItem = document.getElementById("activityItem").value;

                flag = true;

                var regex = [".xlsx", ".xls"];
                activityItemExcel = activityItem.substring(activityItem.lastIndexOf('.'));
                if(activityItem == "")
                {
                    printError("activityItemErr", "Please Fund Source File *");
                    flag = false;
                }
                else if(regex.indexOf(activityItemExcel) < 0)
                {
                    
                    printError("activityItemErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#activityItemForm')[0]);
                    $.ajax({
                        url: "{{ route('insert-activityItem') }}",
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
                                        text: "Activity Item Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="Internal Server Error, Some Fund Source Already Exist, Check Uploaded Excel File Data";
                                temp+="</div>";
                                $("#backendError").html(temp);
                            }
                            else
                            {
                                var temp='';
                                temp+="<div class=\"error\" style=\"color:red;\">";
                                    temp+="You are not authorized";
                                temp+="</div>";
                                $("#backendError").html(temp);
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

            $(document).on('click', '#activityItemName', function(e){
                printError("activityItemNameErr", "");
            });

            $(document).on('click', '#activityItemCode', function(e){
                printError("activityItemCodeErr", "");
            });

            // Activity Item details validation
            $(document).on('click', '#activityItemSubmit', function(e){
                e.preventDefault();

                var activityItemName = document.getElementById("activityItemName").value;
                var activityItemCode = document.getElementById("activityItemCode").value;

                let flag1 = flag2 = true;

                var regex  = /^[a-zA-Z'’-]+(?: [a-zA-Z'’-]+)*$/;

                if(activityItemName == "")
                {
                    printError("activityItemNameErr", "Please Enter Actitvity Item Name *");
                    flag1 = false;
                }
                else if(regex.test(activityItemName) === false)
                {
                    printError("activityItemNameErr", "Activity Item Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(activityItemCode == "")
                {
                    printError("activityItemCodeErr", "Please Enter Activity Item Code *");
                    flag2 = false;
                }

                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');

                    $.ajax({
                        url: "{{ route('insert-activityItem') }}",
                        type: "POST",
                        dataType: "json",
                        data: {activityItemName:activityItemName,activityItemCode:activityItemCode,_token},
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#activity-item-name').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Activity Item Saved Successfully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#activity-item-name').modal('hide');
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
                            else if(response['statusCode'] === 400)
                            {
                                $('#activity-item-name').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Activity Item Name Already Exist ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#activity-item-name').modal('hide');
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

            //Activity Item edit data
            function activityItemEditFunction(activityItemId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                let organization_id = null;
                var url= "{{ route('edit-activityItem',':id') }}";
                urls = url.replace(':id',activityItemId);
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
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<input type=\"hidden\" name=\"item_id\" id=\"editactivityItemId\" value=\""+response[0][0]['item_id'] +"\">";
                                            temp +="<label for=\"item_name\" class=\"form-label\">Activity Item Name <strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"item_name\" class=\"form-control\" id=\"editActivityItemName\"  placeholder=\"Enter Activity Item Name\" value=\""+response[0][0]['item_name'] +"\">";
                                            temp +="<div class=\"error\" id=\"editActivityItemNameErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"col-6\">";
                                        temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"item_code\" class=\"form-label\">Activity Item Code<strong style=\"color:red;\">*</strong></label>";
                                            temp +="<input type=\"text\" name=\"item_code\" class=\"form-control\" id=\"editActivityItemCode\"  placeholder=\"Enter Activity Item Code\" value=\""+response[0][0]['item_code'] +"\">";
                                            temp +="<div class=\"error\" id=\"editActivityItemCodeErr\" style=\"color:red;\"></div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";

                                temp +="<div class=\"text-end\">";
                                    temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                    temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editActivityItemSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                temp +=" </div>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                    },
                    error: function (response){
                    }
                });
            }

            $(document).on('click', '#editActivityItemName', function(e){
                printError("editActivityItemNameErr", "");
            });

            $(document).on('click', '#editActivityItemCode', function(e){
                printError("editActivityItemCodeErr", "");
            });

            //Update Activity Item validation
            $(document).on('click', '#editActivityItemSubmit', function(e){
                e.preventDefault();
                var activityItemId = document.getElementById("editactivityItemId").value;
                var activityItemName = document.getElementById("editActivityItemName").value;
                var activityItemCode = document.getElementById("editActivityItemCode").value;

                let flag1 = flag2 = true;

                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(activityItemName == "")
                {
                    printError("activityItemNameErr", "Please Enter Actitvity Item Name *");
                    flag1 = false;
                }
                else if(regex.test(activityItemName) === false)
                {
                    printError("activityItemNameErr", "Activity Item Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(activityItemCode == "")
                {
                    printError("activityItemCodeErr", "Please Enter Activity Item Code *");
                    flag2 = false;
                }


                if(flag1 == true && flag2 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    var url= "{{ route('update-activityItem',':id') }}";
                    urls = url.replace(':id',activityItemId);
                    $.ajax({
                        url: urls,
                        type: "PATCH",
                        dataType: "json",
                        data: {activityItemId:activityItemId,activityItemName:activityItemName,activityItemCode:activityItemCode,_token},
                        success: function(response){
                            setTimeout(function(){
                                $("#overlay").fadeOut(300);
                            },500);
                            if(response['statusCode'] == 201)
                            {
                                $('#edit-activity-item-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Activity Item Updated Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#edit-activity-item-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal Server Error, Some thing went wrong",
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
                                $('#edit-activity-item-modal').modal('hide');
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

            // Fund Source Type block data
            function activityItemBlockFunction(activityItemID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-activityItem',':id') }}";
                url = url.replace(':id',activityItemID);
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
                                data:{activityItemID : activityItemID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Activity Item Blocked Succefully !.",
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

            // Fund Source Type unblock data
            function activityItemUnBlockFunction(activityItemID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-activityItem',':id') }}";
                urls = url.replace(':id',activityItemID);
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
                                data:{activityItemID : activityItemID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Activity Item Activated Succefully !.",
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
