<!DOCTYPE html>
<html lang="en" data-topbar-color="dark">
    <!-- Mirrored from coderthemes.com/ubold/layouts/default/pages-starter.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 08 Mar 2023 23:18:42 GMT -->
    <head>
        <meta charset="utf-8" />
        <title>eOpsEnter |eOpsEnter</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @include('includes.style')
        <script type = "text/javascript">
            window.history.forward();
            function noBack() {
                window.history.forward();
            }
        </script>
        <style>
            @keyframes shake {
                    0% { transform: rotate(0deg); }
                    20% { transform: rotate(-10deg); }
                    40% { transform: rotate(10deg); }
                    60% { transform: rotate(-10deg); }
                    80% { transform: rotate(10deg); }
                    100% { transform: rotate(0deg); }
                }
        </style>
    </head>
    <body>
        <!-- Begin page -->
        <div id="wrapper">
            <!-- preloader -->
            <div id="preloader" style="opacity:.50;" >
                <div id="status">
                    <div class="spinner-border avatar-lg text-primary m-2"></div>
                </div>
            </div>
            <!-- ajax button spiner -->
            <div id="overlay">
                <div class="cv-spinner">
                    <span class="spinners"></span>
                </div>
            </div>
            <!--  Menu  -->
                <div class="app-menu">
                    @include('includes.left')
                </div>
            </div>
            <!--  Left menu End  -->
            <!-- Start Page Content here -->
            <div class="content-page">
                <!--  Topbar Start  -->
                <div class="navbar-custom">
                    @include('includes.top')
                </div>
                <!--  Topbar End -->
                <div class="content">
                    <!-- Start Content-->
                   @yield('content')
                </div>
                <!-- content -->
               <!-- Footer Start -->
               <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6">
                            <div style="color: black"> © <script>document.write(new Date().getFullYear())</script> <strong style="font-family: 'Playfair Display', serif; color:black;">eOpsEntre</strong>  All Rights Reserved | Designed by<a href="https://www.haminass.com/" target="_blank" style="color:blue;"> Haminass Group Limited</a></div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-none d-md-flex gap-4 align-item-center justify-content-md-end footer-links">
                                    <a href="javascript: void(0);">FAQ</a>
                                    <a href="javascript: void(0);">Help?</a>
                                    <a href="javascript: void(0);">Support</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
                <!-- end Footer -->
            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->

        <!-- Modal Logout -->
        <div class="modal fade"  id="staticBackdrop" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog" >
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="staticBackdropLabel"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400" style="font-size:20px"></i> &nbsp;
                            <span style="color:#264019;font-size: 20px;font-family: Calibri">Ready To Leave?</span>
                        </h3>
                    </div>
                    <div class="modal-body">Click "Logout" Below If You Are Ready To End Your Current Session.</div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                        <a class="btn btn-primary"href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                            {{ __('Logout') }}</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End  Logout -->

        <!-- start view all user detail modal -->
        <div class="modal fade" id="view-staff-more-details-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All User Details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindStaffModatData">
                                 
                    </div>
                </div>
            </div>
        </div>

        <!-- start view all asset detail modal -->
        <div class="modal fade" id="view-asset-more-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All Asset Details</h4>
                        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button> -->
                    </div>
                    <div class="modal-body" id="bindAssetMoreDetails">
                                 
                    </div>
                </div>
            </div>
        </div>

         <!-- start view all asset detail for sell modal -->
        <div class="modal fade" id="sale-asset-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:8%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Sale Asset</h4>
                        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button> -->
                    </div>
                    <div class="modal-body">
                        <form role="form" id="saleAssetForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class='row'>
                                <div class='col-12' style="color:#005cbf;font-size: 15px">
                                    <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                    <strong id="errorMsg"> <strong>
                                </div>
                            </div>
                            <hr>
                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <input type="hidden" name="saleAssetRegistrationId" class="form-control" id="saleAssetRegistrationId" readonly>
                                        <input type="hidden" name="saleAssetTypeId" class="form-control" id="saleAssetTypeId" readonly>

                                        <label for="saleAssetName" class="form-label">Asset Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="saleAssetName" class="form-control" id="saleAssetName"  placeholder="Enter Asset Name" readonly>
                                        <div class="error" id="saleAssetNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="saleModelNumber" class="form-label">Model Number <strong style="color:red;">*</strong></label>
                                        <input type="text" name="saleModelNumber" class="form-control" id="saleModelNumber"  placeholder="Enter Model Number" readonly>
                                        <div class="error" id="saleModelNumberErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="saleRegistrationNo" class="form-label">Asset Registration Number <strong style="color:red;">*</strong></label>
                                        <input type="text" name="saleRegistrationNo" class="form-control" id="saleRegistrationNo"  placeholder="Enter Asset Registration Number" readonly>
                                        <div class="error" id="saleRegistrationNoErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="buyerFirstName" class="form-label">First Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="buyerFirstName" class="form-control" id="buyerFirstName"  placeholder="Enter First name">
                                        <div class="error" id="buyerFirstErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="buyerMiddleName" class="form-label">Middle Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="buyerMiddleName" class="form-control" id="buyerMiddleName"  placeholder="Enter Middle name">
                                        <div class="error" id="buyerMiddleErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="buyerLastName" class="form-label">Last Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="buyerLastName" class="form-control" id="buyerLastName"  placeholder="Enter Last name">
                                        <div class="error" id="buyerLastErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="buyerGender" class="form-label">Gender <strong style="color:red;">*</strong></label>
                                        <select name="buyerGender" id="buyerGender" class="form-control select2" data-toggle="select2" data-width="100%">
                                            <option value="" selected disabled >Select Gender</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                        <div class="error" id="buyerGenderErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="buyerAddress" class="form-label">Address <strong style="color:red;">*</strong></label>
                                        <input type="text" name="buyerAddress" class="form-control" id="buyerAddress"  placeholder="Enter Address">
                                        <div class="error" id="buyerAddressErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="buyerPhoneNo" class="form-label">Phone No <strong style="color:red;">*</strong></label>
                                        <input type="text" name="buyerPhoneNo" class="form-control" id="buyerPhoneNo"  placeholder="Enter Phone No">
                                        <div class="error" id="buyerPhoneNoErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="saleDate" class="form-label">Sale Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="saleDate" class="form-control" id="saleDate"  placeholder="Enter Sale Date" min="<?php echo date('Y-m-d', strtotime('-5 days')); ?>"
                                        max="<?php echo date('Y-m-d'); ?>">
                                        <div class="error" id="saleDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="saleCost" class="form-label">Price <strong style="color:red;">*</strong></label>
                                        <input type="number" step="any" name="saleCost" class="form-control" id="saleCost"  placeholder="Enter Price ">
                                        <div class="error" id="saleCostErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="saleFile" class="form-label">Sale Document<strong style="color:red;"> </strong></label>
                                            <input type="file" name="saleFile" class="form-control" id="saleFile"  placeholder="Upload Sale File ">
                                        <div class="error" id="saleFileErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div id="saleAssetCapacity" >
                               
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="saleComment" class="form-label">Sale Description <strong style="color:red;">*</strong></label>
                                        <textarea name="saleComment" id="saleComment" class="form-control" rows="4"></textarea>                                              

                                        <div class="error" id="saleCommentErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
 
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="saleAssetSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div> 
                        </form>      
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="view-activity-model" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 90vw !important; width: 90vw !important; margin-right:1%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All Sub Activity Details</h4>
                        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button> -->
                    </div>
                    <div class="modal-body" id="bindModatData">
                                 
                    </div>
                </div>
            </div>
        </div>

        @include('includes.script')
        <script>

            var canHrModule = @json(auth()->user()->can('HR Module'));
            var today = new Date();
            var max_date = new Date();
            max_date.setFullYear(today.getFullYear() -18);

            function formatDate(date) {
                let dd = String(date.getDate()).padStart(2, '0');
                let mm = String(date.getMonth() + 1).padStart(2, '0');
                let yyyy = date.getFullYear();
                return `${yyyy}-${mm}-${dd}`;
            }

            $('#dobName').attr('max',formatDate(max_date));
            // $('#employmentDate').attr('max',formatDate(max_date));

            function empDate(){
                dob =document.getElementById("dobName").value;
                var dob =new Date(dob);
                dob.setFullYear(dob.getFullYear()+18);
                // $('#employmentDate').attr('max',formatDate(today));
                // $('#employmentDate').attr('min',formatDate(dob));
            }

            function retireeEmpDate(){
                dob =document.getElementById("retiree_dob").value;
                var dob =new Date(dob);
                dob.setFullYear(dob.getFullYear()+18);
                // $('#employmentDate').attr('max',formatDate(today));
                // $('#employmentDate').attr('min',formatDate(dob));
            }
            $('#calender').hide();

            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                }
            })

            function printError(elemId, hintMsg) {
                document.getElementById(elemId).innerHTML = hintMsg;
            }

            document.addEventListener("DOMContentLoaded", () => {
                const projectStartDate = document.getElementById('projectStartDate');
                const fundStartDate = document.getElementById('fundStartDate');

                const today = new Date();
                
                // Get today's date in YYYY-MM-DD format
                const maxDate = today.toISOString().split('T')[0];
                
                // Calculate the date 7 days ago
                const sevenDaysAgo = new Date(today);
                sevenDaysAgo.setDate(today.getDate() - 29);
                const minDate = sevenDaysAgo.toISOString().split('T')[0];
                
                // Set min and max attributes
                projectStartDate.setAttribute('max', maxDate);
                projectStartDate.setAttribute('min', minDate);
                fundStartDate.setAttribute('max', maxDate);
                fundStartDate.setAttribute('min', minDate);
            });

            $(document).ready(function(){
                $('.modal').modal({
                    backdrop: 'static',  // Prevent clicking outside to close
                    keyboard: false      // Prevent closing with the escape key
                });
            })
            
            //view staff details data
            function viewUserDetailFunction(userId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                var url = "{{ route('getStaffDetails', ':id') }}";
                var urls = url.replace(':id', userId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        const salaryAmount = parseFloat(response.staff[0]['salary_amount']) || 0;
                        const hsfPercent = parseFloat(response.staff[0]['hsf_percent']) || 0;
                        const ssfPercent = parseFloat(response.staff[0]['ssf_percent']) || 0;
                        const taxPercent = parseFloat(response.staff[0]['tax_percent']) || 0;

                        const hsfDeduction = (salaryAmount * hsfPercent / 100);
                        const ssfDeduction = (salaryAmount * ssfPercent / 100);
                        const taxDeduction = (salaryAmount * taxPercent / 100);
                        const afterDeduction = salaryAmount - (hsfDeduction + ssfDeduction + taxDeduction);
                        console.log(response.staff[0]['id']); 

                        if (response.statusCode === 200) {
                            var staff = response.staff[0]['id'];
                            var temp = "";
                            var stipand = (response.staff[0]['stipend_percent'] * response.staff[0]['salary_amount'])/100;
                            temp += "<div class='modal-body'>";
                            temp += "<h4>Staff Details</h4>";
                                temp += "<div class=\"row\">";
                                    temp += "<div class=\"col-md-2 d-none d-lg-block pt-3\" align=\"center\"> ";
                                        if (response.staff[0]['signature'] != null && response.staff[0]['upload_file'] != null) {
                                            temp += "<img alt='User Picture' src='/uploads/userProfiles/" + response.staff[0]['upload_file'] + "' class='img-circle img-responsive' width='50%'>";
                                            temp += "<center>";
                                            temp += "<img alt='User Signature' src='/uploads/userProfiles/" + response.staff[0]['signature'] + "' class='img-circle img-responsive' width='50%'>";
                                            temp += "</center>";
                                        }
                                    temp += "</div>";
                                    temp += "<div class=\"user col-md-10 col-lg-10\"> ";
                                        temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                                        temp += "<thead>";
                                            temp += "<tr>";
                                                temp += "<th>Payroll No :</th>";
                                                    temp += "<td><code>" + response.staff[0]['payroll_no'] + "</code></td>";
                                                temp += "<th>Full Name :</th>";
                                                    temp += "<td><code>" + response.staff[0]['first_name'] + " "  + response.staff[0]['last_name']  + "</code></td>";
                                                temp += "<th>Phone No :</th>";
                                                    temp += "<td><code>" + response.staff[0]['phone_no'] + "</code></td>";
                                            temp += "</tr>";

                                            temp += "<tr>";
                                                temp += "<th>Address :</th>";
                                                    temp += "<td><code>" + response.staff[0]['address'] + "</code></td>";
                                                temp += "<th>Email :</th>";
                                                    temp += "<td><code>" + response.staff[0]['email'] + "</code></td>";
                                                temp += "<th>Title :</th>";
                                                    temp += "<td><code>" + response.staff[0]['title'] + "</code></td>";
                                            temp += "</tr>";

                                            temp += "<tr>";
                                                temp += "<th>Working Area :</th>";
                                                    temp += "<td><code>" + response.staff[0]['admin_hierarchy_name'] + "</code></td>";
                                                temp += "<th>Education Level :</th>";
                                                    temp += "<td><code>" + response.staff[0]['education_level_name'] + "</code></td>";
                                                temp += "<th>Role :</th>";
                                                    temp += "<td><code>" + response.staff[0]['name'] + "</code></td>";
                                            temp += "</tr>";
                                            temp += "<tr>";
                                                temp += "<th>Employment Type :</th>";
                                                    temp += "<td><code>" + response.staff[0]['employment_type_name'] + "</code></td>";
                                                temp += "<th>Employment Date :</th>";
                                                    temp += "<td><code>" + response.staff[0]['employment_date'] + "</code></td>";
                                                temp += "<th>End Date :</th>";
                                                    temp += "<td><code>" + response.staff[0]['contract_end_date'] + "</code></td>";
                                            temp += "</tr>";

                                            temp += "<tr>";
                                                temp += "<th>Salary Scale :</th>";
                                                    temp += "<td><code>" + response.staff[0]['scale_code'] + "</code></td>";
                                                temp += "<th>Salary Amount :</th>";
                                                    temp += "<td><code>" + Number(response.staff[0]['salary_amount']).toLocaleString() + " " + response.staff[0]['unit']  + "</code></td>";
                                                temp += "<th>Stipend Amount:</th>";
                                                    temp += "<td><code>" + Number((response.staff[0]['stipend_percent'] * response.staff[0]['salary_amount'])/100).toLocaleString() + " " + response.staff[0]['unit']  + "</code></td>";
                                            temp += "</tr>";
                                            temp += "<tr>";
                                                temp += "<th>Tax Deduction:</th>";
                                                    temp += "<td><code>" + Number((response.staff[0]['tax_percent'] * response.staff[0]['salary_amount'])/100).toLocaleString() + " " + response.staff[0]['unit']  + "</code></td>";
                                                temp += "<th>SSF Deduction :</th>";
                                                    temp += "<td><code>" + Number((response.staff[0]['ssf_percent'] * response.staff[0]['salary_amount'])/100).toLocaleString() + " " + response.staff[0]['unit']  + "</code></td>";
                                                temp += "<th>HSF Deduction :</th>";
                                                    temp += "<td><code>" + Number((response.staff[0]['hsf_percent'] * response.staff[0]['salary_amount'])/100).toLocaleString() + " " + response.staff[0]['unit']  + "</code></td>";
                                            temp += "</tr>";

                                            temp += "<tr>";
                                                temp += "<th>Bank Account :</th>";
                                                    temp += "<td><code>" + response.staff[0]['bank_account_no'] + "</code></td>";
                                                temp += "<th>Bank Name :</th>";
                                                    temp += "<td><code>" + response.staff[0]['bank_name'] + "-" + response.staff[0]['abraviation']  +"</code></td>";
                                                temp += "<th>Salary Fund Source :</th>";
                                                    temp += "<td><code>" + response.staff[0]['source_name'] + "</code></td>";
                                            temp += "</tr>";

                                            temp += "<tr>";
                                                temp += "<th>TIN Number :</th>";
                                                    temp += "<td><code>" + response.staff[0]['tin_number'] + "</code></td>";
                                                temp += "<th>SSF Number :</th>";
                                                    temp += "<td><code>" + response.staff[0]['ssf_number']  +"</code></td>";
                                                temp += "<th>HSF Number :</th>";
                                                    temp += "<td><code>" + response.staff[0]['hsf_number'] + "</code></td>";
                                            temp += "</tr>";
                                        temp += "</thead>";
                                        temp += "</table>";
                                    temp += "</div>";
                                temp += "</div>";
                            temp += "</div>";
                            
                            temp += "<div class='modal-body'>";
                                temp += "<div class=\"row\">";
                                    temp += "<div class=\"col-md-6 d-none d-lg-block pt-3 pr-4\" align=\"center\">";
                                        temp += "<h4>Staff Deduction Details</h4>";
                                        temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                                            temp += "<thead>";
                                                temp += "<tr class='modalTable'>";
                                                    temp += "<th>Deduction Name</th>";
                                                    temp += "<th>Deduction Amount</th>";
                                                    temp += "<th>Action</th>";
                                                temp += "</tr>";
                                            temp += "</thead>";
                                            temp += "<tbody>";
                                                $.each(response.staffDeductions, function(index, value) {
                                                    temp += "<tr>";
                                                        temp += "<td>" + value.tax_deduction_name + "</td>";
                                                        let amount = (value.deduction_percent * afterDeduction) / 100;
                                                        temp += "<td>"+ value.deduction_percent + "% - "  +  Number(amount).toLocaleString() + " " + response.staff[0]['unit']  +"</td>";
                                                        temp += "<td>";
                                                            temp += "<button type=\"button\" onclick=\"deleteDeduction('"+value.staff_deduction_id+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Delete Deduction\">";
                                                                temp += "<i class=\"fa fa-trash\"></i>";
                                                            temp += "</button>";
                                                        temp += "<td>";
                                                    temp += "</tr>";
                                                });
                                            temp += "</tbody>";
                                        temp += "</table>";
                                    temp += "</div>";
                                    temp += "<div class=\"col-md-6 d-none d-lg-block pt-3 pl-4\" align=\"center\">";
                                        temp += "<h4>Staff Allowance Details</h4>";
                                        temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                                            temp += "<thead>";
                                                temp += "<tr class='modalTable'>";
                                                    temp += "<th>Project Name</th>";
                                                    temp += "<th>Allowance Amount</th>";
                                                    temp += "<th>Action</th>";
                                                temp += "</tr>";
                                            temp += "</thead>";
                                            temp += "<tbody>";
                                                $.each(response.staffStipends, function(index, value) {
                                                    temp += "<tr>";
                                                    temp += "<td>" + value.project_name + "</td>";
                                                    temp += "<td>" + value.allowance_percent + "%</td>";
                                                    let amount = (value.allowance_percent * response.staff[0]['salary_amount']) / 100;
                                                    temp += "<td>" + value.allowance_percent + "% - "  +Number(amount).toLocaleString() + " " + response.staff[0]['unit']  +"</td>";
                                                    temp += "<td>";
                                                        temp += "<button type=\"button\" onclick=\"deleteStipend('"+value.staff_stipend_id+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Delete Allowance\">";
                                                            temp += "<i class=\"fa fa-trash\"></i>";
                                                        temp += "</button>";
                                                    temp += "<td>";
                                                    temp += "</tr>";
                                                });
                                            temp += "</tbody>";
                                        temp += "</table>";
                                    temp += "</div>";
                                temp += "</div>"; 
                            temp += "</div>"; 

                            temp += "<div class='modal-body'>";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead><tr class='modalTable'><th>File Name</th><th>View File</th></tr></thead><tbody>";

                            $.each(response.staffAttachments, function(index, value) {
                                temp += "<tr><td>" + value.upload_name + "</td><td>";
                                temp += "<div class='col-auto'>";
                                temp += "<a href='/uploads/userProfiles/" + value.upload_file + "' target='_blank' class='btn btn-link btn-sm text-muted'>";
                                temp += "<i class='fa fa-download'></i></a>";
                                temp += "<a href='/uploads/userProfiles/" + value.upload_file + "' target='_blank' class='text-muted fw-bold'>" + value.upload_name + "</a>";
                                temp += "</div></td></tr>";
                            });

                            temp += "</tbody></table></div>";
                            temp+= "<div class=\"text-end\">";
                                temp+= "<button type=\"button\" id=\"closedModal\" class=\"btn btn-md float-left\" data-bs-dismiss=\"modal\">";
                                        temp+= "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close";
                                temp+= "</button> &nbsp; &nbsp;";
                                if(canHrModule){
                                    temp += "<button type=\"button\" value=\""+response.staff[0]['id']+"\" id=\"addStaffAllowances\" class=\"btn btn-primary waves-effect waves-light \" data-bs-toggle=\"modal\" data-bs-target=\"#add-staff-allowance-modal\" title=\"Edit Staff Detail\">";
                                        temp += "<i class=\"mdi mdi-plus-circle\"></i> Add Allowance";
                                    temp+= "</button> &nbsp; &nbsp;";

                                    temp += "<button type=\"button\" id=\"addStaffDetails\" class=\"btn btn-md btn-info waves-effect waves-light\" data-bs-toggle=\"modal\" data-bs-target=\"#add-staff-detail-modal\" value=\"" + response.staff[0]['id'] + "\" title=\"Change Employment Detail\">";
                                        temp += "<i class=\"mdi mdi-pencil\"></i> Change Employment Detail";
                                    temp += "</button>&nbsp;&nbsp;";
                                }
                                

                                temp += "<button type=\"button\" class=\"btn btn-danger waves-effect waves-light float-left\" data-bs-dismiss=\"modal\" onclick=\"userBlockFunction(" + staff + ")\">";
                                temp += "<i class=\"fa fa-trash\" aria-hidden=\"true\"></i> Block Contract";
                                temp += "</button> &nbsp; &nbsp;";
                            temp+= "</div>";
                            
                            $("div#bindStaffModatData").html(temp);
                        } else {
                            console.error("Unauthorized access or unexpected response:", response);
                        }
                    },
                    error: function(response) {
                        console.error("Error fetching data:", response);
                    }
                });
            }

            //view asset details data
            function viewAssetDetailFunction(assetRegistrationId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                var url = "{{ route('viewAssetMore', ':id') }}";
                var urls = url.replace(':id', assetRegistrationId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                       
                        if (response.status['statusCode'] === 200) {
                            var asset = response.asset[0]; // assume first asset
                            var temp = "";

                            temp += "<div class='modal-body'>";
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"user col-md-12 col-lg-12\">";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead>";

                            temp += "<tr>";
                            temp += "<th>Asset Type :</th><td><code>" + asset.type_name + "</code></td>";
                            temp += "<th>Asset Brand Name :</th><td><code>" + asset.asset_name + "</code></td>";
                            temp += "<th>Model Number :</th><td><code>" + asset.model_number + "</code></td>";
                            temp += "</tr>";

                            if (asset.asset_type_id === 7) {
                                temp += "<tr>";
                                temp += "<th>Folder / File Name :</th><td><code>" + asset.folder_name + "</code></td>";
                                temp += "<th>Access Type :</th><td><code>" + asset.access_type + "</code></td>";
                                temp += "<th>Ownership Type:</th><td><code>" + asset.ownership_type + "</code></td>";
                                temp += "</tr>";
                            }

                            temp += "<tr>";
                            temp += "<th>Registration Number :</th><td><code>" + asset.registration_number + "</code></td>";
                            temp += "<th>Serial Number :</th><td><code>" + asset.serial_number + "</code></td>";
                            temp += "<th>Department Name :</th><td><code>" + asset.admin_hierarchy_name + "</code></td>";
                            temp += "</tr>";

                            if (asset.asset_type_id === 3) {
                                temp += "<tr>";
                                temp += "<th>RAM Capacity:</th><td><code>" + asset.ram_capacity + "</code></td>";
                                temp += "<th>Hard Disk Capacity :</th><td><code>" + asset.disk_capacity + "</code></td>";
                                temp += "<th>Processor Speed:</th><td><code>" + asset.cpu_capacity + "</code></td>";
                                temp += "</tr>";
                            }

                            temp += "<tr>";
                            temp += "<th>Purchase Date :</th><td><code>" + asset.purchase_date + "</code></td>";
                            temp += "<th>Purchase Cost :</th><td><code>" + Number(asset.purchase_cost).toLocaleString() + " " + asset.unit + "</code></td>";
                            temp += "<th>Warrant End Date :</th><td><code>" + asset.warrant_end_date + "</code></td>";
                            temp += "</tr>";

                            temp += "<tr>";
                            temp += "<th>Received Date:</th><td><code>" + asset.start_date + "</code></td>";
                            temp += "<th>Condition Name :</th><td><code>" + asset.condition_name + "</code></td>";
                            temp += "<th>Receiver Name:</th><td><code>" + asset.create_first + " " + asset.create_middle + " " + asset.create_last + "</code></td>";
                            temp += "</tr>";

                            temp += "<tr>";
                            temp += "<th>Supplier Name:</th><td><code>" + asset.vendor_name + "</code></td>";
                            temp += "<th>Donor Name :</th><td><code>" + asset.source_name + "</code></td>";
                            temp += "<th>User Name :</th><td><code>" + asset.user_first + " " + asset.user_middle + " " + asset.user_last + "</code></td>";
                            temp += "</tr>";

                            temp += "<tr>";
                            temp += "<th>Asset Description:</th><td colspan=\"5\"><code>" + asset.asset_description + "</code></td>";
                            temp += "</tr>";

                            if (asset.asset_type_id === 7) {
                                temp += "<tr>";
                                temp += "<th>Access Roles :</th>";
                                temp += "<td colspan=\"5\"><code>";

                                $.each(response.softwareAssetAccessRole, function(index, value) {
                                    if (value == null || value === '') {
                                        temp += "Null, ";
                                    } else {
                                        temp += value.access_role + ", ";
                                    }
                                });

                                temp += "</code></td>";
                                temp += "</tr>";
                            }

                            temp += "<tr>";
                            temp += "<th>Asset Link Device :</th>";
                            temp += "<td colspan=\"5\"><code>";
                            $.each(response.assetLinkDevices, function(index, value) {
                                if (value == null || value === '') {
                                     temp += "Null, ";
                                }
                                else{
                                    temp += value.registration_number +",";
                                }
                            }); 
                            temp += "</code></td>";
                            temp += "</tr>";

                            temp += "<tr>";
                            temp += "<th>Asset Documents :</th>";
                            temp += "<td colspan=\"5\"><code>";
                            console.log(response.assetAttachments);
                            $.each(response.assetAttachments, function(index, value) {
                                
                                if (value.file_name  == null || value.file_name === '') {
                                }
                                else{
                                    temp += "<a href=\"{{asset('uploads/assetDocuments/')}}/" + value.file_name + "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"" + value.upload_name +"\">";
                                        temp += "<i class=\"fa fa-download\"></i>";       
                                    temp += "</a>";
                                }
                            }); 
                            temp += "</code></td>";
                            temp += "</tr>";

                            temp += "</thead>";
                            temp += "</table>";
                            temp += "</div></div></div>";

                            temp += "<div class='modal-body'>";
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-md-12 d-none d-lg-block pt-3 pl-4\" align=\"center\">";
                            temp += "<h4>Depreciation Records</h4>";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead><tr class='modalTable'>";
                            temp += "<th>Registration Number</th><th>Depreciation Method</th><th>Depreciation Year</th><th>Depreciation Amount</th>";
                            temp += "</tr></thead><tbody>";

                            $.each([response.depreciations], function(index, value) {
                                temp += "<tr>";
                                temp += "<td><code>" + value.registration_number + "</code></td>";
                                temp += "<td><code>" + value.method + "</code></td>";
                                temp += "<td><code>" + value.depreciation_year + "</code></td>";
                                temp += "<td><code>" + Number(value.depreciation_amount).toLocaleString() + " "+ value.unit +"</code></td>";
                                temp += "</tr>";
                            });

                            temp += "</tbody></table></div>";
                            temp += "</div></div>";

                            temp += "<div class='modal-body'>";
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-md-12 d-none d-lg-block pt-3 pl-4\" align=\"center\">";
                            temp += "<h4>Maintenance Records</h4>";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead><tr class='modalTable'>";
                            temp += "<th>Maintenance Date</th><th>Condition</th><th>Repleaceable Device</th><th>Description</th><th>Maintenance File</th><th>Maintenance By </th>";
                            temp += "</tr></thead><tbody>";

                            $.each(response.maintenances, function(index, value) {
                                temp += "<tr>";
                                temp += "<td><code>" + value.maintenance_date + "</code></td>";
                                temp += "<td><code>" + value.condition_name + "</code></td>";
                                temp += "<td><code>" + value.replaceable_device + "</code></td>";
                             
                                temp += "<td><code>" + value.description + "</code></td>";
                                temp += "<td><code><a href=\"{{asset('uploads/assetDocuments/')}}/" + value.file_name + "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Maintenance Document\">";
                                    temp += "<i class=\"fa fa-download\"></i>";       
                                temp += "</a></code></td>";
                                temp += "<td><code>" + value.first_name + " "+ value.last_name + "</code></td>";
                                temp += "</tr>";
                            });

                            temp += "</tbody></table></div>";
                            temp += "</div></div>";

                            if (asset.asset_type_id === 3) {
                                temp += "<div class='modal-body'>";
                                temp += "<div class=\"row\">";
                                temp += "<div class=\"col-md-12 d-none d-lg-block pt-3 pl-4\" align=\"center\">";
                                temp += "<h4>Specification Records</h4>";
                                temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                                temp += "<thead><tr class='modalTable'>";
                                temp += "<th>RAM Capacity</th><th>Hard Disk Capacity </th><th>Processor Capacity</th><th>Start Date </th><th>End Date</th>";
                                temp += "</tr></thead><tbody>";

                                $.each(response.specifications, function(index, value) {
                                    temp += "<tr>";
                                    temp += "<td><code>" + value.ram_capacity + "</code></td>";
                                    temp += "<td><code>" + value.disk_capacity + "</code></td>";
                                    temp += "<td><code>" + value.cpu_capacity + "</code></td>";
                                    temp += "<td><code>" + value.created_at + "</code></td>";
                                    temp += "<td><code>" + value.deleted_at + "</code></td>";
                                    temp += "</tr>";
                                });

                                temp += "</tbody></table></div>";
                                temp += "</div></div>";
                            }

                            if (asset.is_rental) {
                                // Rental Records
                                temp += "<div class='modal-body'>";
                                temp += "<div class=\"row\">";
                                temp += "<div class=\"col-md-12 d-none d-lg-block pt-3 pl-4\" align=\"center\">";
                                temp += "<h4>Rent Records</h4>";
                                temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                                temp += "<thead><tr class='modalTable'>";
                                temp += "<th>Full Name</th><th>Phone No </th><th>Rent Cost</th><th>Start Date </th><th>End Date</th>";
                                temp += "</tr></thead><tbody>";

                                $.each(response.rentalAssets, function(index, value) {
                                    temp += "<tr>";
                                    temp += "<td><code>" + value.first_name + " " + value.middle_name + " " + value.last_name+"</code></td>";
                                    temp += "<td><code>" + value.phone_no + "</code></td>";
                                    temp += "<td><code>" + value.rent_cost + " " + value.rent_si_unit+"</code></td>";
                                    temp += "<td><code>" + value.rent_start_date + "</code></td>";
                                    temp += "<td><code>" + value.rent_end_date + "</code></td>";
                                    temp += "</tr>";
                                });

                                temp += "</tbody></table></div>";
                                temp += "</div></div>";
                            }

                            // Department Records
                            temp += "<div class='modal-body'>";
                            temp += "<div class=\"row\">";
                            temp += "<div class=\"col-md-6 d-none d-lg-block pt-3 pr-4\" align=\"center\">";
                            temp += "<h4>Department Records</h4>";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead><tr class='modalTable'>";
                            temp += "<th>Department Name</th><th>Received Date</th><th>Removed Date</th>";
                            temp += "</tr></thead><tbody>";

                            $.each(response.departments, function(index, value) {
                                temp += "<tr>";
                                temp += "<td><code>" + value.admin_hierarchy_name + "</code></td>";
                                temp += "<td><code>" + value.start_date + "</code></td>";
                                temp += "<td><code>" + value.deleted_at + "</code></td>";
                                temp += "</tr>";
                            });

                            temp += "</tbody></table></div>";

                            // Condition Records
                            temp += "<div class=\"col-md-6 d-none d-lg-block pt-3 pl-4\" align=\"center\">";
                            temp += "<h4>Condition Records</h4>";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead><tr class='modalTable'>";
                            temp += "<th>Condition</th><th>Condition Start Date</th><th>Condition End Date</th>";
                            temp += "</tr></thead><tbody>";

                            $.each(response.conditions, function(index, value) {
                                temp += "<tr>";
                                temp += "<td><code>" + value.condition_name + "</code></td>";
                                temp += "<td><code>" + value.start_date + "</code></td>";
                                temp += "<td><code>" + value.deleted_at + "</code></td>";
                                temp += "</tr>";
                            });

                            temp += "</tbody></table></div>";
                            temp += "</div></div>";
                            
                            temp+= "<div class=\"text-end\">";
                                temp+= "<button type=\"button\" id=\"closedModal\" class=\"btn btn-md\" data-bs-dismiss=\"modal\">";
                                        temp+= "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close";
                                temp+= "</button> &nbsp; &nbsp;";

                                if(asset.deleted_at === null){
                                    temp+= "<button type=\"button\" class=\"btn btn-danger waves-effect waves-light float-left\" data-bs-dismiss=\"modal\" onclick=\"assetBlockFunction(" + asset.asset_registration_id + ")\">";
                                        temp+= "<i class=\"fa fa-trash\" aria-hidden=\"true\"></i> Delete";
                                    temp+= "</button> &nbsp; &nbsp;";
                                    
                                    temp += "<button type=\"button\" id=\"saleAsset\" class=\"btn btn-md btn-info waves-effect waves-light\" data-bs-toggle=\"modal\" data-bs-target=\"#sale-asset-modal\" value=\""+asset.asset_registration_id+"\" title=\"Sale Assert\">";
                                    temp += "<i class=\"mdi mdi-sale\"></i> Sale Asset";
                                    temp += "</button>&nbsp;&nbsp;";
                                }
                            temp+= "</div>";

                            $("div#bindAssetMoreDetails").html(temp);

                        } else {
                            console.error("Unexpected response or unauthorized:", response);
                        }
                    },
                    error: function(response) {
                        console.error("Error fetching data:", response);
                    }
                });
            }

            // View basic asset details by id and display in form
            $(document).on('click','#saleAsset',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content'); 
                var assetRegistrationId =$(this).val();
               
                var url= "{{ route('getAssetById',':id') }}";
                urls = url.replace(':id',assetRegistrationId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) 
                    {
                        var temp = '';
                        if (response['statusCode'] === 200) 
                        {
                            var asset = response[0][0]; 
                            $("#saleAssetName").val(asset.asset_name); 
                            $("#saleModelNumber").val(asset.model_number); 
                            $("#saleRegistrationNo").val(asset.registration_number); 
                            $("#saleAssetRegistrationId").val(asset.asset_registration_id);
                            $("#saleAssetTypeId").val(asset.asset_type_id);

                            if(asset.asset_type_id === 3)
                            {
                                temp +="<div id=\"saleAssetCapacity\">";
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"saleRamCapacity\" class=\"form-label\">RAM Capacity <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"saleRamCapacity\" class=\"form-control\" id=\"saleRamCapacity\"  placeholder=\"Enter RAM Capacity\" value=\""+asset.ram_capacity+"\" readonly=\"readonly\">";
                                                temp +="<div class=\"error\" id=\"saleRamCapacityErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"saleDiskCapacity\" class=\"form-label\">Hard Disk Capacity <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"saleDiskCapacity\" class=\"form-control\" id=\"saleDiskCapacity\"  placeholder=\"Enter Hard Disk Capacity\" value=\""+asset.disk_capacity+"\" readonly=\"readonly\">";
                                                temp +="<div class=\"error\" id=\"saleDiskCapacityErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"saleCpuCapacity\" class=\"form-label\">Processor Capacity <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"saleCpuCapacity\" class=\"form-control\" id=\"saleCpuCapacity\"  placeholder=\"Enter RAM Capacity\" value=\""+asset.cpu_capacity+"\" readonly=\"readonly\">";
                                                temp +="<div class=\"error\" id=\"saleCpuCapacityErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";

                                $("div#saleAssetCapacity").html(temp);
                            }
                        }
                        else{
                            var asset = response[0][0]; 
                            $("#maintAssetName").val(asset.asset_name); 
                            $("#maintModelNumber").val(asset.model_number); 
                            $("#maintRegistrationNo").val(asset.registration_number); 
                            $("#maintAssetRegistrationId").val(asset.asset_registration_id);
                            $("#maintAssetTypeId").val(asset.asset_type_id);
                        }
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#buyerFirstName', function(e){
                printError("buyerFirstErr", "");
            });
            $(document).on('click', '#buyerMiddleName', function(e){
                printError("buyerMiddleErr", "");
            });
            $(document).on('click', '#buyerLastName', function(e){
                printError("buyerLastErr", "");
            });
            $(document).on('change', '#buyerGender', function(e){
                printError("buyerGenderErr", "");
            });
            $(document).on('click', '#buyerAddress', function(e){
                printError("buyerAddressErr", "");
            });
            $(document).on('click', '#buyerPhoneNo', function(e){
                printError("buyerPhoneNoErr", "");
            });
            $(document).on('click', '#saleDate', function(e){
                printError("saleDateErr", "");
            });
            $(document).on('click', '#saleCost', function(e){
                printError("saleCostErr", "");
            });
            $(document).on('click', '#saleFile', function(e){
                printError("saleFileErr", "");
            });
            $(document).on('click', '#saleComment', function(e){
                printError("saleCommentErr", "");
            });

            // sale asset validation
            $(document).on('click', '#saleAssetSubmit', function(e){
                e.preventDefault();

                var selectAssetType = document.getElementById("saleAssetTypeId").value;

                var firstname = document.getElementById("buyerFirstName").value;
                var middlename = document.getElementById("buyerMiddleName").value;
                var lastname = document.getElementById("buyerLastName").value;
                var selectGender = document.getElementById("buyerGender").value;
                var adressname = document.getElementById("buyerAddress").value;
                var phoneno = document.getElementById("buyerPhoneNo").value;

                var saleDate = document.getElementById("saleDate").value;
                var saleCost = document.getElementById("saleCost").value;
                var saleComment = document.getElementById("saleComment").value;
                var saleFile = document.getElementById("saleFile").value;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-z A-Z']{3,25}$/;

                var regexPdf = [".pdf"];
                var regexPng = [".jpeg",".jpg"];

                maintenanceFilePdf = saleFile.substring(saleFile.lastIndexOf('.'));

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 =
                    flag11 = flag12 = flag13 = true;

                if(firstname == "")
                {
                    printError("buyerFirstErr", "Please Enter First Name *");
                    flag1 = false;
                }
                else if(regex.test(firstname) === false)
                {
                    printError("buyerFirstErr", "First Name Does not Contain Number *");
                    flag1 = false;
                }
                else if(middlename == "")
                {
                    printError("buyerMiddleErr", "Please Enter Middle Name *");
                    flag2 = false;
                }
                else if(regex.test(middlename) === false)
                {
                    printError("buyerMiddleErr", "Middle Name Does not Contain Number *");
                    flag2 = false;
                }
                else if(lastname == "")
                {
                    printError("buyerLastErr", "Please Enter Last Name *");
                    flag3 = false;
                }
                else if(regex.test(lastname) === false)
                {
                    printError("buyerLastErr", "Last Name Does not Contain Number *");
                    flag3 = false;
                }
                else if(selectGender == "")
                {
                    printError("buyerGenderErr", "Please Select Gender *");
                        flag4 = false;
                }
                else if(adressname == "")
                {
                    printError("buyerAddressErr", "Please Enter Address Name *");
                    flag5 = false;
                }
                else if(regex.test(adressname) === false)
                {
                    printError("buyerAddressErr", "Address Name Does not Contain Number *");
                    flag5 = false;
                }
                else if(phoneno == "")
                {
                    printError("buyerPhoneNoErr", "Please Enter Phone No *");
                    flag6 = false;
                }
                else if(regexPhone.test(phoneno) === false && regexPhone1.test(phoneno) === false) {
                   
                    printError("buyerPhoneNoErr", "Invalid Phone No,Please Enter Correct Phone No*");
                    flag6 = false;
                }
                else if(saleDate == "")
                {
                    printError("saleDateErr", "Please Select Sale Date *");
                        flag7 = false;
                }
                else if(saleCost == "")
                {
                    printError("saleCostErr", "Please Enter Sale Cost *");
                        flag8 = false;
                }
                else if(maintenanceFilePdf == "")
                {
                    printError("saleFileErr", "Please Upload Sale Document *");
                    flag9 = false;
                }
                else if(regexPdf.indexOf(maintenanceFilePdf) < 0)
                {
                    printError("saleFileErr", "Upload file extension is Invalid, Pleease Upload pdf or png file*");
                    flag9 = false;
                }
                else if(saleComment == "")
                {
                    printError("saleCommentErr", "Please Enter Sale Description *");
                        flag10 = false;
                }

                if(flag1 && flag2 && flag3 && flag4 && flag5 && flag6 && flag7 && flag8 && flag9 && flag10 && flag11 && flag12 && flag13) {
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    let formData = new FormData($('#saleAssetForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/saleAsset",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response){
                            if(response['statusCode'] === 201) {
                                $('#sale-asset-modal').modal('hide');
                                swal({
                                    title: "Good job!",
                                    text: "Asset Sold successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            
                            } 
                            else if(response['statusCode'] === 404) {
                                $('#sale-asset-modal').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Asset id not found , Failed to sold asset",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 500) {
                                $('#sale-asset-modal').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Internal Server Error, Failed to sold asset "+ response['message'],
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else {
                                $('#maintenance-asset-modal').modal('hide');
                                swal({
                                    title: "Unauthorized!",
                                    text: "You are not authorized",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response) {
                            console.error(response);
                        }
                    });
                } else {
                    return false;
                }
            });

            // block asset or deleted
            function assetBlockFunction(AssetID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('destroyAsset',':id') }}";
                url = url.replace(':id',AssetID);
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
                                data:{_token, AssetID:AssetID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "Asset Blocked Successfuly !.",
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

            // Block user or deleted
            function userBlockFunction(staffID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('delete-account',':id') }}";
                url = url.replace(':id',staffID);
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
                                data:{_token, staffID:staffID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "User Account Blocked Successfuly !.",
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

            //View project sub Activity 
            function viewActivityDetailFunction(projStageActivityId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                  // Split the string by '/'
                const parts = projStageActivityId.split("/");
                var check = null;

                // Validate the parts
                if (parts.length < 2) {
                    console.error("Invalid projStageActivityId format");
                    return null;
                }

                const id = parts[0];
                const status = parts[1]?.trim(); // Trim to remove any unwanted spaces
                let url = null;

                // Determine the correct route based on the status
                switch (status) {
                    case "Approved":
                        url = "{{ route('getApprovedSubActivity', ':id') }}";
                        break;
                    case "InProcess":
                        url = "{{ route('getInProcessSubActivity', ':id') }}";
                        break;
                    case "Denied":
                        url = "{{ route('getDeniedSubActivity', ':id') }}";
                        break;
                    case "All":
                        url = "{{ route('getAllSubActivity', ':id') }}";
                        break;
                    default:
                        console.error("Invalid status:", status);
                        return null;
                }
                if (url) {
                    urls = url.replace(':id', id);
                    $.ajax({
                        url: urls,
                        type: "GET",
                        dataType: 'json',
                        success: function(response){
                            console.log(response );
                            var temp = '';
                            if(response[1]['statusCode'] === 200){
                                temp +="<div class=\"modal-body\">";
                                    temp +="<div class=\"row align-items-center\" style=\"margin-bottom: 20px\">";
                                        temp +="<div class=\"col-sm-4\">";
                                            temp +="<div class=\"d-flex align-items-start\">";
                                                temp +="<div class=\"w-100\">";
                                                    temp +="<p class=\"mb-1\"><b>Project Name</b></p>";
                                                    temp +="<h3 class=\"page-title\" style=\"color: #005cbf;\">"+response[3][0]['project_name']+"</h3>";
                                                temp +="</div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-sm-4\">";
                                            temp +="<div class=\"text-center my-3 my-sm-0\">";
                                                temp +="<p class=\"mb-1\"><b>Main Activity Name</b></p>";
                                                temp +="<h3 class=\"page-title\" style=\"color:rgb(19, 19, 18);\">"+response[3][0]['activity_name']+"</h3>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-sm-4\">";
                                            temp +="<div class=\"text-center my-3 my-sm-0\">";
                                                temp +="<p class=\"mb-1\"><b>Main Activity Remain Budget</b></p>";
                                                temp +="<h3 class=\"page-title\" style=\"color:rgb(19, 19, 18);\">"+Number(response[3][0]['total_budget'] - response[5]).toLocaleString() +  " "+ response[3][0]['unit'] + "</h3>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp+="<table class=\"table\" style=\"border-collapse: collapse; border-spacing: 0; width: 100%;\">";
                                        temp+="<thead>";
                                            temp+= "<tr class=\"modalTable\">";
                                                    temp+="<th>Sub Activity</th>";
                                                    temp+="<th>Item</th>";
                                                    temp+="<th>Item Cost</th>";
                                                    // temp+="<th>Unit Cost</th>";
                                                    temp+="<th>Participant</th>";
                                                    temp+="<th>Days</th>";
                                                    temp+="<th>Total</th>";
                                                    temp+="<th>Previus Comment</th>";
                                                    temp+="<th>Status</th>";
                                                    temp+="<th>Requester</th>";
                                                    temp+="<th>Documents</th>";
                                                    temp+="<th>Action</th>";
                                                    
                                                temp+="</tr>";
                                        temp+=" </thead>";
                                        temp+="<tbody>";
                                            $.each(response[0], function(prop, value) {
                                                if(response[0][prop]['activity_name'] === check){

                                                }
                                                else
                                                {
                                                    if(canStaff)
                                                    {
                                                        temp += "<tr>";
                                                            temp += "<td>" + response[0][prop]['activity_name'] + "</td>";

                                                            var items = '';
                                                            var itemCosts = '';
                                                            var displayedItemCombinations = []; // To store unique combinations of item_name and item_cost

                                                            // Ensure response[2] exists and contains data
                                                            if (response[2] && Object.keys(response[2]).length > 0) {
                                                                Object.values(response[2]).forEach(function (entry) {

                                                                    if (entry.itemNameCost && Array.isArray(entry.itemNameCost)) {
                                                                        entry.itemNameCost.forEach(function (item) {
                                                                            if (item.proj_stage_activity_id !== response[0][prop]['proj_stage_activity_id']) {
                                                                                return; // Skip if IDs don't match
                                                                            }

                                                                            var itemCombination = item.item_name + '-' + item.item_cost;

                                                                            // Check if this combination has already been added
                                                                            if (!displayedItemCombinations.includes(itemCombination)) {
                                                                                items += item.item_name + ', ';
                                                                                itemCosts += Number(item.item_cost).toLocaleString() + ' ' + response[0][prop]['unit'] + ', ';
                                                                                // Add the combination to the list of displayed items
                                                                                displayedItemCombinations.push(itemCombination);
                                                                            }
                                                                        });
                                                                    }
                                                                });

                                                                // Remove the trailing commas
                                                                items = items.slice(0, -2);
                                                                itemCosts = itemCosts.slice(0, -2);
                                                            }

                                                            // Append data to the table
                                                            temp += "<td>" + items + "</td>";
                                                            temp += "<td>" + itemCosts + "</td>";

                                                            // temp += "<td>" + Number(response[0][prop]['unit_cost']).toLocaleString() + " "+ response[0][prop]['unit'] + "</td>";
                                                            temp += "<td>" + Number(response[0][prop]['participant']).toLocaleString() +"</td>";
                                                            temp += "<td>" + Number(response[0][prop]['number_day']).toLocaleString() + "</td>"; 
                                                            temp += "<td>" + Number(response[0][prop]['total_budget']).toLocaleString() + " "+ response[0][prop]['unit'] + "</td>";

                                                            // Initialize variables
                                                            var comments = ''; // Stores the final formatted comments
                                                            var displayedCommentCombination = []; // Tracks unique activity_comment-title combinations

                                                            // Ensure response[4] exists and contains data
                                                            if (response[4] && Object.keys(response[4]).length > 0) {
                                                                Object.values(response[4]).forEach(function (entry) {
                                                                    if (entry.activityComment && Array.isArray(entry.activityComment)) {
                                                                        entry.activityComment.forEach(function (item) {
                                                                            // Ensure the proj_stage_activity_id matches
                                                                            if (item.proj_stage_activity_id !== response[0][prop]['proj_stage_activity_id']) {
                                                                                return; // Skip if IDs don't match
                                                                            }

                                                                            var commentCombination = item.activity_comment + ' - ' + item.title;

                                                                            // Avoid duplicates
                                                                            if (!displayedCommentCombination.includes(commentCombination)) {
                                                                                displayedCommentCombination.push(commentCombination);
                                                                            }
                                                                        });
                                                                    }
                                                                });

                                                                // Join all unique comment combinations with commas
                                                                comments = displayedCommentCombination.length > 0 ? displayedCommentCombination.join(', ') : '-';
                                                            }

                                                            // Append the formatted comments to the table row
                                                            temp += "<td>" + comments + "</td>";

                                                            temp += "<td>" + response[0][prop]['status'] + "</td>";
                                                            temp += "<td>" + response[0][prop]['first_name'] + " " + response[0][prop]['last_name'] + "</td>";
                                                            temp += "<td>";
                                                                if (response[0][prop]['request_file'] && response[0][prop]['sub_activity_comment_upload_type_id'] === 16) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['request_file']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Request Document\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['payment_receipt'] && response[0][prop]['used_activity_item_upload_type_id'] === 17) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['payment_receipt']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Payment Receipt\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['activty_report'] && response[0][prop]['upload_type_id'] === 11) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['activty_report']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Financial Report\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['file_name'] && response[0][prop]['project_attachment_upload_type_id'] === 18) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['activty_report']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Narrative Report\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                            temp += "</td>";
                                                            temp += "<td>";
                                                                temp += "<div style=\"display: flex; gap: 10px;\">";
                                                                    
                                                                    if(canCompleteProjectSubActivity)
                                                                    {
                                                                        temp += "<a class=\"btn btn-primary waves-effect waves-light\" href=\"{{ url('subActivityRequestPdfView') }}/"+response[0][prop]['proj_stage_activity_id']+"\" style=\"color:rgb(253, 254, 255)\" title=\"Preview Request\">";
                                                                            temp += "<i class=\"fa fa-print\"></i>";
                                                                        temp += "</a>";
                                                                    
                                                                        if(response[0][prop]['status'] === 'PAID_COMPLETED' && userID === response[0][prop]['created_by']){
                                                                            temp += "<button type=\"button\" onclick=\"completeProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-primary waves-effect waves-light float-end\" title=\"Upload Financial Report\">";
                                                                                temp += "<i class=\"fa fa-upload\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else if(response[0][prop]['status'] === 'ACTIVITY_REPORT_UPLOADED' && userID === response[0][prop]['created_by']){
                                                                            temp += "<button type=\"button\" onclick=\"completeProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-info waves-effect waves-light float-end\" title=\"Upload Narrative Report\">";
                                                                                temp += "<i class=\"fa fa-upload\"></i>";
                                                                            temp += "</button>";
                                                                        }

                                                                        if(response[0][prop]['is_published'] === false && userID === response[0][prop]['created_by'])
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"editProjectSubActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"projectEditSubActivity\" class=\"btn btn-info waves-effect waves-light \" data-bs-toggle=\"modal\" data-bs-target=\"#edit-project-activity-modal\" title=\"Edit Request\">";
                                                                            temp += "<i class=\"mdi mdi-pencil\"></i>";
                                                                            temp += "</button>";

                                                                            temp += "<button type=\"button\" onclick=\"publishProjectSubActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-primary waves-effect waves-light \" title=\"Published Activity\">";
                                                                            temp += "<i class=\"fa fa-check\"></i>";
                                                                            temp += "</button>";

                                                                            temp += "<button type=\"button\" onclick=\"deleteProjectSubActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Delete Activity\">";
                                                                            temp += "<i class=\"fa fa-trash\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                    }
                                                                temp += "</div>";
                                                            temp += "</td>";
                                                        temp += "</tr>";
                                                    }
                                                    else if(response[0][prop]['status'] != 'SUBMITTED' && !canStaff){
                                                        temp += "<tr>";
                                                            temp += "<td>" + response[0][prop]['activity_name'] + "</td>";

                                                            var items = '';
                                                            var itemCosts = '';
                                                            var displayedItemCombinations = []; // To store unique combinations of item_name and item_cost

                                                            // Ensure response[2] exists and contains data
                                                            if (response[2] && Object.keys(response[2]).length > 0) {
                                                                Object.values(response[2]).forEach(function (entry) {
                                                                    
                                                                    if (entry.itemNameCost && Array.isArray(entry.itemNameCost)) {
                                                                        entry.itemNameCost.forEach(function (item) {
                                                                            if (item.proj_stage_activity_id !== response[0][prop]['proj_stage_activity_id']) {
                                                                                return; // Skip if IDs don't match
                                                                            }

                                                                            var itemCombination = item.item_name + '-' + item.item_cost;

                                                                            // Check if this combination has already been added
                                                                            if (!displayedItemCombinations.includes(itemCombination)) {
                                                                                items += item.item_name + ', ';
                                                                                itemCosts += Number(item.item_cost).toLocaleString() + ' ' + response[0][prop]['unit'] + ', ';
                                                                                // Add the combination to the list of displayed items
                                                                                displayedItemCombinations.push(itemCombination);
                                                                            }
                                                                        });
                                                                    }
                                                                });

                                                                // Remove the trailing commas
                                                                items = items.slice(0, -2);
                                                                itemCosts = itemCosts.slice(0, -2);
                                                            }

                                                            // Append data to the table
                                                            temp += "<td>" + items + "</td>";
                                                            temp += "<td>" + itemCosts + "</td>";

                                                            // temp += "<td>" + Number(response[0][prop]['unit_cost']).toLocaleString() + " "+ response[0][prop]['unit'] + "</td>";
                                                            temp += "<td>" + Number(response[0][prop]['participant']).toLocaleString() +"</td>";
                                                            temp += "<td>" + Number(response[0][prop]['number_day']).toLocaleString() + "</td>"; 
                                                            temp += "<td>" + Number(response[0][prop]['total_budget']).toLocaleString() + " "+ response[0][prop]['unit'] + "</td>";

                                                            // Initialize variables
                                                            var comments = ''; // Stores the final formatted comments
                                                            var displayedCommentCombination = []; // Tracks unique activity_comment-title combinations

                                                            // Ensure response[4] exists and contains data
                                                            if (response[4] && Object.keys(response[4]).length > 0) {
                                                                Object.values(response[4]).forEach(function (entry) {
                                                                    if (entry.activityComment && Array.isArray(entry.activityComment)) {
                                                                        entry.activityComment.forEach(function (item) {
                                                                            // Ensure the proj_stage_activity_id matches
                                                                            if (item.proj_stage_activity_id !== response[0][prop]['proj_stage_activity_id']) {
                                                                                return; // Skip if IDs don't match
                                                                            }

                                                                            var commentCombination = item.activity_comment + ' - ' + item.title;

                                                                            // Avoid duplicates
                                                                            if (!displayedCommentCombination.includes(commentCombination)) {
                                                                                displayedCommentCombination.push(commentCombination);
                                                                            }
                                                                        });
                                                                    }
                                                                });

                                                                // Join all unique comment combinations with commas
                                                                comments = displayedCommentCombination.length > 0 ? displayedCommentCombination.join(', ') : '-';
                                                            }

                                                            // Append the formatted comments to the table row
                                                            temp += "<td>" + comments + "</td>";

                                                            temp += "<td>" + response[0][prop]['status'] + "</td>";
                                                            temp += "<td>" + response[0][prop]['first_name'] + " " + response[0][prop]['last_name'] + "</td>";
                                                            temp += "<td>";
                                                                if (response[0][prop]['request_file'] && response[0][prop]['sub_activity_comment_upload_type_id'] === 16) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['request_file']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Request Document\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['payment_receipt'] && response[0][prop]['used_activity_item_upload_type_id'] === 17) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['payment_receipt']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Payment Receipt\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['activty_report'] && response[0][prop]['upload_type_id'] === 11) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['activty_report']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Financial Report\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                                if (response[0][prop]['file_name'] && response[0][prop]['project_attachment_upload_type_id'] === 18) { 
                                                                    temp += "<div class=\"col-auto\">";
                                                                    temp += "<a href=\"{{asset('uploads/projectDocument/')}}/" + response[0][prop]['activty_report']+ "\" target=\"_blank\" class=\"btn btn-link btn-sm text-primary fw-bold\" title=\"Sub Activity Narrative Report\">";
                                                                    temp += "<i class=\"fa fa-download\"></i>";
                                                                
                                                                    temp += "</a>";
                                                                    temp += "</div>";
                                                                }
                                                            temp += "</td>";
                                                            temp += "<td>";
                                                                temp += "<div style=\"display: flex; gap: 10px;\">";
                                                                    if(canApproveProjectSubActivity && canDeniedProjectSubActivity)
                                                                    {
                                                                        temp += "<a class=\"btn btn-primary waves-effect waves-light\" href=\"{{ url('subActivityRequestPdfView') }}/"+response[0][prop]['proj_stage_activity_id']+"\" style=\"color:rgb(253, 254, 255)\" title=\"Preview Request\">";
                                                                            temp += "<i class=\"fa fa-print\"></i>";
                                                                        temp += "</a>";

                                                                        if(response[0][prop]['is_published'] === true && response[0][prop]['permision_name'] === 'Staff Officer' && canProjectManager)
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"approvedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-success waves-effect waves-light\" title=\"Approve Activity\">";
                                                                                temp += "<i class=\"mdi mdi-check-circle-outline\"></i>";
                                                                            temp += "</button>";
                                                                        
                                                                            temp += "<button type=\"button\" onclick=\"deniedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Deny Activity\">";
                                                                                temp += "<i class=\"fa fa-ban\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && response[0][prop]['permision_name'] === 'Project Manager' && canHeadOfDepartment)
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"approvedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-success waves-effect waves-light\" title=\"Approve Activity\">";
                                                                                temp += "<i class=\"mdi mdi-check-circle-outline\"></i>";
                                                                            temp += "</button>";
                                                                        
                                                                            temp += "<button type=\"button\" onclick=\"deniedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Deny Activity\">";
                                                                                temp += "<i class=\"fa fa-ban\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && (response[0][prop]['permision_name']=== 'Head of Department' || response[0][prop]['permision_name']=== 'Project Manager') && canAccountantOfficer)
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"approvedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-success waves-effect waves-light\" title=\"Approve Activity\">";
                                                                                temp += "<i class=\"mdi mdi-check-circle-outline\"></i>";
                                                                            temp += "</button>";
                                                                        
                                                                            temp += "<button type=\"button\" onclick=\"deniedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Deny Activity\">";
                                                                                temp += "<i class=\"fa fa-ban\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && response[0][prop]['permision_name'] === 'Accountant Officer' && canChiefAccountant)
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"approvedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-success waves-effect waves-light\" title=\"Approve Activity\">";
                                                                                temp += "<i class=\"mdi mdi-check-circle-outline\"></i>";
                                                                            temp += "</button>";
                                                                        
                                                                            temp += "<button type=\"button\" onclick=\"deniedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Deny Activity\">";
                                                                                temp += "<i class=\"fa fa-ban\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && (response[0][prop]['permision_name'] === 'Chief Accountant' || response[0][prop]['permision_name'] === 'Accountant Officer') && canMEOfficer)
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"approvedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-success waves-effect waves-light\" title=\"Approve Activity\">";
                                                                                temp += "<i class=\"mdi mdi-check-circle-outline\"></i>";
                                                                            temp += "</button>";
                                                                        
                                                                            temp += "<button type=\"button\" onclick=\"deniedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Deny Activity\">";
                                                                                temp += "<i class=\"fa fa-ban\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else if(response[0][prop]['is_published'] === true && (response[0][prop]['permision_name'] === 'M&E Officer' || response[0][prop]['permision_name'] === 'Chief Accountant') && canDirector )
                                                                        {
                                                                            temp += "<button type=\"button\" onclick=\"approvedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-success waves-effect waves-light\" title=\"Approve Activity\">";
                                                                                temp += "<i class=\"mdi mdi-check-circle-outline\"></i>";
                                                                            temp += "</button>";
                                                                        
                                                                            temp += "<button type=\"button\" onclick=\"deniedProjectActivity('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"maritalID\" class=\"btn btn-danger waves-effect waves-light \" title=\"Deny Activity\">";
                                                                                temp += "<i class=\"fa fa-ban\"></i>";
                                                                            temp += "</button>";
                                                                        }
                                                                        else{

                                                                        }
                                                                    }
                                                                    if( response[0][prop]['status'] == 'APPROVED_BY_DIRECTOR' && (canChiefAccountant || canAccountantOfficer))
                                                                    {
                                                                        temp += "<button type=\"button\" onclick=\"paymentApproveForm('"+response[0][prop]['proj_stage_activity_id']+"')\" id=\"projectEditSubActivity\" class=\"btn btn-info waves-effect waves-light \" data-bs-toggle=\"modal\" data-bs-target=\"#add-payment-modal\" title=\"Approve Payment Request\">";
                                                                            temp += "<i class=\"fa fa-dollar-sign\"></i>";
                                                                            temp += "</button>";
                                                                    }
                                                                temp += "</div>";
                                                            temp += "</td>";
                                                        temp += "</tr>";
                                                    }
                                                    else{

                                                    }
                                                }
                                                check = response[0][prop]['activity_name'];
                                            });
                                        temp+= "</tbody>";
                                    temp+= "</table>";
                                    temp+= "<div class=\"text-end\">";
                                        temp+= "<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md float-left\" data-bs-dismiss=\"modal\">";
                                                temp+= "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close";
                                        temp+= "</button>";
                                    temp+= "</div>";
                                temp +="</div>";
                            }
                            else{
                                temp +="<div class=\"modal-body\">";
                                    temp +="<div class=\"row align-items-center\" style=\"margin-bottom: 20px\">";
                                        temp +="<div class=\"col-sm-12\">";
                                            temp +="<div class=\"text-center my-3 my-sm-0\">";
                                                temp +="<h3 class=\"page-title\" style=\"color:rgb(19, 19, 18);\">No Data Found </h3>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                    temp+= "<div class=\"text-end\">";
                                        temp+= "<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md float-left\" data-bs-dismiss=\"modal\">";
                                                temp+= "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close";
                                        temp+= "</button>";
                                    temp+= "</div>";
                                temp +="</div>";
                            }
                            
                            $("div#bindModatData").html(temp);
                        },
                        error: function (response){
                        }
                    });
                }
            }

            $(document).on('click', '#closedModal', function(e){
                location.reload();
            });

        </script>
    </body>

<!-- Mirrored from coderthemes.com/ubold/layouts/default/pages-starter.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 08 Mar 2023 23:18:42 GMT -->
</html>
