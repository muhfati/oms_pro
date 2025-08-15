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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Training</a></li>
                                <li class="breadcrumb-item active">Training</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Training</h4>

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
                            <strong>Training: </strong> Training Management.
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
                                    <h3 class="header-title mb-4">Manage Training</h3>
                                </div>
                                @if(auth()->user()->can('Create Training') || auth()->user()->can('Create Project'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            
                                            &nbsp;&nbsp;
                                            <button type="button" id="addTraining" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#add-training-modal">
                                                <i class="mdi mdi-plus-circle"></i> Add Training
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
                                        <th>Training Ttitle</th>
                                        <th>Halll Name</th>
                                        <th>Start Date</th>
                                        <th>Expire Date</th>
                                        <th>Type Name</th>
                                        <th>Created By</th>
                                        <th>Status</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($trainings as $training)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$training->training_name}}</td>
                                                <td>{{$training->training_hall}}</td>
                                                <td>{{$training->start_date}}</td>
                                                <td>{{$training->expire_date}}</td>
                                                <td>
                                                    @if($training->is_training)
                                                        Training
                                                    @else
                                                        Job Announcement
                                                    @endif
                                                </td>
                                                <td>{{$training->first_name}}&nbsp;{{$training->last_name}}</td>
                                                <td>
                                                    @if($training->deleted_at == null)
                                                        Active
                                                    @else
                                                        Not Active
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($training->deleted_at == null)
                                                       
                                                        @if(!$training->is_published)
                                                            @if(auth()->user()->can('Update Training') || auth()->user()->can('Update Project'))
                                                                <button type="button" class="btn btn-primary waves-effect waves-light" onclick="trainingEditFunction('{{$training->training_id}}')" data-bs-toggle="modal" data-bs-target="#edit-training-modal" title="Edit training">
                                                                    <i class="mdi mdi-pencil"></i>
                                                                </button>&nbsp;&nbsp;
                                                            @endif
                                                            @if(auth()->user()->can('Delete Training') || auth()->user()->can('Delete Project'))
                                                                <button type="button" onclick="trainingBlockFunction('{{$training->training_id}}')" id='advertisementId' class="btn btn-danger waves-effect waves-light" title="Block training"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                            @endif
                                                            @if(auth()->user()->can('Delete Training') || auth()->user()->can('Delete Project'))
                                                                <button type="button" onclick="trainingPublishedFunction('{{$training->training_id}}')" id='advertisementId' class="btn btn-primary waves-effect waves-light"  title="Publish training"><i class="fa fa-check"></i></button>&nbsp;&nbsp;
                                                            @endif
                                                        @endif
                                                    @else
                                                        @if(auth()->user()->can('Delete Training') || auth()->user()->can('Delete Project'))
                                                            <button type="button" onclick="trainingUnBlockFunction('{{$training->training_id}}')" id='advertisementId' class="btn btn-success waves-effect waves-light" title="UnBlock training"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                        @endif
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
            </div>
        </div>

        <div class="modal fade" id="add-training-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Training</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                
                            </div>
                        </div>
                        <hr>
                        <form role="form" id="trainingForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="trainingName" class="form-label">Training Titile <strong style="color:red;">*</strong></label>
                                        <input type="text" name="trainingName" class="form-control" id="trainingName"  placeholder="Enter Training Titile">
                                        <div class="error" id="trainingNameErr" style="color:red;"></div>
                                        
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="trainingHall" class="form-label">Training Hall <strong style="color:red;">*</strong></label>
                                        <input type="text" name="trainingHall" class="form-control" id="trainingHall"  placeholder="Enter Training Hall">
                                        <div class="error" id="trainingHallErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="startDate" class="form-label">Start Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="startDate" class="form-control" id="startDate"  placeholder="Enter Training Start Date" min="<?php echo date('Y-m-d', strtotime('-1 days')); ?>">
                                        <div class="error" id="startDateErr" style="color:red;"></div>
                                        
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="expireDate" class="form-label">Expire Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="expireDate" class="form-control" id="expireDate"  placeholder="Enter Training End Date" min="<?php echo date('Y-m-d', strtotime('-1 days')); ?>">
                                        <div class="error" id="expireDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="selectConsideration" class="form-label">Special Consideration <strong style="color:red;">*</strong></label>
                                        <select name="selectConsideration" id="selectConsideration" class="form-control select2" data-toggle="select2" data-width="100%">
                                            <option value="" selected disabled >Select Special Consideration</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Both">Both</option>
                                        </select>
                                        <div class="error" id="selectConsiderationErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Training Description <strong style="color:red;">*</strong></label>
                                        <textarea name="description" id="description" class="form-control" rows="8"></textarea>                                              
                                        <div class="error" id="descriptionErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="trainingSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="edit-training-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Training</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatEditData">
                                 
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="view-training-more-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All Training Details</h4>
                    </div>
                    <div class="modal-body" id="bindAdvertMoreDetails">
                                 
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
        <script src="{{asset('assets/adminAssets/libs/select2/js/select2.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/js/pages/form-advanced.init.js')}}"></script>
        <script src="{{asset('assets/adminAssets/js/pages/tickets.js')}}"></script>
        <script language="JavaScript" type="text/javascript">

            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                }
            })

            //close and refresh Activity 
            $(document).on('click', '#closedModal', function(e){
                location.reload();
            });

            $(document).on('click', '#trainingName', function(e){
                printError("trainingNameErr", "");
            });
            $(document).on('click', '#trainingHall', function(e){
                printError("trainingHallErr", "");
            });
            $(document).on('click', '#startDate', function(e){
                printError("startDateErr", "");
            });
            $(document).on('change', '#expireDate', function(e){
                printError("expireDateErr", "");
            });
            $(document).on('change', '#description', function(e){
                printError("descriptionErr", "");
            });
            $(document).on('change', '#selectConsideration', function(e){
                printError("selectConsiderationErr", "");
            });

            // training details validation
            $(document).on('click', '#trainingSubmit', function(e){
                e.preventDefault();

                var trainingName = document.getElementById("trainingName").value;
                var positionName = document.getElementById("trainingHall").value;
                var startDate = document.getElementById("startDate").value;
                var endDate = document.getElementById("expireDate").value;
                var description = document.getElementById("description").value;
                var selectConsideration = document.getElementById("selectConsideration").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(trainingName == "")
                {
                    printError("trainingNameErr", "Please Enter Training Name *");
                    flag1 = false;
                }
                else if(regex.test(trainingName) === false)
                {
                    printError("trainingNameErr", "Training Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(positionName == "")
                {
                    printError("trainingHallErr", "Please Enter Training Hall *");
                    flag2 = false;
                }
                else if(regex.test(positionName) === false)
                {
                    printError("trainingHallErr", "training Hall Does not Contain Number *");
                    flag2 = false;
                }
                else if(startDate == "")
                {
                    printError("startDateErr", "Please Select Start Date *");
                    flag3 = false;
                }
                else if(endDate == "")
                {
                    printError("expireDateErr", "Please Select Expire Date*");
                    flag4 = false;
                }
                else if(selectConsideration == "")
                {
                    printError("selectConsiderationErr", "Please Select Consideratione*");
                    flag5 = false;
                }

                if(description == "")
                {
                    printError("descriptionErr", "Please Enter Description *");
                    flag6 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');

                    let  formData = new FormData($('#trainingForm')[0]);
                     var urls= "{{ route('insert-training') }}";
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: urls,
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#add-training-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Training Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 500)
                            {
                                $('#add-training-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal server error,Some thing went wrong Please Check your data input " + response['message'],
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 408)
                            {
                                $('#add-training-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Fail to save training, Something went wrong",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#add-training-modal').modal('hide');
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

            //advertisement edit data
            function trainingEditFunction(trainingId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                let url = "{{ route('edit-training', ':id') }}".replace(':id', trainingId);

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        let data = response[0][0];
                        let temp = '';

                        temp += "<div class=\"modal-body\">";
                        temp += "<form role=\"form\" id=\"editTrainingForm\" enctype=\"multipart/form-data\" method=\"POST\">";
                        temp += "<input type=\"hidden\" id=\"editTrainingId\"  name=\"training_id\" value=\"" + data['training_id'] + "\">";

                        // Advertisement Name
                        temp += "<div class=\"mb-3\">";
                        temp += "<label class=\"form-label\" for=\"editTrainingName\">Advertisement Name <strong style=\"color:red;\">*</strong></label>";
                        temp += "<input type=\"text\" name=\"editTrainingName\" id=\"editTrainingName\" class=\"form-control\" value=\"" + data['training_name'] + "\">";
                        temp += "<div class=\"error\" id=\"editTrainingNameErr\" style=\"color:red;\"></div>";
                        temp += "</div>";

                        // Position Name
                        temp += "<div class=\"mb-3\">";
                        temp += "<label class=\"form-label\" for=\"editTrainingHall\">Position Name <strong style=\"color:red;\">*</strong></label>";
                        temp += "<input type=\"text\" name=\"editTrainingHall\" id=\"editTrainingHall\" class=\"form-control\" value=\"" + data['training_hall'] + "\">";
                        temp += "<div class=\"error\" id=\"editTrainingHallErr\" style=\"color:red;\"></div>";
                        temp += "</div>";

                        // Start & Expire Date
                        temp += "<div class=\"row\">";
                        temp += "<div class=\"col-md-6\">";
                        temp += "<label for=\"editStartDate\">Start Date <strong style=\"color:red;\">*</strong></label>";
                        temp += "<input type=\"date\" name=\"editStartDate\" id=\"editStartDate\" class=\"form-control\" value=\"" + data['start_date'] + "\">";
                        temp += "<div class=\"error\" id=\"editStartDateErr\" style=\"color:red;\"></div>";
                        temp += "</div>";

                        temp += "<div class=\"col-md-6\">";
                        temp += "<label for=\"editExpireDate\">Expire Date <strong style=\"color:red;\">*</strong></label>";
                        temp += "<input type=\"date\" name=\"editExpireDate\" id=\"editExpireDate\" class=\"form-control\" value=\"" + data['expire_date'] + "\">";
                        temp += "<div class=\"error\" id=\"editExpireDateErr\" style=\"color:red;\"></div>";
                        temp += "</div>";
                        temp += "</div>";

                        // === Row 2: Work Experience and Consideration ===
                        temp += "<div class='row'>";
                            // Special Consideration
                            temp += "<div class='col-12'>";
                                temp += "<div class='mb-3'>";
                                    temp += "<label for='editSelectConsideration' class='form-label'>Special Consideration <strong style='color:red;'>*</strong></label>";
                                    temp += "<select name='editSelectConsideration' id='editSelectConsideration' class='form-control select2' data-toggle='select2' data-width='100%'>";
                                        temp += "<option value='' disabled>Select Special Consideration</option>";
                                        temp += "<option value='Male'" + (data['special_consideration'] === 'Male' ? ' selected' : '') + ">Male</option>";
                                        temp += "<option value='Female'" + (data['special_consideration'] === 'Female' ? ' selected' : '') + ">Female</option>";
                                        temp += "<option value='Both'" + (data['special_consideration'] === 'Both' ? ' selected' : '') + ">Both</option>";
                                    temp += "</select>";
                                    temp += "<div class='error' id='editSelectConsiderationErr' style='color:red;'></div>";
                                temp += "</div>";
                            temp += "</div>";
                        temp += "</div>";

                        // Description
                        temp += "<div class=\"mb-3\">";
                        temp += "<label for=\"editDescription\">Description <strong style=\"color:red;\">*</strong></label>";
                        temp += "<textarea name=\"editDescription\" id=\"editDescription\" class=\"form-control\" rows=\"6\">" + data['description'] + "</textarea>";
                        temp += "<div class=\"error\" id=\"editDescriptionErr\" style=\"color:red;\"></div>";
                        temp += "</div>";

                        // Footer Buttons
                        temp += "<div class=\"text-end\">";
                        temp += "<button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Close</button> ";
                        temp += "<button type=\"submit\" class=\"btn btn-success\" id=\"editTrainingSubmit\">Save Data</button>";
                        temp += "</div>";

                        temp += "</form></div>";

                        // Inject the HTML
                        $("div#bindModatEditData").html(temp);

                        // Optional: initialize select2 if needed
                        $(".select2").select2({
                            dropdownParent: $('#edit-training-modal')
                        });
                    },
                    error: function(err) {
                        console.error("Error loading advertisement data:", err);
                    }
                });
            }


            $(document).on('click', '#editTrainingName', function(e){
                printError("editTrainingNameErr", "");
            });
            $(document).on('click', '#editTrainingHall', function(e){
                printError("editTrainingHallErr", "");
            });
            $(document).on('click', '#editStartDate', function(e){
                printError("editStartDateErr", "");
            });
            $(document).on('click', '#editExpireDate', function(e){
                printError("editExpireDateErr", "");
            });
            $(document).on('change', '#editDescription', function(e){
                printError("editDescriptionErr", "");
            });
            $(document).on('change', '#editSelectConsideration', function(e){
                printError("editSelectConsiderationErr", "");
            });

            //Update training validation
            $(document).on('click', '#editTrainingSubmit', function(e){
                e.preventDefault();
                var advertisementId = document.getElementById("editTrainingId").value;
                var trainingName = document.getElementById("editTrainingName").value;
                var trainingHall = document.getElementById("editTrainingHall").value;
                var startDate = document.getElementById("editStartDate").value;
                var expireDate = document.getElementById("editExpireDate").value;
                var description = document.getElementById("editDescription").value;
                var selectConsideration = document.getElementById("editSelectConsideration").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(trainingName == "")
                {
                    printError("editTrainingNameErr", "Please Enter Training Name *");
                    flag1 = false;
                }
                else if(regex.test(trainingName) === false)
                {
                    printError("editTrainingNameErr", "Training Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(trainingHall == "")
                {
                    printError("editTrainingHallErr", "Please Enter Training Hall *");
                    flag2 = false;
                }
                else if(regex.test(trainingHall) === false)
                {
                    printError("editTrainingHallErr", "Training Hall Does not Contain Number *");
                    flag2 = false;
                }
                else if(startDate == "")
                {
                    printError("startDateErr", "Please Select Start Date *");
                    flag3 = false;
                }
                else if(expireDate == "")
                {
                    printError("expireDateErr", "Please Select Expire Date*");
                    flag4 = false;
                }
                else if(selectConsideration == "")
                {
                    printError("editSelectConsiderationErr", "Please Select Consideratione*");
                    flag4 = false;
                }

                if(description == "")
                {
                    printError("descriptionErr", "Please Enter Description *");
                    flag6 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true) {
                    
                    let  formData = new FormData($('#editTrainingForm')[0]);
                    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                    formData.append('_method', 'PATCH');
                    var url= "{{ route('update-training',':id') }}";
                    urls = url.replace(':id',advertisementId);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: urls,
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#edit-training-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Training Updated Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 500)
                            {
                                $('#edit-training-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal server error,Some thing went wrong Please Check your data input " + response['message'],
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 408)
                            {
                                $('#edit-training-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Fail to save training, Something went wrong",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#edit-training-modal').modal('hide');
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

            // training block data
            function trainingBlockFunction(advertisementID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-training',':id') }}";
                url = url.replace(':id',advertisementID);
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
                                data:{advertisementID : advertisementID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Training Blocked Succefully !.",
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

            // training unblock data
            function trainingUnBlockFunction(advertisementID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-training',':id') }}";
                urls = url.replace(':id',advertisementID);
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
                                data:{advertisementID : advertisementID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Trainig Activated Succefully !.",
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


            // advertisement block data
            function trainingPublishedFunction(advertisementID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('publishTraining',':id') }}";
                url = url.replace(':id',advertisementID);
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to recover this imaginary file!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#0275d8",
                    confirmButtonText: "Yes, Published it !",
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
                                data:{advertisementID : advertisementID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                            title: "Good job !",
                                            text: "Traiining Published Succefully !.",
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
        </script>
    @endsection
