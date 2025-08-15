<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Manage | Individual Employee Report</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10px;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 5px;
            padding: 5px;
            line-height: 1.6;
        }
        .header, .footer {
            text-align: center;
        }
        .logo-small {
            height: 60px;
        }
        .table-container {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            page-break-inside: auto;
        }
        table, th, td {
            border: 1px solid black;
            padding: 6px;
            text-align: center;
        }
        th {
            background-color: #6f87f5ff;
            color: white;
        }
        p, h3, h4 {
            margin: 5px 0;
        }
        .approval-section {
            margin-top: 10px;
            text-align: center;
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
        .section-header {
            background-color: rgba(113, 137, 245, 1);
            color: white;
            font-weight: bold;
            text-align: center;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.08;
            width: 50%;
            z-index: -1;
            text-align: center;
        }

        .watermark img {
            width: 100%;
            height: auto;
        }

        .page-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="page-footer">
        This document is confidential and intended for internal HR and payroll use only. -- Generated on: {{ $currentDateTime }}
    </div>

    <div class="watermark">
        <img src="{{ public_path('/uploads/organizationDocuments/' . $organization[0]->organization_logo) }}" alt="Watermark">
    </div>
    <div class="header">
        <img class="logo-small" src="{{ public_path('/uploads/organizationDocuments/' . $organization[0]->organization_logo) }}" alt="organizationLogo">
        <h3>{{ strtoupper($organization[0]->organization_name) }}</h3>
        <p>P.O. Box: {{ $organization[0]->post_office_box }}, {{ $organization[0]->location_name }}</p>
        <p>Phone: {{ $organization[0]->organization_phone_no }}, Email: {{ $organization[0]->organization_email }}</p>
    </div>
    <hr>
    <h3 style="text-align: center; text-decoration: underline;">HUMAN RESOURCE MANAGEMENT - EMPLOYEE PAYROLL REPORT</h3>

    <!-- Payroll Details Section -->
    <table style="width: 100%; margin-bottom: 15px; border-collapse: collapse; border: none;">
        <tr>
            <th colspan="2" class="section-header" style="border: 1px solid #000;">Employee Details</th>
            <th colspan="4" class="section-header" style="border: 1px solid #000; text-align: left;">Information</th>
        </tr>
        <tr>
            <td colspan="2" style="text-align: left; border: 1px solid #000;">Name of Employee</td>
            <td colspan="4" style="border: 1px solid #000; text-align: left;">{{$staff->first_name }} - {{$staff->middle_name}} {{$staff->last_name }}</td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: left; border: 1px solid #000;">Employee ID</td>
            <td colspan="4" style="border: 1px solid #000; text-align: left;">{{$staff->payroll_no}}</td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: left; border: 1px solid #000;">Department</td>
            <td colspan="4" style="border: 1px solid #000; text-align: left;">{{$staff->admin_hierarchy_name}}</td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: left; border: 1px solid #000;">Position</td>
            <td colspan="4" style="border: 1px solid #000; text-align: left;">{{$staff->title}}</td>
        </tr>
         <tr>
            <td colspan="2" style="text-align: left; border: 1px solid #000;">Compensation Type</td>
            <td colspan="4" style="border: 1px solid #000; text-align: left;">{{($staff->salary_amount * $staff->stipend_percent) / 100;}}</td>
        </tr>
         <tr>
            <td colspan="2" style="text-align: left; border: 1px solid #000;">Pay Periode</td>
            <td colspan="4" style="border: 1px solid #000; text-align: left;">{{$startDate}} - {{$endDate}}</td>
        </tr>
         <tr>
            <td colspan="2" style="text-align: left; border: 1px solid #000;">Salary or Rate</td>
            <td colspan="4" style="border: 1px solid #000; text-align: left; ">USD 2,500 / month + USD 10 / overtime hour</td>
        </tr>
         <tr>
            <td colspan="2" style="text-align: left; border: 1px solid #000;">Bank Account</td>
            <td colspan="4" style="border: 1px solid #000; text-align: left;">{{ '**** **** **** ' . substr($staff->bank_account_no, -4) }}</td>
        </tr>
         <tr>
            <td colspan="2" style="text-align: left; border: 1px solid #000;">Payment Date</td>
            <td colspan="4" style="border: 1px solid #000; text-align: left;">{{$startDate}} - {{$endDate}}</td>
        </tr>
         <tr>
            <td colspan="2" style="text-align: left; border: 1px solid #000;">Payment Mode</td>
            <td colspan="4" style="border: 1px solid #000; text-align: left;">Bank Transfer</td>
        </tr>
    </table>

    @php
        $totalAmount = 0;
        $stipendSalary = 0;
        $hsfDeduction = 0;
        $ssfDeduction = 0;
        $taxDeduction = 0;
        $totalGrossPay = 0;
        $totalBonus = 0;
        $totalDeductions = 0;
        $totalNetPay = 0;
        $afterDeduction = 0;

    @endphp

    <!-- Payroll Table -->
    <table class="table-container" style="page-break-before: always;">
        <thead>
            <tr>
                <th>Period</th>
                <th>Full Name</th>
                <th>Gross Pay</th>
                <th>Total Bonus<br>(stipend + allowance)</th>
                <th>Total Deductions<br>(all deductions)</th>
                <th>Net Pay</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staffPayrolls as $staffPayroll)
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

                    $totalGrossPay += $staffPayroll->salary_amount;
                    $totalBonus += $stipendSalary;
                    $totalDeductions += $totalDeduction;
                    $totalNetPay += $finalSalary;
                @endphp
                <tr>
                    <td>{{$staffPayroll->month}} - {{$staffPayroll->year}}</td>
                    <td>{{$staffPayroll->first_name}} {{$staffPayroll->last_name}}</td>
                    <td>{{ number_format($staffPayroll->salary_amount, 2) }} {{$unit}}</td>
                    <td>{{ number_format($stipendSalary, 2) }} {{$unit}}</td>
                    <td>{{ number_format($totalDeduction, 2) }} {{$unit}}</td>
                    <td>{{ number_format($finalSalary, 2) }} {{$unit}}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2">Total</th>
                <td>{{ number_format($totalGrossPay, 2) }} {{$unit}}</td>
                <td>{{ number_format($totalBonus, 2) }} {{$unit}}</td>
                <td>{{ number_format($totalDeductions, 2) }} {{$unit}}</td>
                <td>{{ number_format($totalNetPay, 2) }} {{$unit}}</td>
            </tr>
        </tfoot>
    </table>

    <!-- Notes -->
    <div class="notes" style="margin-top: 20px; page-break-before: always;">
        <h4>Notes:</h4>
        <ul>
            <li>Gross Pay: Base salary + overtime (calculated at $10/hr).</li>
            <li>Bonus: Monthly transport and meal allowance.</li>
            <li>Deductions: PAYE, Pension, Health Insurance.</li>
            <li>Net Pay: Final amount paid after deductions.</li>
            <li>Overtime Rate: USD 10/hr (Standard per HR Policy Section 5.3).</li>
            <li>Payment processed and verified by Finance Department on {{$endDate}}.</li>
        </ul>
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
                    <img class="signature-small" src="{{ public_path('/uploads/userProfiles/'.$director[0]->signature) }}" alt="signature" style="max-height: 60px; margin-top: 5px;margin-left: -18%;">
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
                    <img class="signature-small" src="{{ public_path('/uploads/userProfiles/'.$accountant[0]->signature) }}" alt="signature" style="max-height: 55px; margin-top: 5px; margin-right: -25%;">
                @else
                    <span>User has No Signature</span>
                @endif
            </td>
        </tr>
    </table>

    <div class="footer" style="page-break-before: always;">
        <div class="header">
            <img class="logo-small" src="{{ public_path('/uploads/organizationDocuments/' . $organization[0]->organization_logo) }}" alt="organizationLogo">
            <h3>{{ strtoupper($organization[0]->organization_name) }}</h3>
            <p>P.O. Box: {{ $organization[0]->post_office_box }}, {{ $organization[0]->location_name }}</p>
            <p>Phone: {{ $organization[0]->organization_phone_no }}, Email: {{ $organization[0]->organization_email }}</p>
        </div>
         <hr>
   
        <div style="border: 1px solid #000; padding: 15px; margin-top: 20px;">
            <p><strong>Official Stamp:</strong> _____________________</p>
            <p style="font-style: italic;">This document is confidential and intended for internal HR and payroll use only.</p>
        </div>
    </div>
    <!-- Footer -->

</body>
</html>
