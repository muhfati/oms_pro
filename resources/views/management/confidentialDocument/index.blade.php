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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Confidential Document</a></li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Confidential Document</h4>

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
                            <strong>Confidential Document :</strong> Confidential Document Management.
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
                                    <h3 class="header-title mb-4">Manage Confidential Document</h3>
                                </div>
                                @if(auth()->user()->can('Create Confidential Document') || auth()->user()->can('Change Password'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <button type="button" id="addConfidentialDocument" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#confidential-document-model">
                                                <i class="mdi mdi-plus-circle"></i> Add Confidential Document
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
                                        <th>File Name</th>
                                        <th>Comment</th>
                                        <th>Status</th>
                                        <th>Receiver</th>
                                        <th>Created By</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($confidentialDocuments as $confidentialDocument)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>
                                                    <code>
                                                        <div class="col-auto">
                                                            <a href="/uploads/ConfidentialDocumentS/{{$confidentialDocument->file_name}}" target="-blank" class="btn btn-link btn-sm text-primary">
                                                                <i class="fa fa-download"></i>
                                                            </a>
                                                            <a href="/uploads/ConfidentialDocumentS/{{$confidentialDocument->file_name}}" target="-blank" class="text-primary fw-bold">confidential Document</a>
                                                        </div>
                                                    </code>
                                                </td>
                                                <td>{{$confidentialDocument->app_comment}}</td>
                                                <td>{{$confidentialDocument->status}}</td>
                                                <td>{{$confidentialDocument->receiver_first}}&nbsp;{{$confidentialDocument->receiver_middle}}&nbsp;{{$confidentialDocument->receiver_last}}</td>
                                                <td>{{$confidentialDocument->first_name}}&nbsp;{{$confidentialDocument->middle_name}}&nbsp;{{$confidentialDocument->last_name}}</td>
                                                <td>
                                                    @if($confidentialDocument->deleted_at == null && (auth()->user()->can('Change Password') || auth()->user()->can('Delete Confidential Document')))
                                                            <button type="button" onclick="confidentialDocumentBlockFunction('{{$confidentialDocument->confidential_document_id}}')" id='confidentialDocumentID' class="btn btn-danger waves-effect waves-light" title="Delete Confidential Document"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        
                                                    @else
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

         <!-- start empoyer modal form -->
         <div class="modal fade" id="confidential-document-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Confidential Document</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorMsg"> <strong>
                            </div>
                        </div><hr>

                        <form role="form" id="confidentialDocumentForm" enctype="multipart/form-data" method="POST" action="">
                            @csrf
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="requestComment" class="form-label">Request Description <strong style="color:red;">*</strong></label>
                                        <textarea name="requestComment" id="requestComment" class="form-control" rows="4"></textarea>                                              

                                        <div class="error" id="requestCommentErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                    <input type="hidden" name="upload_type_id" id="uploadTypeId" value="24">
                                        <label for="request_file_name" class="form-label">Confidential Document<strong style="color:red;">*</strong></label>
                                        <input type="file" name="request_file_name" class="form-control" id="requestFile"  placeholder="Select File">
                                        <div class="error" id="requestFileErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="receiver" class="form-label">Select Receiver Staff <strong style="color:red;">*</strong></label>
                                        <select id="receiverList" class="form-control select2 select2-multiple" data-toggle="select2" data-width="100%" multiple="multiple" data-placeholder="Choose ..." name="receiver[]">

                                        </select>
                                        <div class="error" id="receiverListErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="addConfidentialDocumentSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                        
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- empoyer modal form  -->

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

            // View all staff and display in form
            $(document).on('click','#addConfidentialDocument',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getReceiverStaff",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        console.log(response);
                        var temp = '';
                        temp +="<select class=\"form-control select2 select2-multiple\" data-toggle=\"select2\" data-width=\"100%\" multiple=\"multiple\" data-placeholder=\"Choose ...\" name=\"deduction[]\">"
                            temp +="<optgroup label=\"Select Receiver Staff\">";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['user_id']+"\">"+ response[prop]['first_name'] +" "+response[prop]['last_name']+ " -"+response[prop]['title']+ "</option>";                                });
                            temp +="</optgroup>";
                        temp +="</select>";
                        $("select#receiverList").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#requestComment', function(e){
                printError("requestCommentErr", "");
            });
            $(document).on('click', '#requestFile', function(e){
                printError("requestFileErr", "");
            });
            $(document).on('change', '#receiverList', function(e){
                printError("receiverListErr", "");
            });

            // confidential Document Validation
            $(document).on('click', '#addConfidentialDocumentSubmit', function(e){
                e.preventDefault();

                let requestComment = document.getElementById("requestComment").value;
                let requestFile = document.getElementById("requestFile").value;

                let flag1 = flag2 = true;

                var regexPdf = [".pdf", ".pdf"];

                requestFilePdf = requestFile.substring(requestFile.lastIndexOf('.'));

                if (requestComment === "") {
                    printError("requestCommentErr", "Please Enter Request Comment *");
                    flag1 = false;
                }
                else if(requestFilePdf == "")
                {
                    printError("requestFileErr", "Please Upload file*");
                    flag2 = false;
                }
                else if(regexPdf.indexOf(requestFilePdf) < 0)
                {
                    
                    printError("requestFileErr", "Upload file extension is Invalid, Pleease Upload pdf file*");
                    flag2 = false;
                }

                if (flag1 && flag2) {
                    let formData = new FormData($('#confidentialDocumentForm')[0]);

                    $("#overlay").fadeIn(300); // optional loading screen

                    $.ajax({
                        url: "{{ route('insert-confidential') }}",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response){
                            $('#confidential-document-model').modal('hide');

                            if (response.statusCode === 201) {
                                swal({
                                    title: "Good job!",
                                    text: "Confidential Document Saved Successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            } 
                            else if (response.statusCode === 404) {
                                $('#confidential-document-model').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "No data found, Fail to save Advance Salary Request",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else {
                                $('#confidential-document-model').modal('hide');
                                swal({
                                    title: "Error!",
                                    text: "Internal server error",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response){
                            $('#confidential-document-model').modal('hide');
                            swal("Error!", "Something went wrong. Please try again.", "error");
                        }
                    });
                }
            });

            // confidential Document block data
            function confidentialDocumentBlockFunction(confidentialDocumentId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-confidential',':id') }}";
                url = url.replace(':id',confidentialDocumentId);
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
                                data:{confidentialDocumentId : confidentialDocumentId
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Confidential Document Blocked Succefully !.",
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
