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
            line-height: 1.6; /* Adjust this value as needed */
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
            margin: 5px 0; /* Reduce space above and below paragraphs */
        }

        h3, h4 {
            margin: 3px 0; /* Reduce space around headings */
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
        .singature-small{
            width: 80%; 
            height: 5%;
            margin: 0px;
        }
        .logo-small{
            height: 6%;
            margin: 0px;
        }
        
    </style>
</head>
<body>
    <div class="header">
        <img class="logo-small" src="{{public_path('/uploads/organizationDocuments/'.$organizations[0]->organization_logo)}}" alt="organizationLogo" style="">

        <h3>{{ strtoupper(trans($organizations[0]->organization_name))}}</h3>
        <p>P.O. Box : {{$organizations[0]->post_office_box}}, {{$organizations[0]->location_name}}</p>
        <p>Phone: {{$organizations[0]->organization_phone_no}}, Email: {{$organizations[0]->organization_email}}</p>
    </div>
    <hr>
    <p><strong>{{strtoupper(trans($organizations[0]->admin_hierarchy_name))}},<br>DIRECTOR,<br>{{trans($organizations[0]->first_name)}}&nbsp;{{trans($organizations[0]->last_name)}}</strong></p>

    <h3  style="text-decoration: underline !important; text-align: center !important;">RE: REQUEST {{number_format($requestedAmount)}}/= FOR {{strtoupper($projectStageActivities[0]->activity_name)}}.</h3>
    <!-- <p>Being payment for Training 45 ToTs from working areas...</p> -->
    
    <h4>Activity Title: {{ucfirst($projectStageActivities[0]->activity_name)}}</h4>
    <table class="table-container">
        <tr>
            <th>S/N</th>
            <th>Item</th>
            <th>Participant</th>
            <th>Days</th>
            <th>Unit Price</th>
            <th>Amount</th>
        </tr>
        <?php 
            $i= 1; 
            $total = 0;
        ?>
        @foreach($itemNameCost as $itemNameCost)
        <tr>
            <td>{{$i}}</td>
            <td>{{$itemNameCost->item_name}}</td>
            <td>{{$itemNameCost->participant}}</td> 
            <td>{{$itemNameCost->number_day}}</td>
            <td>{{number_format($itemNameCost->item_cost)}}</td>
            <td>{{number_format($itemNameCost->item_cost * $itemNameCost->participant * $itemNameCost->number_day)}}</td>
        </tr>
        <?php 
        
            $i++; 
            $total = $total + $itemNameCost->item_cost * $itemNameCost->participant * $itemNameCost->number_day;
        ?>
        @endforeach
        <tr><td colspan="5"><strong>Total</strong></td><td><strong>{{number_format($total)}} {{$projectStageActivities[0]->unit}}</strong></td></tr>
    </table>
    
    
    Regards,<br>
    <span>
        {{$projectStageActivities[0]->first_name}} {{$projectStageActivities[0]->last_name}}
    </span>
    </br>
    @if($projectStageActivities[0]->signature)      
    <img class="singature-small" src="{{public_path('/uploads/userProfiles/'.$projectStageActivities[0]->signature)}}" alt="signature" style="margin-left:-23%">
    @else
        User has No Signature
    @endif
    <p>
        {{$projectStageActivities[0]->created_at}}
    </p>
    
    <strong style="margin-top:25px !important; text-align: center !important;"><center>APPROVED BY</center></strong>
    <table style="width:100%; border-collapse: collapse; border: 0px solid #eee;">
        <th  style="padding: 6px; border: 0px solid #eee; font-weight: bold;">Title</th>
        <th  style="padding: 6px; border: 0px solid #eee; font-weight: bold;">Full Name & Comment</th>
        <th  style="padding: 6px; border: 0px solid #eee; font-weight: bold;">Signature</th>
        <th  style="padding: 6px; border: 0px solid #eee; font-weight: bold;">Date</th>
        @php
            $previousTitle = null;
        @endphp
        <tr>
            @foreach($activityComment as $index => $activity)
                @if($previousTitle !== $activity->title)
                    @if($previousTitle !== null)
                        </tr><tr>
                    @endif
                    @php 
                        $previousTitle = $activity->title; 
                    @endphp
                    <td style="padding: 6px; border: 0px solid #eee;width: 20%; ">
                        {{$activity->title}}
                    </td>
                    <td style="padding: 6px; border: 0px solid #eee;">
                        <p style="margin: 0; font-size: 14px;">
                            {{$activity->first_name}} {{$activity->last_name}} - {{$activity->activity_comment}}
                        </p>
                    </td>

                    <td style="padding: 6px; border: 0px solid #eee;">
                        @if($activity->signature)
                        
                            <img class="singature-small" src="{{ public_path('/uploads/userProfiles/'.$activity->signature)}}" alt="signature" >
                      
                        @else
                            User has No Signature
                        @endif
                    </td>
                    <td style="padding: 6px; border: 0px solid #eee;">
                        {{$activity->created_at}}
                        <!-- {{ \Carbon\Carbon::parse($activity->created_at)->format('Y-m-d') }} -->
                    </td>
                @endif
            
                @if($index % 2 != 0)
                    </tr><tr>
                @endif
            @endforeach
        </tr>
        @if(sizeof($activityComment) % 2 != 0)
            <td style="border: 0px solid #eee;"></td>
        @endif
    </table>
</body>
</html>
