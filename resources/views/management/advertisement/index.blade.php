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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Recruitment</a></li>
                                <li class="breadcrumb-item active">Advertisement</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Advertisement</h4>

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
                            <strong>Advertisement: </strong> Advertisement Management.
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
                                    <h3 class="header-title mb-4">Manage Advertisement</h3>
                                </div>
                                @if(auth()->user()->can('Create Advertisement'))
                                    <div class="col-sm-8">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            
                                            &nbsp;&nbsp;
                                            <button type="button" id="addAdvertisement" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#add-advertisement-modal">
                                                <i class="mdi mdi-plus-circle"></i> Add Advertisement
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
                                        <th>Advertisement Ttitle</th>
                                        <th>Start Date</th>
                                        <th>Expire Date</th>
                                        <th>Type Name</th>
                                        <th>Created By</th>
                                        <th class="hidden-sm">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i =1; ?>
                                        @foreach($advertisements as $advertisement)
                                            <tr>
                                                <td><b>{{$i}}</b></td>
                                                <td>{{$advertisement->advertisement_name}}</td>
                                                <td>{{$advertisement->start_date}}</td>
                                                <td>{{$advertisement->expire_date}}</td>
                                                <td>
                                                    @if($advertisement->is_training)
                                                        Training
                                                    @else
                                                        Job Announcement
                                                    @endif
                                                </td>
                                                <td>{{$advertisement->first_name}}&nbsp;{{$advertisement->last_name}}</td>
                                                <td>
                                                    @if($advertisement->deleted_at == null)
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
                                                    @if($advertisement->deleted_at == null)
                                                        @can('View Advertisement')
                                                            <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewAdvertDetailFunction('{{$advertisement->advertisement_id}}')" data-bs-toggle="modal" data-bs-target="#view-advert-more-modal" title="View More">
                                                                <i class="mdi mdi-eye"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endcan
                                                        @if(!$advertisement->is_published)
                                                            @can('Update Advertisement')
                                                                <button type="button" class="btn btn-primary waves-effect waves-light" onclick="advertisementEditFunction('{{$advertisement->advertisement_id}}')" data-bs-toggle="modal" data-bs-target="#edit-advertisement-modal" title="Edit Advertisement">
                                                                    <i class="mdi mdi-pencil"></i>
                                                                </button>&nbsp;&nbsp;
                                                            @endcan
                                                            @can('Delete Advertisement')
                                                                <button type="button" onclick="advertisementBlockFunction('{{$advertisement->advertisement_id}}')" id='advertisementId' class="btn btn-danger waves-effect waves-light" title="Block Advertisement"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                            @endcan
                                                            @can('Delete Advertisement')
                                                                <button type="button" onclick="advertisementPublishedFunction('{{$advertisement->advertisement_id}}')" id='advertisementId' class="btn btn-primary waves-effect waves-light"  title="Publish Advertisement"><i class="fa fa-check"></i></button>&nbsp;&nbsp;
                                                            @endcan
                                                        @endif
                                                    @else
                                                        @can('Delete Advertisement')
                                                            <button type="button" onclick="advertisementUnBlockFunction('{{$advertisement->advertisement_id}}')" id='advertisementId' class="btn btn-success waves-effect waves-light" title="UnBlock Advertisement"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>&nbsp;&nbsp;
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
            </div>
        </div>

         <div class="modal fade" id="add-advertisement-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Advertisement</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                
                            </div>
                        </div>
                        <hr>
                        <form role="form" id="advertisementForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="advertisementName" class="form-label">Advertisement Titile <strong style="color:red;">*</strong></label>
                                        <input type="text" name="advertisementName" class="form-control" id="advertisementName"  placeholder="Enter Advertisement Titile">
                                        <div class="error" id="advertisementNameErr" style="color:red;"></div>
                                        
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="positionName" class="form-label">Advertisement Position <strong style="color:red;">*</strong></label>
                                        <input type="text" name="positionName" class="form-control" id="positionName"  placeholder="Enter Advertisement Position">
                                        <div class="error" id="positionNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="startDate" class="form-label">Start Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="startDate" class="form-control" id="startDate"  placeholder="Enter Advertisement Start Date" min="<?php echo date('Y-m-d', strtotime('-1 days')); ?>">
                                        <div class="error" id="startDateErr" style="color:red;"></div>
                                        
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="expireDate" class="form-label">Expire Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="expireDate" class="form-control" id="expireDate"  placeholder="Enter Advertisement End Date" min="<?php echo date('Y-m-d', strtotime('-1 days')); ?>">
                                        <div class="error" id="expireDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="selectWorkingArea" class="form-label">Working Area <strong style="color:red;">*</strong></label>
                                        <select name="selectWorkingArea" id="selectWorkingArea" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectWorkingAreaErr" style="color:red;"></div>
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
                                        <label for="workExperience" class="form-label">Minimum Experience<strong style="color:red;">*</strong></label>
                                        <input type="number" name="workExperience" class="form-control" id="workExperience"  placeholder="Enter Minimum Experience" >
                                        <div class="error" id="workExperienceErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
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
                            <div class="mb-3">
                                <label class="form-label" for="isTraining">Is Training <strong style="color:red;">*</strong></label>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input type="radio" name="isTraining" id="yesItIs" value="Yes" class="form-check-input">
                                            <label class="form-check-label" for="yesItIs">Yes, It is</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input type="radio" name="isTraining" id="noIsNot" value="No" class="form-check-input">
                                            <label class="form-check-label" for="noIsNot">No, Is Not</label>
                                            
                                        </div>
                                    </div>
                                    <div class="error" id="isTrainingErr" style="color:red;"></div>
                                </div>
                            </div>

                            <div id="bindProgramsList" style="display:none;">

                            </div> 

                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Advertisement Description <strong style="color:red;">*</strong></label>
                                        <textarea name="description" id="description" class="form-control" rows="8"></textarea>                                              
                                        <div class="error" id="descriptionErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="advertisementSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="edit-advertisement-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Advertisement</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatEditData">
                                 
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="view-advert-more-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All Advertisement Details</h4>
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


            document.querySelectorAll('input[name="isTraining"]').forEach((elem) => {
                elem.addEventListener("change", function(event) {
                    let _token   = $('meta[name="csrf-token"]').attr('content'); 
                    var assetTypeId =$(this).val();
                    var hiddenCapacityForm = document.getElementById("bindProgramsList");
                    if(assetTypeId === 'Yes'){
                        hiddenCapacityForm.style.display = "none";
                    }
                    else
                    {   
                        hiddenCapacityForm.style.display = "block";
                        var url = "{{ route('getAllProgram') }}";
                        $.ajax({
                            url: url,
                            type: "GET",
                            dataType: 'json',
                            success: function(response) {
                                let temp = '';

                                if (response['statusCode'] === 200) {
                                    let assetList = response[0];

                                    if (Array.isArray(assetList) && Array.isArray(assetList[0])) {
                                        assetList = assetList[0];
                                    }

                                    temp += "<div id=\"bindProgramsList\">";
                                    if (Array.isArray(assetList)) {
                                        for (let i = 0; i < assetList.length; i++) {
                                            let value1 = assetList[i];
                                            let value2 = assetList[i + 1];

                                            temp += "<div class=\"row mb-3\">";

                                            if (value1) {
                                                temp += "<div class=\"col-md-6\">";
                                                temp += "<label style=\"cursor:pointer;\">";
                                                temp += "<input type=\"checkbox\" name=\"selected_program_id[]\" value=\"" + value1['programs_id'] + "\" class=\"selected_program_id\" style=\"margin-right:5px;\">";
                                                temp += value1['program_name'];
                                                temp += "</label>";
                                                temp += "</div>";
                                            }

                                            if (value2) {
                                                temp += "<div class=\"col-md-6\">";
                                                temp += "<label style=\"cursor:pointer;\">";
                                                temp += "<input type=\"checkbox\" name=\"selected_program_id[]\" value=\"" + value2['programs_id'] + "\" class=\"selected_program_id\" style=\"margin-right:5px;\">";
                                                temp += value2['program_name'];
                                                temp += "</label>";
                                                temp += "</div>";
                                                i++;
                                            } else {
                                                temp += "<div class=\"col-md-6\"></div>";
                                            }

                                            temp += "</div>"; // Close row
                                        }
                                    }
                                    temp += "</div>";
                                    temp += "<div class=\"error\" id=\"selectProgramErr\" style=\"color:red;\"></div>";

                                    $("div#bindProgramsList").html(temp);

                                } else {
                                    temp += "<div class=\"modal-body\">";
                                    temp += "<div class=\"row align-items-center\" style=\"margin-bottom: 20px\">";
                                    temp += "<div class=\"col-sm-12\">";
                                    temp += "<div class=\"text-center my-3 my-sm-0\">";
                                    temp += "<h3 class=\"page-title\" style=\"color:rgb(19, 19, 18);\">No Data Found</h3>";
                                    temp += "</div></div></div>";
                                    temp += "<div class=\"text-end\">";
                                    temp += "</div></div>";

                                    $("div#bindProgramsList").html(temp);
                                }
                            },
                            error: function(response) {
                                // console.error("Error fetching assets", response);
                            }
                        });
                    }
                });
            });

            $(document).on('click','#addAdvertisement',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getDepartment",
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

            $(document).on('click', '#advertisementName', function(e){
                printError("advertisementNameErr", "");
            });
            $(document).on('click', '#positionName', function(e){
                printError("positionNameErr", "");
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
            $(document).on('change', '#selectWorkingStatus', function(e){
                printError("selectWorkingStatusErr", "");
            });
            $(document).on('change', '#selectWorkingArea', function(e){
                printError("selectWorkingAreaErr", "");
            });
            $(document).on('change', '#selectConsideration', function(e){
                printError("selectConsiderationErr", "");
            });
            $(document).on('click', '#workExperience', function(e){
                printError("workExperienceErr", "");
            });

            // advertisement details validation
            $(document).on('click', '#advertisementSubmit', function(e){
                e.preventDefault();

                var advertisementName = document.getElementById("advertisementName").value;
                var positionName = document.getElementById("positionName").value;
                var startDate = document.getElementById("startDate").value;
                var endDate = document.getElementById("expireDate").value;
                const isTraining = $('input[name="isTraining"]:checked').val();
                var description = document.getElementById("description").value;

                var selectWorkingStatus = document.getElementById("selectWorkingStatus").value;
                var selectWorkingArea = document.getElementById("selectWorkingArea").value;
                var selectConsideration = document.getElementById("selectConsideration").value;
                var workExperience = document.getElementById("workExperience").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 = flag11 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(advertisementName == "")
                {
                    printError("advertisementNameErr", "Please Enter Advertisement Name *");
                    flag1 = false;
                }
                else if(regex.test(advertisementName) === false)
                {
                    printError("advertisementNameErr", "Advertisement Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(positionName == "")
                {
                    printError("positionNameErr", "Please Enter Advertisement Position *");
                    flag2 = false;
                }
                else if(regex.test(positionName) === false)
                {
                    printError("positionNameErr", "Advertisement Position Does not Contain Number *");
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
                else if(selectWorkingArea == "")
                {
                    printError("selectWorkingAreaErr", "Please Select Working Area*");
                    flag8 = false;
                }
                else if(selectWorkingStatus == "")
                {
                    printError("selectWorkingStatusErr", "Please Select Working Status*");
                    flag9 = false;
                }
                else if(workExperience == "")
                {
                    printError("workExperienceErr", "Please Select Work Experience*");
                    flag10 = false;
                }
                else if(selectConsideration == "")
                {
                    printError("selectConsiderationErr", "Please Select Consideratione*");
                    flag11 = false;
                }

                if (!isTraining) {
                    printError("isExternalDeviceErr", "Please Select if This is an Training or Not *");
                    flag5 = false;
                }

                if (isTraining === "No") {
                    
                    const selectedProgram = $('input[name="selected_program_id[]"]:checked');
                    if (selectedProgram.length === 0) {
                        $("#selectProgramErr").text("Please Select at Least One Program.");
                        flag6 = false;
                    }
                    else{
                        printError("selectProgramErr", ""); 
                    } 
                }

                if(description == "")
                {
                    printError("descriptionErr", "Please Enter Description *");
                    flag7 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true && flag8 == true && flag9 == true && flag10 == true && flag11 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');

                    let  formData = new FormData($('#advertisementForm')[0]);
                     var urls= "{{ route('insert-advertisement') }}";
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
                                $('#add-advertisement-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Advertisement Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 500)
                            {
                                $('#add-advertisement-modal').modal('hide');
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
                                $('#add-advertisement-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Fail to save advertisement, Something went wrong",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#add-advertisement-modal').modal('hide');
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
            function advertisementEditFunction(advertisementId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                let url = "{{ route('edit-advertisement', ':id') }}".replace(':id', advertisementId);

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        let data = response[0][0];
                        let temp = '';

                        temp += "<div class=\"modal-body\">";
                        temp += "<form role=\"form\" id=\"editAdvertisementForm\" enctype=\"multipart/form-data\" method=\"POST\">";
                        temp += "<input type=\"hidden\" id=\"editAdvertisementId\"  name=\"advertisement_id\" value=\"" + data['advertisement_id'] + "\">";

                        // Advertisement Name
                        temp += "<div class=\"mb-3\">";
                        temp += "<label class=\"form-label\" for=\"editAdvertisementName\">Advertisement Name <strong style=\"color:red;\">*</strong></label>";
                        temp += "<input type=\"text\" name=\"editAdvertisementName\" id=\"editAdvertisementName\" class=\"form-control\" value=\"" + data['advertisement_name'] + "\">";
                        temp += "<div class=\"error\" id=\"editAdvertisementNameErr\" style=\"color:red;\"></div>";
                        temp += "</div>";

                        // Position Name
                        temp += "<div class=\"mb-3\">";
                        temp += "<label class=\"form-label\" for=\"editPositionName\">Position Name <strong style=\"color:red;\">*</strong></label>";
                        temp += "<input type=\"text\" name=\"editPositionName\" id=\"editPositionName\" class=\"form-control\" value=\"" + data['position_name'] + "\">";
                        temp += "<div class=\"error\" id=\"editPositionNameErr\" style=\"color:red;\"></div>";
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

                        // === Row 1: Working Area and Working Status ===
                        temp += "<div class='row'>";
                            // Working Area
                            temp += "<div class='col-6'>";
                                temp += "<div class='mb-3'>";
                                    temp += "<label for='editSelectWorkingArea' class='form-label'>Working Area <strong style='color:red;'>*</strong></label>";
                                    temp += "<select name='editSelectWorkingArea' id='editSelectWorkingArea' class='form-control select2' data-toggle='select2' data-width='100%'>";
                                    temp +="<option value=\""+data['admin_hierarchy_id']+"\">"+ data['admin_hierarchy_name'] +"</option>";
                                    $.each(response[2], function(index, value) {
                                        if (value['admin_hierarchy_id'] == data['admin_hierarchy_id']) {
                                            temp += "<option value=\"" + value['admin_hierarchy_id'] + "\" selected>" + value['admin_hierarchy_name'] + "</option>";
                                        } else {
                                            temp += "<option value=\"" + value['admin_hierarchy_id'] + "\">" + value['admin_hierarchy_name'] + "</option>";
                                        }
                                    });
                                    temp += "</select>";
                                    temp += "<div class='error' id='editSelectWorkingAreaErr' style='color:red;'></div>";
                                temp += "</div>";
                            temp += "</div>";

                            // Employment Status
                            temp += "<div class='col-6'>";
                                temp += "<div class='mb-3'>";
                                    temp += "<label for='editSelectWorkingStatus' class='form-label'>Employment Status <strong style='color:red;'>*</strong></label>";
                                    temp += "<select name='editSelectWorkingStatus' id='editSelectWorkingStatus' class='form-control select2' data-toggle='select2' data-width='100%'>";
                                        temp += "<option value='' disabled>Select Working Status</option>";
                                        temp += "<option value='Full-time'" + (data['working_status'] === 'Full-time' ? ' selected' : '') + ">Full-time</option>";
                                        temp += "<option value='Part-time'" + (data['working_status'] === 'Part-time' ? ' selected' : '') + ">Part-time</option>";
                                    temp += "</select>";
                                    temp += "<div class='error' id='editSelectWorkingStatusErr' style='color:red;'></div>";
                                temp += "</div>";
                            temp += "</div>";
                        temp += "</div>";

                        // === Row 2: Work Experience and Consideration ===
                        temp += "<div class='row'>";
                            // Minimum Experience
                            temp += "<div class='col-6'>";
                                temp += "<div class='mb-3'>";
                                    temp += "<label for='editWorkExperience' class='form-label'>Minimum Experience<strong style='color:red;'>*</strong></label>";
                                    temp += "<input type='number' name='editWorkExperience' class='form-control' id='editWorkExperience' placeholder='Enter Minimum Experience' value='" + (data['minimum_experience'] ?? '') + "'>";
                                    temp += "<div class='error' id='editWorkExperienceErr' style='color:red;'></div>";
                                temp += "</div>";
                            temp += "</div>";

                            // Special Consideration
                            temp += "<div class='col-6'>";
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

                        // Is Training
                        temp += "<div class=\"mb-3\">";
                        temp += "<label class=\"form-label\" for=\"isTrainingEdit\">Is Training <strong style=\"color:red;\">*</strong></label>";
                        temp += "<div class=\"row\">";
                        temp += "<div class=\"col-6\">";
                        temp += "<div class=\"form-check\">";
                        temp += "<input type=\"radio\" name=\"isTrainingEdit\" id=\"yesItIsEdit\" value=\"true\" class=\"form-check-input\">";
                        temp += "<label class=\"form-check-label\" for=\"yesItIsEdit\">Yes, It is</label>";
                        temp += "</div></div>";
                        temp += "<div class=\"col-6\">";
                        temp += "<div class=\"form-check\">";
                        temp += "<input type=\"radio\" name=\"isTrainingEdit\" id=\"noIsNotEdit\" value=\"false\" class=\"form-check-input\">";
                        temp += "<label class=\"form-check-label\" for=\"noIsNotEdit\">No, Is Not</label>";
                        temp += "</div></div>";
                        temp += "<div class=\"error\" id=\"isTrainingEditErr\" style=\"color:red;\"></div>";
                        temp += "</div></div>";

                        // Programs List Container
                        temp += "<div id=\"bindProgramsListEdit\" style=\"display:none;\"></div>";

                        // Description
                        temp += "<div class=\"mb-3\">";
                        temp += "<label for=\"editDescription\">Description <strong style=\"color:red;\">*</strong></label>";
                        temp += "<textarea name=\"editDescription\" id=\"editDescription\" class=\"form-control\" rows=\"6\">" + data['description'] + "</textarea>";
                        temp += "<div class=\"error\" id=\"editDescriptionErr\" style=\"color:red;\"></div>";
                        temp += "</div>";

                        // Footer Buttons
                        temp += "<div class=\"text-end\">";
                        temp += "<button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Close</button> ";
                        temp += "<button type=\"submit\" class=\"btn btn-success\" id=\"editadvertisementsubmit\">Save Data</button>";
                        temp += "</div>";

                        temp += "</form></div>";

                        // Inject the HTML
                        $("div#bindModatEditData").html(temp);

                        // Handle is_training value from DB (true/false)
                        const isTraining = data['is_training'] === true || data['is_training'] === 1;
                        document.getElementById(isTraining ? 'yesItIsEdit' : 'noIsNotEdit').checked = true;
                        document.getElementById("bindProgramsListEdit").style.display = isTraining ? 'none' : 'block';

                        if (!isTraining) {
                            fetchProgramList(); // show program list if not training
                        }

                        // Rebind change event
                        document.querySelectorAll('input[name="isTrainingEdit"]').forEach((elem) => {
                            elem.addEventListener("change", function () {
                                const selected = this.value === 'true' || this.value === true;
                                const list = document.getElementById("bindProgramsListEdit");

                                list.style.display = selected ? 'none' : 'block';
                                if (!selected) {
                                    fetchProgramList();
                                } else {
                                    list.innerHTML = '';
                                }
                            });
                        });

                        // Optional: initialize select2 if needed
                        $(".select2").select2({
                            dropdownParent: $('#edit-advertisement-modal')
                        });
                    },
                    error: function(err) {
                        console.error("Error loading advertisement data:", err);
                    }
                });
            }

            // Helper to fetch programs
            function fetchProgramList() {
                let url = "{{ route('getAllProgram') }}";
                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        let html = '';
                        if (response['statusCode'] === 200) {
                            let programs = response[0];
                            if (Array.isArray(programs) && Array.isArray(programs[0])) {
                                programs = programs[0];
                            }

                            if (Array.isArray(programs)) {
                                for (let i = 0; i < programs.length; i++) {
                                    let prog1 = programs[i];
                                    let prog2 = programs[i + 1];

                                    html += "<div class='row mb-2'>";
                                    if (prog1) {
                                        html += "<div class='col-md-6'><label><input type='checkbox' name='selected_program_id_edit[]' value='" + prog1.programs_id + "' class='selected_program_id_edit' style='margin-right:5px;'> " + prog1.program_name + "</label></div>";
                                    }
                                    if (prog2) {
                                        html += "<div class='col-md-6'><label><input type='checkbox' name='selected_program_id_edit[]' value='" + prog2.programs_id + "' class='selected_program_id_edit' style='margin-right:5px;'> " + prog2.program_name + "</label></div>";
                                        i++;
                                    } else {
                                        html += "<div class='col-md-6'></div>";
                                    }
                                    html += "</div>";
                                }
                            }

                            html += "<div class=\"error\" id=\"selectProgramEditErr\" style=\"color:red;\"></div>";
                        } else {
                            html = "<p class='text-muted text-center'>No Programs Found</p>";
                        }

                        $("#bindProgramsListEdit").html(html);
                    },
                    error: function(err) {
                        console.error("Error loading programs:", err);
                    }
                });
            }

            $(document).on('click', '#editAdvertisementName', function(e){
                printError("editAdvertisementNameErr", "");
            });
            $(document).on('click', '#editPositionName', function(e){
                printError("editPositionNameErr", "");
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
            $(document).on('change', '#EditSelectWorkingStatus', function(e){
                printError("editSelectWorkingStatusErr", "");
            });
            $(document).on('change', '#editSelectWorkingArea', function(e){
                printError("editSelectWorkingAreaErr", "");
            });
            $(document).on('change', '#editSelectConsideration', function(e){
                printError("editSelectConsiderationErr", "");
            });
            $(document).on('click', '#editWorkExperience', function(e){
                printError("editWorkExperienceErr", "");
            });

            //Updateadvertisement validation
            $(document).on('click', '#editadvertisementsubmit', function(e){
                e.preventDefault();
                var advertisementId = document.getElementById("editAdvertisementId").value;
                var advertisementName = document.getElementById("editAdvertisementName").value;
                var positionName = document.getElementById("editPositionName").value;
                var startDate = document.getElementById("editStartDate").value;
                var expireDate = document.getElementById("editExpireDate").value;
                var description = document.getElementById("editDescription").value;
                const isTrainingEdit = $('input[name="isTrainingEdit"]:checked').val();

                var selectWorkingStatus = document.getElementById("editSelectWorkingStatus").value;
                var selectWorkingArea = document.getElementById("editSelectWorkingArea").value;
                var selectConsideration = document.getElementById("editSelectConsideration").value;
                var workExperience = document.getElementById("editWorkExperience").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 = flag11 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(advertisementName == "")
                {
                    printError("advertisementNameErr", "Please Enter Advertisement Name *");
                    flag1 = false;
                }
                else if(regex.test(advertisementName) === false)
                {
                    printError("advertisementNameErr", "Advertisement Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(positionName == "")
                {
                    printError("positionNameErr", "Please Enter Advertisement Position *");
                    flag2 = false;
                }
                else if(regex.test(positionName) === false)
                {
                    printError("positionNameErr", "Advertisement Position Does not Contain Number *");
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
                else if(selectWorkingArea == "")
                {
                    printError("editSelectWorkingAreaErr", "Please Select Working Area*");
                    flag8 = false;
                }
                else if(selectWorkingStatus == "")
                {
                    printError("editSelectWorkingStatusErr", "Please Select Working Status*");
                    flag9 = false;
                }
                else if(workExperience == "")
                {
                    printError("editWorkExperienceErr", "Please Select Work Experience*");
                    flag10 = false;
                }
                else if(selectConsideration == "")
                {
                    printError("editSelectConsiderationErr", "Please Select Consideratione*");
                    flag11 = false;
                }

                if (!isTrainingEdit) {
                    printError("isExternalDeviceErr", "Please Select if This is an Training or Not *");
                    flag5 = false;
                }

                if (isTrainingEdit === "No") {
                    
                    const selectedProgram = $('input[name="selected_program_id_edit[]"]:checked');
                    if (selectedProgram.length === 0) {
                        $("#selectProgramEditErr").text("Please Select at Least One Program.");
                        flag6 = false;
                    }
                    else{
                        printError("selectProgramEditErr", ""); 
                    } 
                }

                if(description == "")
                {
                    printError("descriptionErr", "Please Enter Description *");
                    flag7 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true  && flag8 == true && flag9 == true && flag10 == true && flag11 == true) {
                    
                    let  formData = new FormData($('#editAdvertisementForm')[0]);
                    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                    formData.append('_method', 'PATCH');
                    var url= "{{ route('update-advertisement',':id') }}";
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
                                $('#edit-advertisement-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Advertisement Updated Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 500)
                            {
                                $('#edit-advertisement-modal').modal('hide');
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
                                $('#edit-advertisement-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Fail to save advertisement, Something went wrong",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#edit-advertisement-modal').modal('hide');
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

            // advertisement block data
            function advertisementBlockFunction(advertisementID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('delete-advertisement',':id') }}";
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
                                            text: "Fund Source Blocked Succefully !.",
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

            // advertisement unblock data
            function advertisementUnBlockFunction(advertisementID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('activate-advertisement',':id') }}";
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
                                            text: "Fund Source Activated Succefully !.",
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

            function viewAdvertDetailFunction(assetRegistrationId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                var url = "{{ route('viewAdvertisementMore', ':id') }}";
                var urls = url.replace(':id', assetRegistrationId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                       
                        if (response['statusCode'] === 200) {
                            var advertisements = response.advertisements[0]; // assume first advertisements
                            var temp = "";

                            temp += "<div class='modal-body'>";
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"user col-md-12 col-lg-12\">";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead>";

                            temp += "<tr>";
                            temp += "<th>Advertisement Title :</th><td><code>" + advertisements.advertisement_name + "</code></td>";
                            temp += "<th>Advertisement Position :</th><td><code>" + advertisements.position_name + "</code></td>";

                            temp += "</tr>";

                            temp += "<tr>";
                            temp += "<th>Start Date :</th><td><code>" + advertisements.start_date + "</code></td>";
                            temp += "<th>Expire Date :</th><td><code>" + advertisements.expire_date + "</code></td>";
                            temp += "</tr>"

                            temp += "<tr>";
                            temp += "<th>Working Area :</th><td><code>" + advertisements.admin_hierarchy_name + "</code></td>";
                            temp += "<th>Employment Status :</th><td><code>" + advertisements.working_status + "</code></td>";
                            temp += "</tr>"

                            temp += "<tr>";
                            temp += "<th>Working Experience :</th><td><code>" + advertisements.minimum_experience + " Year </code></td>";
                            temp += "<th>Special Consideration :</th><td><code>" + advertisements.special_consideration + "</code></td>";
                            temp += "</tr>"

                            temp += "<tr>";
                            temp += "<th> Advertisement Type :</th><td><code>" + (advertisements.is_training ? "Training" : "Advertisement") + "</code></td>";
                            temp += "<th>Status :</th><td><code>" + (advertisements.is_training ? "Published" : "Submited ") + "</code></td>";
                            temp += "</tr>"

                            temp += "<tr>";
                            temp += "<th>Advertisement Programs :</th>";
                            temp += "<td colspan=\"5\"><code>";
                            $.each(response.advertisementPrograms, function(index, value) {
                                if (value == null || value === '') {
                                     temp += "Null, ";
                                }
                                else{
                                    temp += value.program_name +", ";
                                }
                            }); 
                            temp += "</code></td>";
                            temp += "</tr>";
                             temp += "</tbody></table></div>";
                            temp += "</div></div>";
                            
                            temp+= "<div class=\"text-end\">";
                                temp+= "<button type=\"button\" id=\"closedModal\" class=\"btn btn-md\" data-bs-dismiss=\"modal\">";
                                        temp+= "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close";
                                temp+= "</button> &nbsp; &nbsp;";
                            temp+= "</div>";

                            $("div#bindAdvertMoreDetails").html(temp);

                        } else {
                            console.error("Unexpected response or unauthorized:", response);
                        }
                    },
                    error: function(response) {
                        console.error("Error fetching data:", response);
                    }
                });
            }

            // advertisement block data
            function advertisementPublishedFunction(advertisementID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('publishAdvertisement',':id') }}";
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
                                            text: "Advertisement Published Succefully !.",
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
