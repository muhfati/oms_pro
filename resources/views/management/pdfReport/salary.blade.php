<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Manage | E-Manage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 3px;
            padding: 3px;
            line-height: 1.6;
        }
        .header, .footer {
            text-align: center;
        }
        .table-container {
            width: 100%;
            border-collapse: collapse;
            margin-top: 3px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 3px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        p {
            margin: 5px 0;
        }
        h3, h4 {
            margin: 3px 0;
        }
        .approval-section {
            margin-top: 3px;
            text-align: center;
        }
        .approval-box {
            display: inline-block;
            border: 1px solid red;
            padding: 3px;
            margin: 3px;
        }
        .signature-small {
            width: 80%;
            height: auto;
            margin: 0px;
        }
        .logo-small {
            height: 6%;
            margin: 0px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img class="logo-small" src="{{ public_path('/uploads/organizationDocuments/' . $organization[0]->organization_logo) }}" alt="organizationLogo">
        <h3>{{ strtoupper($organization[0]->organization_name) }}</h3>
        <p>P.O. Box: {{ $organization[0]->post_office_box }}, {{ $organization[0]->location_name }}</p>
        <p>Phone: {{ $organization[0]->organization_phone_no }}, Email: {{ $organization[0]->organization_email }}</p>
    </div>
    <hr>

    <h3 style="text-align: center; text-decoration: underline;">RE: REQUEST FOR MONTH SALARY {{ strtoupper($activityName) }}</h3>

    <strong>{{ ucfirst($organization[0]->organization_name) }} - {{$organization[0]->org_bank_account }}</strong>
    <h4>Please pay the following staff salaries for the month of {{ $payroll[0]->month }}.</h4>

    @php
        $totalAmount = 0;
        $totaTaxDeduction = 0;
        $totaSsfDeduction = 0;
        $totaHsfDeduction = 0;
        $totalTaxDeduction = 0;
    @endphp

    <table class="table-container">
        <thead>
            <tr>
                <th>S/N</th>
                <th>Full Name</th>
                <th>Account No</th>
                <th>Bank Name</th>
                <th>Salary Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staffPayrolls as $index => $staffPayroll)
                @php
                    
                    $advanceSalaryRequests = DB::select("
                                SELECT advance_salary_requests.staff_id 
                                FROM advance_salary_requests 
                                WHERE advance_salary_requests.staff_id = ?", [$staffPayroll->staff_id]);
                @endphp
                @if(sizeof($advanceSalaryRequests) > 0 )

                @else
                    @php
                        $stipendSalary = ($staffPayroll->salary_amount * $staffPayroll->stipend_percent) / 100;
                        $hsfDeduction = ($staffPayroll->salary_amount * $staffPayroll->hsf_percent) / 100;
                        $ssfDeduction = ($staffPayroll->salary_amount * $staffPayroll->ssf_percent) / 100;
                        $taxDeduction = ($staffPayroll->salary_amount * $staffPayroll->tax_percent) / 100;
                        $afterDeduction = $staffPayroll->salary_amount - ($hsfDeduction + $ssfDeduction + $taxDeduction);

                        $otherDeductions = DB::select("
                            SELECT tax_deductions.deduction_percent 
                            FROM staff_deductions 
                            INNER JOIN tax_deductions 
                            ON tax_deductions.tax_deduction_id = staff_deductions.tax_deduction_id 
                            WHERE staff_deductions.staff_id = ?", [$staffPayroll->staff_id]);

                        $totalDeduction = 0;
                        foreach ($otherDeductions as $deduction) {
                            $totalDeduction += ($afterDeduction * $deduction->deduction_percent) / 100;
                            
                        }

                        $finalSalary = ($afterDeduction + $stipendSalary) - $totalDeduction;
                        $totalAmount += $finalSalary;
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $staffPayroll->first_name }} {{ $staffPayroll->middle_name }} {{ $staffPayroll->last_name }}</td>
                        <td>{{ $staffPayroll->bank_account_no }}</td>
                        <td>{{ $staffPayroll->bank_name }}</td>
                        <td>{{ number_format($finalSalary, 2) }} {{ $unit }}</td>
                    </tr>
                @endif
            @endforeach
            <tr>
                <td colspan="4"><strong>Total</strong></td>
                <td><strong>{{ number_format($totalAmount, 2) }} {{ $unit }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div style="page-break-before: always;">
        <div class="header">
            <img class="logo-small" src="{{ public_path('/uploads/organizationDocuments/' . $organization[0]->organization_logo) }}" alt="organizationLogo">
            <h3>{{ strtoupper($organization[0]->organization_name) }}</h3>
            <p>P.O. Box: {{ $organization[0]->post_office_box }}, {{ $organization[0]->location_name }}</p>
            <p>Phone: {{ $organization[0]->organization_phone_no }}, Email: {{ $organization[0]->organization_email }}</p>
        </div>
        <hr>
        <h4>Please pay the following Tax Deduction to TRA for the month of {{ $payroll[0]->month }}.</h4>
        <table class="table-container">
            <thead>
                <tr>
                    <th>S/N</th>
                    <th>Full Name</th>
                    <th>TIN Number</th>
                    <th>Tax Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($staffTaxDeduction as $index => $staffPayroll)
                    @php
                        $advanceSalaryRequests = DB::select("
                                SELECT advance_salary_requests.staff_id 
                                FROM advance_salary_requests 
                                WHERE advance_salary_requests.staff_id = ?", [$staffPayroll->staff_id]);
                    @endphp
                    @if(sizeof($advanceSalaryRequests) > 0 )

                    @else
                        @php
                            $taxDeduction = ($staffPayroll->salary_amount * $staffPayroll->tax_percent) / 100;
                            $totaTaxDeduction += $taxDeduction;
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $staffPayroll->first_name }} {{ $staffPayroll->middle_name }} {{ $staffPayroll->last_name }}</td>
                            <td>{{ $staffPayroll->tin_number }}</td>
                            <td>{{ $staffPayroll->tax_percent }}% - {{ number_format($taxDeduction, 2) }} {{ $unit }}</td>
                        </tr>
                    @endif
                @endforeach
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td><strong>{{ number_format($totaTaxDeduction, 2) }} {{ $unit }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="page-break-before: always;">
        <div class="header">
            <img class="logo-small" src="{{ public_path('/uploads/organizationDocuments/' . $organization[0]->organization_logo) }}" alt="organizationLogo">
            <h3>{{ strtoupper($organization[0]->organization_name) }}</h3>
            <p>P.O. Box: {{ $organization[0]->post_office_box }}, {{ $organization[0]->location_name }}</p>
            <p>Phone: {{ $organization[0]->organization_phone_no }}, Email: {{ $organization[0]->organization_email }}</p>
        </div>
        <hr>
        @php $grandTotal = 0; @endphp

        @foreach($staffSsfDeduction as $ssfId => $staffGroup)
            @php
                $groupTotal = 0;
                $ssfName = collect($staffGroup)->first()->ssf_name;
                $unit = collect($staffGroup)->first()->unit;
            @endphp

            <h4>Please pay the {{ $ssfName }} staff contribution for the month  {{$payroll[0]->month}}</h4>
            <table class="table-container">
                <thead>
                    <tr>
                        <th>S/N</th>
                        <th>Full Name</th>
                        <th>SSF Number</th>
                        <th>SSF Name</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($staffGroup as $index => $staffPayroll)
                        @php
                            $advanceSalaryRequests = DB::select("
                                SELECT advance_salary_requests.staff_id 
                                FROM advance_salary_requests 
                                WHERE advance_salary_requests.staff_id = ?", [$staffPayroll->staff_id]);
                        @endphp

                        @if(sizeof($advanceSalaryRequests) > 0 )
                            <!-- Skip if there's an advance salary request -->
                        @else
                            @php
                                // Calculate SSF deductions
                                $organizationSsfTax = ($staffPayroll->salary_amount * $organization[0]->ssf_percent) / 100; 
                                $ssfTaxDeduction = ($staffPayroll->salary_amount * $staffPayroll->ssf_percent) / 100;
                                $totalSsfDeduction = $ssfTaxDeduction + $organizationSsfTax;
                                $groupTotal += $totalSsfDeduction;
                                $grandTotal += $totalSsfDeduction;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $staffPayroll->first_name }} {{ $staffPayroll->middle_name }} {{ $staffPayroll->last_name }}</td>
                                <td>{{ $staffPayroll->ssf_number }}</td>
                                <td>{{ $staffPayroll->ssf_name }}</td>
                                <td>{{ $staffPayroll->ssf_percent + $organization[0]->ssf_percent }}% - {{ number_format($totalSsfDeduction, 2) }} {{ $unit }}</td>
                            </tr>
                        @endif
                    @endforeach
                    <tr>
                        <td colspan="4"><strong>Subtotal ({{ $ssfName }})</strong></td>
                        <td><strong>{{ number_format($groupTotal, 2) }} {{ $unit }}</strong></td>
                    </tr>
                </tbody>
            </table>
        @endforeach
        <!-- <h4>Grand Total: {{ number_format($grandTotal, 2) }} {{ $unit }}</h4> -->
    </div>


  
    <div style="page-break-before: always;">
        <div class="header">
            <img class="logo-small" src="{{ public_path('/uploads/organizationDocuments/' . $organization[0]->organization_logo) }}" alt="organizationLogo">
            <h3>{{ strtoupper($organization[0]->organization_name) }}</h3>
            <p>P.O. Box: {{ $organization[0]->post_office_box }}, {{ $organization[0]->location_name }}</p>
            <p>Phone: {{ $organization[0]->organization_phone_no }}, Email: {{ $organization[0]->organization_email }}</p>
        </div>
        <hr>
        @php $grandTotal = 0; @endphp

        @foreach($staffHsfDeduction as $hsfId => $staffGroup)
            @php
                $groupTotal = 0;
                $hsfName = collect($staffGroup)->first()->hsf_name;
                $unit = collect($staffGroup)->first()->unit;
            @endphp

            <h4>Please pay the {{ $hsfName }} staff contribution for the month  {{$payroll[0]->month}}</h4>
            <table class="table-container">
                <thead>
                    <tr>
                        <th>S/N</th>
                        <th>Full Name</th>
                        <th>HSF Number</th>
                        <th>HSF Name</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($staffGroup as $index => $staffPayroll)
                        @php
                            $advanceSalaryRequests = DB::select("
                                SELECT advance_salary_requests.staff_id 
                                FROM advance_salary_requests 
                                WHERE advance_salary_requests.staff_id = ?", [$staffPayroll->staff_id]);
                        @endphp

                        @if(sizeof($advanceSalaryRequests) > 0 )
                            <!-- Skip if there's an advance salary request -->
                        @else
                            @php
                                // Calculate HSF deductions
                                $organizationHsfTax = ($staffPayroll->salary_amount * $organization[0]->hsf_percent) / 100; 
                                $hsfTaxDeduction = ($staffPayroll->salary_amount * $staffPayroll->hsf_percent) / 100;
                                $totalHsfDeduction = $hsfTaxDeduction + $organizationHsfTax;
                                $groupTotal += $totalHsfDeduction;
                                $grandTotal += $totalHsfDeduction;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $staffPayroll->first_name }} {{ $staffPayroll->middle_name }} {{ $staffPayroll->last_name }}</td>
                                <td>{{ $staffPayroll->hsf_number }}</td>
                                <td>{{ $staffPayroll->hsf_name }}</td>
                                <td>{{ $staffPayroll->hsf_percent + $organization[0]->hsf_percent }}% - {{ number_format($totalHsfDeduction, 2) }} {{ $unit }}</td>
                            </tr>
                        @endif
                    @endforeach
                    <tr>
                        <td colspan="4"><strong>Subtotal ({{ $hsfName }})</strong></td>
                        <td><strong>{{ number_format($groupTotal, 2) }} {{ $unit }}</strong></td>
                    </tr>
                </tbody>
            </table>
        @endforeach
        <!-- <h4>Grand Total: {{ number_format($grandTotal, 2) }} {{ $unit }}</h4> -->
    </div>
    <div>
        @php $grandTotal = 0; @endphp

        @foreach($staffDeductions as $deductionId => $staffGroup)
            @php
                $groupTotal = 0;
                $deductionName = collect($staffGroup)->first()->tax_deduction_name ;
                $unit = collect($staffGroup)->first()->unit;
            @endphp

            <h4 style="page-break-before: always;">
            <div class="header">
                <img class="logo-small" src="{{ public_path('/uploads/organizationDocuments/' . $organization[0]->organization_logo) }}" alt="organizationLogo">
                <h3>{{ strtoupper($organization[0]->organization_name) }}</h3>
                <p>P.O. Box: {{ $organization[0]->post_office_box }}, {{ $organization[0]->location_name }}</p>
                <p>Phone: {{ $organization[0]->organization_phone_no }}, Email: {{ $organization[0]->organization_email }}</p>
            </div>
            <hr>
                Please pay the {{ $deductionName }} staff deduction for the month  {{$payroll[0]->month}}</h4>
            <table class="table-container" >
                <thead>
                    <tr>
                        <th>S/N</th>
                        <th>Full Name</th>
                        <th>Account No</th>
                        <th>Deduction Name</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($staffGroup as $index => $staffPayroll)
                        @php
                            $advanceSalaryRequests = DB::select("
                                SELECT staff_id FROM advance_salary_requests 
                                WHERE staff_id = ?", [$staffPayroll->staff_id]);
                        @endphp

                        @if(empty($advanceSalaryRequests))
                            @php
                                $TaxDeductions = ($staffPayroll->salary_amount * $staffPayroll->deduction_percent) / 100;
                                $groupTotal += $TaxDeductions;
                                $grandTotal += $TaxDeductions;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $staffPayroll->first_name }} {{ $staffPayroll->middle_name }} {{ $staffPayroll->last_name }}</td>
                                <td>{{ $staffPayroll->bank_account_no }}</td>
                                <td>{{ $staffPayroll->tax_deduction_name }}</td>
                                <td>{{ $staffPayroll->deduction_percent }}% - {{ number_format($TaxDeductions, 2) }} {{ $staffPayroll->unit }}</td>
                            </tr>
                        @endif
                    @endforeach
                    <tr>
                        <td colspan="4"><strong>Subtotal ({{ $deductionName }})</strong></td>
                        <td><strong>{{ number_format($groupTotal, 2) }} {{ $unit }}</strong></td>
                    </tr>
                </tbody>
            </table>
        @endforeach
        <!-- <h4>Grand Total: {{ number_format($grandTotal, 2) }} {{ $unit }}</h4> -->
    </div>

    <table style="width: 100%; border: none; border-collapse: collapse; margin-top: 30px;" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <!-- Director (Left) -->
            <td style="width: 50%; vertical-align: top; text-align: left; border: none;">
                {{ $director[0]->title }},<br>
                <span>
                    {{ $director[0]->first_name }} {{ $director[0]->middle_name }} {{ $director[0]->last_name }}
                </span><br>
                @if($director[0]->signature)
                    <img class="signature-small" src="{{ public_path('/uploads/userProfiles/'.$director[0]->signature) }}" alt="signature" style="max-height: 60px; margin-top: 5px;margin-left: -5%;">
                @else
                    <span>User has No Signature</span>
                @endif
            </td>

            <!-- Chief Accountant (Right) -->
            <td style="width: 50%; vertical-align: top; text-align: right; border: none;">
                {{ $accountant[0]->title }},<br>
                <span>
                    {{ $accountant[0]->first_name }} {{ $accountant[0]->middle_name }} {{ $accountant[0]->last_name }}
                </span><br>
                @if($accountant[0]->signature)
                    <img class="signature-small" src="{{ public_path('/uploads/userProfiles/'.$accountant[0]->signature) }}" alt="signature" style="max-height: 60px; margin-top: 5px; margin-right: -25%;">
                @else
                    <span>User has No Signature</span>
                @endif
            </td>
        </tr>
    </table>



</body>
</html>
