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
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Staff</a></li>
                            <li class="breadcrumb-item active">Payroll & Stipend</li>
                        </ol>
                    </div>
                    <h4 class="page-title" style="color: #005cbf;">Payroll and Stipend</h4>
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
                            <strong>Payroll and Stipend :</strong> Payroll and Stipend Management.
                        </div>
                        <form role="form" enctype="multipart/form-data" method="POST" action="{{route('showPayroll')}}">
                            @csrf
                            @method('post')
                            <div class="card p-2"  style="">
                                <div class="row m-2">
                                    <div class="col-sm-10">
                                        <select  placeholder="Select Project Type" name="month" class="form-control select2" data-toggle="select2" data-width="100%" id="projTypeId">
                                            <option value="" selected disabled >Select Month</option>
                                            @foreach($months as $month)
                                                <option value="{{ $month['month_name'] }}">{{ $month['month_name'] }}</option>
                                            @endforeach
                                        </select>
                                        <div class="error" id="projTypeIdErr" style="color:red;"></div>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="submit" class="btn btn-md btn-blue waves-effect waves-light float-end" id="searchValidateSubmite" >
                                            <i class="fa fa-search"></i> Search Payroll
                                        </button>
                                    </div>
                                </div>    
                            </div>
                        </form>
                    </div>
                @endif
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            @if((auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Accountant Officer')) && !auth()->user()->hasRole('ROLE ADMIN'))
                                <button type="button" id="addPayroll" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#payroll-modal">
                                    <i class="mdi mdi-plus-circle"></i> Add Payroll
                                </button>
                            @endif
                            <h4 class="header-title mb-4">Manage Payroll and Stipend</h4>

                            @if($search == 0)
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Salary Slip Code</th>
                                            <th>Month</th>
                                            <th>Year</th>
                                            <th>Fund Source</th>
                                            <th>Created Date</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($staffPayrolls as $staffPayroll)
                                                @if($check == $staffPayroll->salary_slip_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$staffPayroll->month_name}}-{{$staffPayroll->year}}</td>
                                                        <td>{{$staffPayroll->month_name}}</td>
                                                        <td>{{$staffPayroll->year}}</td>
                                                        <td>{{$staffPayroll->source_name}}</td>
                                                        <td>{{$staffPayroll->created_at}}</td>
                                                        <td>{{$staffPayroll->first_name}}&nbsp;&nbsp;{{$staffPayroll->last_name}}</td>
                                                        <td>
                                                            @if($staffPayroll->deleted_at == null)
                                                                Active
                                                            @else
                                                                Not Active
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if(!auth()->user()->hasRole('ROLE ADMIN'))
                                                                @can('View Salary Slip')
                                                                    <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewPayrollDetailFunction('{{$staffPayroll->salary_slip_id}}')" data-bs-toggle="modal" data-bs-target="#view-payrol-more-details-model" title="View More">
                                                                        <i class="mdi mdi-eye"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                            @endif
                                                            
                                                        </td>
                                                    </tr>
                                                @endif
                                                
                                                <?php $i = $i+1; $check = $staffPayroll->salary_slip_id;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @elseif($search == 1)
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Salary Slip Code</th>
                                            <th>Month</th>
                                            <th>Year</th>
                                            <th>Fund Source</th>
                                            <th>Created Date</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($staffPayrolls as $staffPayroll)
                                                @if($check == $staffPayroll->salary_slip_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$staffPayroll->month}}-{{$staffPayroll->year}}</td>
                                                        <td>{{$staffPayroll->month}}</td>
                                                        <td>{{$staffPayroll->year}}</td>
                                                        <td>{{$staffPayroll->source_name}}</td>
                                                        <td>{{$staffPayroll->created_at}}</td>
                                                        <td>{{$staffPayroll->first_name}}&nbsp;&nbsp;{{$staffPayroll->last_name}}</td>
                                                        <td>
                                                            @if($staffPayroll->deleted_at == null)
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
                                                            @if(!auth()->user()->hasRole('ROLE ADMIN'))
                                                                @can('View Salary Slip')
                                                                    <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewPayrollDetailFunction('{{$staffPayroll->salary_slip_id}}')" data-bs-toggle="modal" data-bs-target="#view-payrol-more-details-model" title="View More">
                                                                        <i class="mdi mdi-eye"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                    <a class="btn btn-info waves-effect waves-light" 
                                                                        href="{{ route('salarySlipPdfView', $staffPayroll->salary_slip_id) }}"  
                                                                        style="color: #fff;" 
                                                                        title="Download Salary Slip">
                                                                        <i class="fa fa-print"></i>
                                                                    </a>&nbsp;&nbsp;
                                                                @endcan
                                                            @endif
                                                            @if($staffPayroll->deleted_at == null && $staffPayroll->status == 'ACTIVE')
                                                                
                                                                @can('Delete Salary Slip')
                                                                    <button type="button" onclick="payrollBlockFunction('{{$staffPayroll->salary_slip_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Salary Slip"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                                @endcan

                                                            @else
                                                                
                                                                @can('Delete Salary Slip')
                                                                    <button type="button" onclick="payrollUnBlockFunction('{{$staffPayroll->salary_slip_id}}')" id='maritalID' class="btn btn-success waves-effect waves-light" title="UnBlock Salary Slip"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>
                                                                @endcan
                                                            @endif
                                                            
                                                        </td>
                                                    </tr>
                                                @endif
                                                
                                                <?php $i = $i+1; $check = $staffPayroll->salary_slip_id;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- container -->

        <!-- Modal -->
        <div class="modal fade" id="payroll-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Add Month Payroll</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before Submitting The Form</strong>
                                <strong id="errorMsg"></strong>
                            </div>
                        </div><hr>

                        <form role="form" id="payrollForm" enctype="multipart/form-data" method="POST" action="">
                            @csrf
                            <h4>Project Details</h4>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="selectFundSource" class="form-label">Fund Source <strong style="color:red;">*</strong></label>
                                        <select name="selectFundSource" id="selectFundSource" class="form-control select2" data-toggle="select2" data-width="100%">
                                            <!-- Options dynamically loaded -->
                                        </select>
                                        <div class="error" id="selectFundSourceErr" style="color:red;"></div>
                                    </div>
                                </div>

                                @php
                                    $months = [
                                        date('F', strtotime('first day of last month')),
                                        date('F'), // current month
                                        date('F', strtotime('first day of next month'))
                                    ];
                                    $currentMonth = date('F');
                                @endphp

                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="month" class="form-label">Select Month <strong style="color:red;">*</strong></label>
                                        <select name="month" id="month" class="form-control select2" data-toggle="select2" data-width="100%">
                                            <option value="" disabled selected>Select Month</option>
                                            @foreach($months as $month)
                                                <option value="{{ $month }}" {{ $month == $currentMonth ? 'selected' : '' }}>
                                                    {{ $month }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="error" id="monthErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <label class="form-label d-block">Staff Selection <strong style="color:red;">*</strong></label>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input type="radio" name="is_all" value="true" id="allStaff" class="form-check-input">
                                            <label for="allStaff" class="form-check-label">All Staff</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input type="radio" name="is_all" value="false" id="chooseStaff" class="form-check-input">
                                            <label for="chooseStaff" class="form-check-label">Choose Staff</label>
                                        </div>
                                        <div class="error" id="staffOptionErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3" id="staffPayrollContainer" style="display: none;">
                                <div class="error" id="staffPayrollListBackErr" style="color:red;"></div>
                                <div class="form-group row" style="width: 100%; height: 60%; overflow-y: auto;" id="staffPayrollList" name="staffPayrolls[]">
                                    
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal">
                                    <i class="fa fa-times-circle" aria-hidden="true"></i> Close
                                </button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="payrollSubmit" type="submit" dir="ltr" data-style="expand-left">
                                    <i class="fa fa-check-circle"></i> Save Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- start edit user modal -->
        <div class="modal fade" id="edit-payroll-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Project</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
            </div>
        </div>

          <!-- start view all user detail modal -->
          <div class="modal fade" id="view-payrol-more-details-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All Salary Slip Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindPayrolModatData">
                                 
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

            //close and refresh Activity 
            $(document).on('click', '#closedModal', function(e){
                location.reload();
            });

            $(document).ready(function () {
                // When "Choose Staff" is clicked
                $(document).on('click', '#chooseStaff', function () {
                    $('#staffPayrollContainer').show(); // show the container

                    $.ajax({
                        url: '/getStaffPayrolls',
                        method: 'GET',
                        success: function (response) {
                            let html = '';
                            let x = 0;

                            response.forEach((perm, index) => {
                                html += `
                                    <div class="col-lg-4 mb-2">
                                        <input type="checkbox" name="staffPayrolls[]" value="${perm.payroll_no}" id="checkbox${x}">
                                        <label for="checkbox${x}" style="cursor: pointer;">&nbsp;${perm.first_name} ${perm.last_name} - ${perm.payroll_no}</label>
                                    </div>
                                `;
                                x++;

                                // Optional: insert clearfix after every 3 items
                                if ((x % 3) === 0) {
                                    html += `<div class="w-100"></div>`;
                                }
                            });

                            $('#staffPayrollList').html(html);
                        },
                        error: function () {
                            $('#staffPayrollList').html('<div class="text-danger">Unable to load staff payrolls.</div>');
                        }
                    });
                });

                // When "All Staff" is clicked
                $(document).on('click', '#allStaff', function () {
                    $('#staffPayrollContainer').hide(); // hide the container
                    $('#staffPayrollList').html('');    // optional: clear list
                });
            });

            // View all read only details and display in form
            $(document).on('click','#downloadStaffDeductionDetails',function(){
                let salarySlipId = $(this).val(); 
                $("#salarySlipId").val(salarySlipId); 
            });

            // View all Deduction and display in form
            $(document).on('click','#downloadStaffDeductionDetails',function(){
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
                                    temp +="<option value=\""+response[prop]['tax_deduction_id']+"\">"+ response[prop]['tax_deduction_name'] +" - "+response[prop]['deduction_percent']+"%</option>";                                });
                            temp +="</optgroup>";
                        temp +="</select>";
                        $("select#deductionList").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all fund source and display in form
            $(document).on('click','#addPayroll',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getFundSource",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Fund Source</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['fund_source_id']+"\">"+ response[prop]['source_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectFundSource").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#selectFundSource', function(e){
                printError("selectFundSourceErr", "");
            });
            $(document).on('click', '#month', function(e){
                printError("monthErr", "");
            });

            $(document).on('click', '#selectRequestPath', function(e){
                printError("staffOption", "");
            });

            $(document).on('click', '#payrollSubmit', function(e){
                e.preventDefault();

                let selectFundSource = document.getElementById("selectFundSource").value;
                let month = document.getElementById("month").value;
                let selectedOption = document.querySelector('input[name="is_all"]:checked');

                let flag1 = flag2 = flag3 = true;

                // Clear errors first
                printError("selectFundSourceErr", "");
                printError("monthErr", "");
                printError("staffOptionErr", "");

                if (selectFundSource === "") {
                    printError("selectFundSourceErr", "Please Select Fund Source *");
                    flag1 = false;
                }

                if (month === "") {
                    printError("monthErr", "Please Select Month *");
                    flag2 = false;
                }

                if (!selectedOption) {
                    printError("staffOptionErr", "Please select either 'All Staff' or 'Choose Staff'.");
                    flag3 = false;
                }

                if (flag1 && flag2 && flag3) {
                    let formData = new FormData($('#payrollForm')[0]);

                    $("#overlay").fadeIn(300); // optional loading screen

                    $.ajax({
                        url: "/addPayroll",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response){
                            $('#payroll-modal').modal('hide');

                            if (response.statusCode === 201) {
                                swal({
                                    title: "Good job!",
                                    text: "Payroll Saved Successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            } 
                            else if (response.statusCode === 404) {
                                $('#payroll-modal').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "No data found, No staff have payroll",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else {
                                $('#payroll-modal').modal('hide');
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
                            $('#payroll-modal').modal('hide');
                            swal("Error!", "Something went wrong. Please try again.", "error");
                        }
                    });
                }
            });

            //project edit data
            function payrollEditFunction(projectId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('editProject',':id') }}";
                urls = url.replace(':id',projectId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        // console.log(response);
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
                                temp +="<h4> Project Details</h4>";
                                temp += "<form role=\"form\" id=\"projectEditForm\" enctype=\"multipart/form-data\" method=\"POST\" action=\"\">";
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<input type=\"hidden\" name=\"salary_slip_id\" id=\"projectId\" value=\""+response[0][0]['salary_slip_id'] +"\">";
                                                temp +="<input type=\"hidden\" name=\"proj_fund_source_id\" id=\"editProjFundSourceId\" value=\""+response[0][0]['proj_fund_source_id'] +"\">";

                                                temp +="<label for=\"project_name\" class=\"form-label\">First Name <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"project_name\" class=\"form-control\" id=\"editprojectName\"  placeholder=\"Enter First name\" value=\""+response[0][0]['project_name'] +"\">";
                                                temp +="<div class=\"error\" id=\"editprojectNameErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"project_code\" class=\"form-label\">Middle Name <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"project_code\" class=\"form-control\" id=\"editprojectCode\"  placeholder=\"Enter Middle name\" value=\""+response[0][0]['project_code'] +"\">";
                                                temp +="<div class=\"error\" id=\"editprojectCodeErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"proj_type_id\" class=\"form-label\">Project Type <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"proj_type_id\" id=\"editselectProjectType\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\""+response[0][0]['proj_type_id']+"\">"+ response[0][0]['proj_type_name'] +"</option>";
                                                    $.each(response[1], function(prop, value) {
                                                        if (value && response[0][0]['proj_type_id'] !== value['proj_type_id']) {
                                                            temp += "<option value=\""+ value['proj_type_id']+"\">" + value['proj_type_name'] + "</option>";
                                                        }
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editselectProjectTypeErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"start_date\" class=\"form-label\">Start Date <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"date\" name=\"start_date\" class=\"form-control\" id=\"editprojectStartDate\"  placeholder=\"Enter Address\" value=\""+response[0][0]['start_date'] +"\">";
                                                temp +="<div class=\"error\" id=\"peditrojectStartDateErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"end_date\" class=\"form-label\">End Date <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"date\" name=\"end_date\" class=\"form-control\" id=\"editprojectEndDate\"  placeholder=\"Enter End Date\" value=\""+response[0][0]['end_date'] +"\">";
                                                temp +="<div class=\"error\" id=\"editprojectEndDateErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-12\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"editselectDepartment\" class=\"form-label\">Department <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"admin_hierarchy_id\" id=\"editselectDepartment\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\""+response[0][0]['admin_hierarchy_id'] +"\">"+ response[0][0]['admin_hierarchy_name'] +"</option>";
                                                    $.each(response[2], function(prop, value) {
                                                        if (value && response[0][0]['admin_hierarchy_id'] !== value['admin_hierarchy_id']) {
                                                            temp += "<option value=\""+value['admin_hierarchy_id']+"\">" + value['admin_hierarchy_name'] + "</option>";
                                                        }
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editselectDepartmentErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<h4> Fund Source Details</h4>";
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                            temp +="<label for=\"fund_source_id\" class=\"form-label\">Department <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"fund_source_id\" id=\"editselectfundSource\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\""+response[0][0]['fund_source_id'] +"\">"+ response[0][0]['source_name'] +"</option>";
                                                    $.each(response[3], function(prop, value) {
                                                        if (value && response[0][0]['fund_source_id'] !== value['fund_source_id']) {
                                                            temp += "<option value=\"" + value['fund_source_id']+"\">" + value['source_name'] + "</option>";
                                                        }
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editselectfundSourceErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"fund_start_date\" class=\"form-label\">Fund Start Date<strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"fund_start_date\" class=\"form-control\" id=\"editfundStartDate\"  placeholder=\"Enter Fund Start Date\" value=\""+response[0][0]['fund_start_date'] +"\">";
                                                temp +="<div class=\"error\" id=\"editfundStartDateErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"fund_end_date\" class=\"form-label\">Fund End Date <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"fund_end_date\" class=\"form-control\" id=\"editfundEndDate\"  placeholder=\"Enter Fund End Date\" value=\""+response[0][0]['fund_end_date'] +"\">";
                                                temp +="<div class=\"error\" id=\"editfundEndDateErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"contract_file_name\" class=\"form-label\">Working Area <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"file\" name=\"contract_file_name\" class=\"form-control\" id=\"editcontractFileName\"  placeholder=\"Enter Contract File Name\" >";
                                                temp +="<div class=\"error\" id=\"editcontractFileNameErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"fund_source_budget\" class=\"form-label\">Fund Budget <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"fund_source_budget\" class=\"form-control\" id=\"editfundBudget\"  placeholder=\"Enter Fund Budget\" value=\""+response[0][0]['fund_source_budget'] +"\">";
                                                temp +="<div class=\"error\" id=\"editfundBudgetErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp +="<div class=\"text-end\">";
                                        temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                        temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editprojectSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                    temp +="</div>";
                                temp +="</form>";
                            temp +="</div>";
                        }
                        
                        $("div#bindModatData").html(temp);
                    },
                    error: function (response){
                    }
                });

            }

            $(document).on('click', '#editprojectName', function(e){
                printError("editprojectNameErr", "");
            });
            $(document).on('click', '#editprojectCode', function(e){
                printError("editprojectCodeErr", "");
            });
            $(document).on('change', '#editprojectStartDate', function(e){
                printError("editprojectStartDateErr", "");
            });

            // Block payrol or deleted
            function payrollBlockFunction(projectID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('deleteSalarySlip',':id') }}";
                url = url.replace(':id',projectID);
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to recover this imaginary file!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes, delete it !",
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
                                data:{_token, projectID:projectID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "Project Blocked Successfully !.",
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
                                        text: "Intertnal Server Error",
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

            // UnBlock payroll or deleted
            function payrollUnBlockFunction(projectID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('unBlockProject',':id') }}";
                url = url.replace(':id',projectID);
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
                                data:{_token, projectID:projectID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "Project Activated Successfully !",
                                        type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                                window.location.href='{{ route("projects") }}';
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
                                                window.location.href='{{ route("projects") }}';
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

            $(document).on('change', '#projTypeId', function(e){
                printError("projTypeIdErr", "");
            });
            $(document).on('change', '#adminHierarchyId', function(e){
                printError("adminHierarchyIdErr", "");
            });

            // search validation
            $(document).on('click', '#searchValidateSubmite', function(e){
                e.preventDefault();

                var projTypeId = document.getElementById("projTypeId").value;
                // var adminHierarchyId = document.getElementById("adminHierarchyId").value;

                let flag1 = true;
                let flag2 = true;

                if (projTypeId == "") {
                    printError("projTypeIdErr", "Please Select Project Type *");
                    flag1 = false;
                } else {
                    printError("projTypeIdErr", "");
                }

                if (flag1) {
                    $(this).closest("form").submit();
                }
            });

            //view salary slip detail data
            function viewPayrollDetailFunction(userId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                let url = "{{ route('salarySlipMore', ':id') }}";
                let urls = url.replace(':id', encodeURIComponent(userId));

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        if (response.statusCode === 200) {
                            let temp = "";

                            // Check if staffPayrolls exist
                            if (response.staffPayrolls.length === 0) {
                                $("div#bindPayrolModatData").html("<p>No payroll records found.</p>");
                                return;
                            }

                            // Begin modal content
                            temp += "<div class='modal-body'>";
                            temp += "<div class='row'>";
                            temp += "<div class='col-md-12 d-none d-lg-block pt-3 text-center'>";

                            if (response.organization[0]['organization_logo'] != null) {
                                temp += "<img alt='Organization Logo' src='/uploads/organizationDocuments/" + response.organization[0]['organization_logo'] + "' class='img-circle img-responsive' width='10%'>";
                            }

                            temp += "<center>";
                            temp += "<h3>" + response.organization[0]['organization_name'] + "</h3>";
                            temp += "<p>Address: " + response.organization[0]['organization_address'] + "</p>";
                            temp += "<p>Phone: " + response.organization[0]['organization_phone_no'] + ", Email: " + response.organization[0]['organization_email'] + "</p>";
                            temp += "</center>";
                            temp += "</div></div><hr>";

                            temp += "<h3 style='text-align: center; text-decoration: underline;'>RE: REQUEST FOR MONTH SALARY " + response.activityName.toUpperCase()  + "</h3>";
                            temp += "<h4>" + response.organization[0]['organization_name'] + " - " + response.organization[0]['org_bank_account'] + "</h4>";
                            temp += "</div>";

                            // Table section
                            temp += "<div class='modal-body'>";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead>";
                            temp += "<tr class='modalTable'>";
                            temp += "<th>Full Name</th>";
                            temp += "<th>Account No</th>";
                            temp += "<th>Bank Name</th>";
                            temp += "<th>Salary Amount</th>";
                            temp += "</tr>";
                            temp += "</thead><tbody>";

                            $.each(response.staffPayrolls, function(index, value) {
                                const salaryAmount = parseFloat(value.salary_amount) || 0;
                                const stipendPercent = parseFloat(value.stipend_percent) || 0;
                                const hsfPercent = parseFloat(value.hsf_percent) || 0;
                                const ssfPercent = parseFloat(value.ssf_percent) || 0;
                                const taxPercent = parseFloat(value.tax_percent) || 0;

                                const stipendSalary = (salaryAmount * stipendPercent / 100);
                                const hsfDeduction = (salaryAmount * hsfPercent / 100);
                                const ssfDeduction = (salaryAmount * ssfPercent / 100);
                                const taxDeduction = (salaryAmount * taxPercent / 100);
                                const afterDeduction = salaryAmount - (hsfDeduction + ssfDeduction + taxDeduction);
                                const finalySalary = afterDeduction + stipendSalary;

                                temp += "<tr>";
                                temp += "<td><code>" + value.first_name + " " + value.middle_name + " " + value.last_name + "</code></td>";
                                temp += "<td><code>" + value.bank_account_no + "</code></td>";
                                temp += "<td><code>" + value.bank_name + "</code></td>";
                                temp += "<td><code>" + Number(finalySalary.toFixed(2)).toLocaleString()  + " " + value.unit   + "</code></td>";
                                temp += "</tr>";
                            });

                            temp += "</tbody></table>";
                            temp += "</div>";

                            // Footer with close button
                            temp += "<div class='text-end'>";
                            temp += "<button type='button' id='closedModal' class='btn btn-md float-left' data-bs-dismiss='modal'>";
                            temp += "<i class='fa fa-times-circle' aria-hidden='true'></i> Close";
                            temp += "</button>";
                            temp += "</div>";

                            $("div#bindPayrolModatData").html(temp);
                        } else {
                            console.error("Unexpected response:", response);
                            $("div#bindPayrolModatData").html("<p class='text-danger'>Failed to load salary slip data.</p>");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching data:", error);
                        $("div#bindPayrolModatData").html("<p class='text-danger'>Error loading salary slip data.</p>");
                    }
                });
            }

            $(document).on('change', '#deductionList', function(e){
                printError("deductionListErr", "");
            });

        </script>
    @endsection
