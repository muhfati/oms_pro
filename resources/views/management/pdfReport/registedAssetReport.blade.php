<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Manage | E-Manage</title>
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
        Day & Time: {{ $currentDateTime }}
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

    <h3 style="text-align: center; text-decoration: underline;">REGISTERED ASSET REPORT</h3>

    <table class="table-container">
        <thead>
            <tr>
                <th>SN</th>
                 <th>Asset ID</th>
                <th>Asset Name</th>
                <th>Category</th>
                <th>Registration Date</th>
                <th>User</th>
                <th>Asset Status</th>
                <th>Location</th>
                 <th>Asset Value</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $i =1; $check = null;
            @endphp
            @foreach($assets as $asset)
                @if($check == $asset->asset_registration_id)

                @else
                    <tr>
                        <td>{{$i}}</td>
                        <td>{{$asset->registration_number}}</td>
                        <td>{{$asset->asset_name}}</td>
                        <td>{{$asset->type_name}}</td>
                        <td>{{$asset->created_at}}</td>
                        <td>{{ $asset->first_name }} {{ $asset->last_name }}</td>
                        <td>{{$asset->condition_name}}</td>
                         <td>
                            @php

                            $asset_departments = DB::table('asset_departments as ad')
                                        ->leftJoin('admin_hierarchies as ah', 'ah.admin_hierarchy_id', '=', 'ad.admin_hierarchy_id')
                                        ->select('ah.admin_hierarchy_name')
                                        ->whereNotNull('ad.deleted_at')
                                        ->where('ad.asset_registration_id',$asset->asset_registration_id)
                                        ->get();
                            @endphp

                            @foreach ($asset_departments as $projectStaff) 
                                {{$projectStaff->admin_hierarchy_name}}
                            @endforeach

                         </td>

                        <td>{{$asset->useful_life}}</td>
                    </tr>
                @endif
                @php 
                    $check = $asset->asset_registration_id;
                    $i++;
                @endphp
            @endforeach
           
        </tbody>
    </table>

    <table style="width: 100%; border: none; border-collapse: collapse; margin-top: 30px;" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td style="width: 50%; vertical-align: top; text-align: left; border: none;">
                Prepared by,<br>
                <span>{{ $staff[0]->first_name }} {{ $staff[0]->middle_name }} {{ $staff[0]->last_name }}</span>  <br>
                @if($staff[0]->signature)
                    <img class="signature-small" src="{{ public_path('/uploads/userProfiles/'.$staff[0]->signature) }}" alt="signature" style="max-height: 60px; margin-top: 5px; margin-left: -15%;">
                @else
                    <span>User has No Signature</span>
                @endif
            </td>
        </tr>
        <tr>
            <td style="width: 50%; vertical-align: top; text-align: center; border: none;">
                Printed By,<br>
                <span>{{ $staff[0]->first_name }} {{ $staff[0]->middle_name }} {{ $staff[0]->last_name }}</span>  <br>
            </td>
        </tr>
        <tr>
            <td style="width: 50%; vertical-align: top; text-align: center; border: none;">
                Official Stamp: 
                <span>....................................</span>  <br>
            </td>
        </tr>
    </table>
</body>
</html>
