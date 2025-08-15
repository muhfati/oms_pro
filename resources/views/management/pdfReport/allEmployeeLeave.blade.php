<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Manage | Employee Payroll Report</title>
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
    <h3 style="text-align: center; text-decoration: underline;">EMPLOYEE LEAVE REPORT - LEAVE SURMARY REPORT</h3>

    <table class="table-container">
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Full Name</th>
                <th>Department</th>
                <th>Position</th>
                <th>Leave Type</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Day Taken</th>
                <th>Allowance</th>
                <th>Approved By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staffPayrolls as $staffPayroll)
                <tr>
                    <td>{{$staffPayroll->payroll_no}}</td>
                    <td>{{$staffPayroll->first_name}} {{$staffPayroll->last_name}}</td>
                    <td>{{$staffPayroll->admin_hierarchy_name}}</td>
                    <td>{{$staffPayroll->title}}</td>
                    <td>{{$staffPayroll->leave_type_name}}</td>
                    <td>{{$staffPayroll->proposal_start_date}}</td>
                    <td>{{$staffPayroll->proposal_end_date}}</td>
                    <td>{{$staffPayroll->duration_in_day}}</td>
                    <td>{{ number_format($staffPayroll->leave_allowance, 2) }} {{$unit}}</td>
                    <td>{{$staffPayroll->status}}</td>
                    <!-- <td>
                        @if($staffPayroll->signature)
                            <img class="signature-small" src="{{ public_path('/uploads/userProfiles/'.$staffPayroll->signature) }}" alt="signature" style="max-height: 60px; margin-top: 5px;margin-left: -18%;">
                        @else
                            <span>User has No Signature</span>
                        @endif
                    </td> -->
                    
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Notes -->
    <div class="notes" style="margin-top: 20px; page-break-before: always;">
        <h4>Notes:</h4>
        <ul>
            <li>Leave days are calculated excluding weekends and holidays (based on company policy).</li>
            <li>Approved leaves affect leave balances; pending and rejected leaves do not.</li>
            <li>All approved leaves must have signatures recorded.</li>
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
