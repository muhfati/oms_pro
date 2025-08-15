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
                            <li class="breadcrumb-item active">Human Resource Report</li>
                        </ol>
                    </div>
                    <h4 class="page-title" style="color: #005cbf;">Human Resource Report</h4>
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
                            <strong>Human Resource Report :</strong> Human Resource Report Management.
                        </div>
                        <form role="form" enctype="multipart/form-data" method="POST" action="{{route('showHrReport')}}">
                            @csrf
                            @method('post')
                            <div class="card p-2"  style="">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="mb-3">
                                            <select  placeholder="Select Report Type" name="reportType" class="form-control select2" data-toggle="select2" data-width="100%" id="reportType" required="required">
                                                <option value="" selected disabled >Select Report Type</option>
                                                <option value="Payroll Report">Payroll Report</option>
                                                <option value="Overhead Report">Overhead Report</option>
                                                <option value="Attendance Report">Attendance Report</option>
                                                <option value="Leave Report">Leave Report</option>
                                                <option value="Advance Salary Report">Advance Salary Report</option>
                                            </select>
                                            <div class="error" id="reportTypeErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="mb-3">
                                            <select  placeholder="Select Department" name="admin_hierarchy_id" class="form-control select2" data-toggle="select2" data-width="100%" id="adminHierarchyId">
                                                <option value="" selected disabled >Select Department</option>
                                                @foreach($adminHierarchies as $adminHierarchy)
                                                <option value="{{$adminHierarchy->uuid}}">{{$adminHierarchy->admin_hierarchy_name}}</option>
                                                @endforeach
                                            </select>
                                            <div class="error" id="adminHierarchyIdErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="mb-3">
                                        <input type="text" onfocus="(this.type='date')" onblur="(this.type='text')" name="start_date" class="form-control" id="startDate" placeholder="Enter Start Date" required="required">
                                            <div class="error" id="startDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="mb-3">
                                        <input type="text" onfocus="(this.type='date')" onblur="(this.type='text')" name="end_date" class="form-control" id="endDate" placeholder="Enter End Date" required="required">
                                            <div class="error" id="endDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="submit" class="btn btn-md btn-blue waves-effect waves-light float-end" >
                                            <i class="fa fa-search"></i> Search Report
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
                            @if(auth()->user()->can('Create Salary Slip') && $endDate != null && $startDate != null && $reportType != null)
                                @if($reportType == 'Payroll Report')
                                
                                <a href="{{ route('allPayrollReportPDF', [$startDate, $endDate, $admin_hierarchy_id]) }}">
                                    <button type="button" id="allPayrollReport" class="btn btn-md btn-blue waves-effect waves-light float-end">
                                        <i class="mdi mdi-download"></i> Download Report
                                    </button>
                                </a>
                                @elseif($reportType == 'Overhead Report')
                                    <a href="{{ route('allOverheadReportPDF', [$startDate, $endDate, $admin_hierarchy_id]) }}">
                                        <button type="button" id="allAdvanceSalaryReport" class="btn btn-md btn-blue waves-effect waves-light float-end">
                                            <i class="mdi mdi-download"></i> Download Report
                                        </button>
                                    </a>
                                @elseif($reportType == 'Attendance Report')

                                @elseif($reportType == 'Leave Report')
                                    <a href="{{ route('allLeaveReportPDF', [$startDate, $endDate, $admin_hierarchy_id]) }}">
                                        <button type="button" id="allAdvanceSalaryReport" class="btn btn-md btn-blue waves-effect waves-light float-end">
                                            <i class="mdi mdi-download"></i> Download Report
                                        </button>
                                    </a>
                                @elseif($reportType == 'Advance Salary Report') 
                                    <a href="{{ route('allAdvanceSalaryReportPDF', [$startDate, $endDate, $admin_hierarchy_id]) }}">
                                        <button type="button" id="allAdvanceSalaryReport" class="btn btn-md btn-blue waves-effect waves-light float-end">
                                            <i class="mdi mdi-download"></i> Download Report
                                        </button>
                                    </a>
                                @else

                                @endif
                            @endif
                            <h4 class="header-title mb-4">Manage Human Resource Report</h4>

                            @if($search == 0)
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                             <th>Employee ID</th>
                                            <th>Full Name</th>
                                            <th>Department</th>
                                            <th>Position</th>
                                            <th>Contract End Date</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($staffPayrolls as $staffPayroll)
                                                
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$staffPayroll->payroll_no}}</td>
                                                        <td>{{$staffPayroll->first_name}} {{$staffPayroll->middle_name}} {{$staffPayroll->last_name}}</td>
                                                        <td>{{$staffPayroll->admin_hierarchy_name}}</td>
                                                        <td>{{$staffPayroll->title}}</td>
                                                        <td>{{$staffPayroll->contract_end_date}}</td>
                                                        
                                                        <td>
                                                             @if(auth()->user()->can('Create Salary Slip') && $endDate != null && $startDate != null && $reportType != null)
                                                                <a class="btn btn-info waves-effect waves-light" 
                                                                href="{{ route('salarySlipPdfView', $staffPayroll->salary_slip_id) }}"  
                                                                style="color: #fff;" 
                                                                title="Download Salary Slip">
                                                                <i class="fa fa-print"></i>
                                                                </a>
                                                                &nbsp;
                                                            @endif
                                                            
                                                        </td>
                                                    </tr>
                                                
                                                <?php $i = $i+1; $check = $staffPayroll->salary_slip_id;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @elseif($search == 1 && $reportType == 'Payroll Report')

                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                             <th>Salary Slip Code</th>
                                            <th>Employee ID</th>
                                            <th>Full Name</th>
                                            <th>Salary Amount</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($staffPayrolls as $staffPayroll)
                                                
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$staffPayroll->month}}-{{$staffPayroll->year}}</td>
                                                        <!-- <td>{{$staffPayroll->month}}</td>
                                                        <td>{{$staffPayroll->year}}</td> -->
                                                        <td>{{$staffPayroll->payroll_no}}</td>
                                                        <td>{{$staffPayroll->first_name}} {{$staffPayroll->middle_name}} {{$staffPayroll->last_name}}</td>
                                                        <td>{{$staffPayroll->salary_amount}}</td>
                                                        
                                                        <td>
                                                             @if(auth()->user()->can('Create Salary Slip') && $endDate != null && $startDate != null && $reportType != null)
                                                                <button type="button" id="individualReport" class="btn btn-md btn-primary waves-effect waves-light " data-bs-toggle="modal" data-bs-target="#add-individual-report-modal" value="{{$staffPayroll->staff_id}}" title="Individual Payrol Report">
                                                                    <i class="fa fa-print"></i>
                                                                </button>&nbsp;&nbsp;
                                                                <!-- <a class="btn btn-info waves-effect waves-light" 
                                                                    href="{{ route('salarySlipPdfView', $staffPayroll->salary_slip_id) }}"  
                                                                    style="color: #fff;" 
                                                                    title="Download Salary Slip">
                                                                    <i class="fa fa-print"></i>
                                                                </a> -->
                                                            @endif
                                                            
                                                        </td>
                                                    </tr>
                                                
                                                <?php $i = $i+1; $check = $staffPayroll->salary_slip_id;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @elseif($search == 1 && $reportType == 'Overhead Report')

                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Employee ID</th>
                                            <th>Full Name</th>
                                            <th>Department</th>
                                            <th>Position</th>
                                            <th>Contract End Date</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($staffPayrolls as $staffPayroll)
                                                
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$staffPayroll->payroll_no}}</td>
                                                        <td>{{$staffPayroll->first_name}} {{$staffPayroll->middle_name}} {{$staffPayroll->last_name}}</td>
                                                        <td>{{$staffPayroll->admin_hierarchy_name}}</td>
                                                        <td>{{$staffPayroll->title}}</td>
                                                        <td>{{$staffPayroll->contract_end_date}}</td>
                                                    </tr>
                                                
                                                <?php $i = $i+1;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            @elseif($search == 1 && $reportType == 'Attendance Report')

                            @elseif($search == 1 && $reportType == 'Leave Report')
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>S/No</th>
                                            <th>Full Name</th>
                                            <th>Leave Type</th>
                                            <th>Allowance</th>
                                            <th>Days</th>
                                            <th>Comments</th>
                                            <th>Proposal Acting Staff</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i =1; ?>
                                            @foreach($staffPayrolls as $staffPayroll)
                                                <tr>
                                                    <td><b>{{$i}}</b></td>
                                                    <td>{{$staffPayroll->first_name}}&nbsp;{{$staffPayroll->middle_name}}&nbsp;{{$staffPayroll->last_name}}</td>
                                                    <td>{{$staffPayroll->leave_type_name}}</td>
                                                    <td>{{number_format($staffPayroll->leave_allowance)}} {{$staffPayroll->unit}}</td>
                                                    <td>{{$staffPayroll->number_of_day}}</td>
                                                    <td>
                                                        <?php 
                                                            $staffPayrollComments = DB::table('leave_comments')
                                                                                    ->select('app_comment','permision_name')
                                                                                    ->where('leave_request_id', $staffPayroll->leave_request_id)
                                                                                    ->whereNotNull('app_comment')
                                                                                    ->get();
                                                        ?>
                                                        @foreach($staffPayrollComments as $staffPayrollComment)
                                                            @if(isset($staffPayrollComment->app_comment))
                                                                {{$staffPayrollComment->app_comment}} - {{$staffPayrollComment->permision_name}};&nbsp;
                                                            @else
                                                            {{ 'No Comment' }}
                                                            @endif
                                                        @endforeach
                                                    </td>
                                                    <td>{{$staffPayroll->acting_first}}&nbsp;{{$staffPayroll->acting_middle}}&nbsp;{{$staffPayroll->acting_last}}</td>

                                                    <td>{{$staffPayroll->status}}</td>
                                                    <td>
                                                        @if(auth()->user()->can('Create Salary Slip') && $endDate != null && $startDate != null && $reportType != null)
                                                            <button type="button" id="leaveIndividualReport" class="btn btn-md btn-primary waves-effect waves-light " data-bs-toggle="modal" data-bs-target="#add-individual-report-modal" value="{{$staffPayroll->staff_id}}" title="Individual Leave Report">
                                                                <i class="fa fa-print"></i>
                                                            </button>&nbsp;&nbsp;
                                                        @endif
                                                    </td>
                                                </tr>
                                                <?php $i = $i+1;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            @elseif($search == 1 && $reportType == 'Advance Salary Report')
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Employee ID</th>
                                            <th>Full Name</th>
                                            <th>Month</th>
                                            <th>Year</th>
                                            <th>Request Comment</th>
                                            <th>Request File</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($staffPayrolls as $staffPayroll)
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$staffPayroll->payroll_no}}</td>
                                                        <td>
                                                            {{$staffPayroll->first_name}}&nbsp;{{$staffPayroll->middle_name}}&nbsp;{{$staffPayroll->last_name}}
                                                        </td>
                                                        <td>{{$staffPayroll->request_month}}</td>
                                                        <td>{{$staffPayroll->request_year}}</td>
                                                        <td>
                                                            <?php 
                                                                $staffPayrollComments = DB::table('advance_salary_request_comments')
                                                                                        ->select('app_comment','permision_name')
                                                                                        ->where('advance_salary_request_id', $staffPayroll->advance_salary_request_id)
                                                                                        ->whereNotNull('app_comment')
                                                                                        ->get();
                                                            ?>
                                                            @foreach($staffPayrollComments as $staffPayrollComment)
                                                                @if(isset($staffPayrollComment->app_comment))
                                                                    {{$staffPayrollComment->app_comment}} - {{$staffPayrollComment->permision_name}};&nbsp;
                                                                @else
                                                                {{ 'No Comment' }}
                                                                @endif
                                                            @endforeach
                                                        </td>
                                                        <td>
                                                            <code>
                                                                <div class="col-auto">
                                                                    <a href="/uploads/salaryRequestDocument/{{$staffPayroll->request_file}}" target="-blank" class="btn btn-link btn-sm text-primary">
                                                                        <i class="fa fa-download"></i>
                                                                    </a>
                                                                    <a href="/uploads/salaryRequestDocument/{{$staffPayroll->request_file}}" target="-blank" class="text-primary fw-bold">Advance Salary Request Document</a>
                                                                </div>
                                                            </code>
                                                        </td>
                                                        <td>
                                                            @if(auth()->user()->can('Create Salary Slip') && $endDate != null && $startDate != null && $reportType != null)
                                                                <button type="button" id="advanceIndividualReport" class="btn btn-md btn-primary waves-effect waves-light " data-bs-toggle="modal" data-bs-target="#add-individual-report-modal" value="{{$staffPayroll->staff_id}}" title="Individual Advance Salary Report">
                                                                    <i class="fa fa-print"></i>
                                                                </button>&nbsp;&nbsp;
                                                            @endif
                                                        </td>
                                                    </tr>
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

        <div class="modal fade" id="add-individual-report-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Download Individual Employee Report</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorMsg"> <strong>
                            </div>
                        </div><hr>
                        <form role="form" id="addIndividualReportForm" method="POST" action="{{ route('downloadIndividualReport') }}">
                            @csrf
                            @method('post')
                            <div class="mb-3" id="hiddenData">

                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="individualReportType" class="form-label">Select Report Type <strong style="color:red;">*</strong></label>
                                        <select placeholder="Select Report Type" name="reportType" class="form-control select2" data-toggle="select2" data-width="100%" id="individualReportType" required="required">
                                            <option value="" selected disabled >Select Report Type</option>
                                            <option value="Payroll Report">Payroll Report</option>
                                            <option value="Attendance Report">Attendance Report</option>
                                            <option value="Leave Report">Leave Report</option>
                                            <option value="Advance Salary Report">Advance Salary Report</option>
                                        </select>
                                        <div class="error" id="individualReportTypeErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="individualStartDate" class="form-label">Start Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="individualStartDate" class="form-control" id="individualStartDate"  placeholder="Enter Start Date">
                                        <div class="error" id="individualStartDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="individualEndDate" class="form-label">End Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="individualEndDate" class="form-control" id="individualEndDate"  placeholder="Enter End Date">
                                        <div class="error" id="individualEndDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="addIndividualReportSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-download Report"></i> Download Report</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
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

            // View all read only details and display in form
            $(document).on('click','#downloadStaffDeductionDetails',function(){
                let salarySlipId = $(this).val(); 
                $("#salarySlipId").val(salarySlipId); 
            });

            $(document).on('change', '#reportType', function(e){
                printError("reportTypeErr", "");
            });
            $(document).on('change', '#adminHierarchyId', function(e){
                printError("adminHierarchyIdErr", "");
            });

            // search validation
            $(document).on('click', '#searchValidateSubmite', function(e){
                e.preventDefault();

                var projTypeId = document.getElementById("reportType").value;
                // var adminHierarchyId = document.getElementById("adminHierarchyId").value;

                let flag1 = true;
                let flag2 = true;

                if (projTypeId == "") {
                    printError("reportTypeErr", "Please Select Report Type *");
                    flag1 = false;
                } else {
                    printError("reportTypeErr", "");
                }

                if (flag1) {
                    $(this).closest("form").submit();
                }
            });
         
            $(document).on('click','#individualReport',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var staffIdVal =$(this).val();
                
                var temp = '';
                temp +="<div class=\"mb-3\">";
                    temp +="<input type=\"hidden\" value=\" "+staffIdVal+"\" name=\"staff_id\" class=\"form-control\" id=\"staffId\">";
                temp +="</div>";
                $("div#hiddenData").html(temp);    
            });

            $(document).on('click','#advanceIndividualReport',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var staffIdVal =$(this).val();
                var temp = '';
                temp +="<div class=\"mb-3\">";
                    temp +="<input type=\"hidden\" value=\" "+staffIdVal+"\" name=\"staff_id\" class=\"form-control\" id=\"staffId\">";
                temp +="</div>";
                $("div#hiddenData").html(temp);    
            });

            $(document).on('click','#leaveIndividualReport',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var staffIdVal =$(this).val();
                var temp = '';
                temp +="<div class=\"mb-3\">";
                    temp +="<input type=\"hidden\" value=\" "+staffIdVal+"\" name=\"staff_id\" class=\"form-control\" id=\"staffId\">";
                temp +="</div>";
                $("div#hiddenData").html(temp);    
            });

            $(document).on('change', '#individualReportType', function(e){
                printError("individualReportTypeErr", "");
            });
            $(document).on('change', '#individualStartDate', function(e){
                printError("individualStartDateErr", "");
            });
            $(document).on('click', '#individualEndDate', function(e){
                printError("individualEndDateErr", "");
            });

            //assign vendor details validation
            $(document).on('click', '#addIndividualReportSubmit', function(e){
                e.preventDefault();

                var selectReportType = document.getElementById("individualReportType").value;
                var individualStartDate = document.getElementById("individualStartDate").value;
                var individualEndDate = document.getElementById("individualEndDate").value;
                
                flag1 = true;
                flag2 = true;
                flag3 = true;


                if(selectReportType == "")
                {
                    printError("individualReportTypeErr", "Please Select Report Type *");
                    flag1 = false;
                }
                else if(individualStartDate == "")
                {
                    printError("individualStartDateErr", "Please Select Start Date *");
                    flag2 = false;
                }
                else if(individualEndDate == "")
                {
                    printError("individualEndDateErr", "Please Select End Date *");
                    flag3 = false;
                }

                if(flag1 == true && flag2 == true && flag3 == true) 
                {
                    $("#addIndividualReportForm").submit();
                } else {
                    return false;
                }
            });

        </script>
    @endsection
