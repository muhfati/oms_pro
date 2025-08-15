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
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Training</a></li>
                            <li class="breadcrumb-item active">Training Request</li>
                        </ol>
                    </div>
                    <h4 class="page-title" style="color: #005cbf;">Training Request</h4>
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
                            <strong>Training Request :</strong> Training Request Management.
                        </div>
                        <form role="form" enctype="multipart/form-data" method="POST" action="{{route('showTrainingRequest')}}">
                            @csrf
                            @method('post')
                            <div class="card p-2"  style="">
                                <div class="row m-2">
                                    <div class="col-sm-10">
                                        <select  placeholder="Select Project Type" name="status_name" class="form-control select2" data-toggle="select2" data-width="100%" id="projTypeId">
                                            <option value="" selected disabled >Select Training Status</option>
                                                <option value="SUBMITTED">SUBMITTED</option>
                                                <option value="SELECTED">SELECTED</option>
                                        </select>
                                        <div class="error" id="projTypeIdErr" style="color:red;"></div>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="submit" class="btn btn-md btn-blue waves-effect waves-light float-end" id="searchValidateSubmite" >
                                            <i class="fa fa-search"></i> Search Training Request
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
                            <h4 class="header-title mb-4">Manage Training Request</h4>

                            @if($search == 0)
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Training Ttitle</th>
                                            <th>Halll Name</th>
                                            <th>Start Date</th>
                                            <th>Expire Date</th>
                                            <th>Type Name</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($trainings as $training)
                                                @if($check == $training->training_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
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
                                                        <td>
                                                            @if($training->deleted_at == null)
                                                                Active
                                                            @else
                                                                Not Active
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if(!auth()->user()->hasRole('ROLE ADMIN') && (auth()->user()->can('Create Training') || auth()->user()->can('Create Project')))
                                                                <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewTrainingDetailFunction('{{$training->training_id}}')" data-bs-toggle="modal" data-bs-target="#view-payrol-more-details-model" title="All Request">
                                                                    <i class="mdi mdi-eye"></i>
                                                                </button>&nbsp;&nbsp;
                                                            @else
                                                                
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                                <?php $i = $i+1; $check = $training->training_id;?>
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
                                            <th>Training Ttitle</th>
                                            <th>Halll Name</th>
                                            <th>Start Date</th>
                                            <th>Expire Date</th>
                                            <th>Type Name</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($trainings as $training)
                                                @if($check == $training->training_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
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
                                                        <td>
                                                            @if($training->deleted_at == null)
                                                                Active
                                                            @else
                                                                Not Active
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if(!auth()->user()->hasRole('ROLE ADMIN') && (auth()->user()->can('Create Training') || auth()->user()->can('Create Project')))
                                                                <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewTrainingDetailFunction('{{$training->training_id}}')" data-bs-toggle="modal" data-bs-target="#view-payrol-more-details-model" title="View Training Request">
                                                                    <i class="mdi mdi-eye"></i>
                                                                </button>&nbsp;&nbsp;
                                                                <a class="btn btn-primary waves-effect waves-light" href="{{ route('allTrainingByUUid', ['training_id' => $training->uuid]) }}"   style="color:rgb(253, 254, 255)" title="Open Training Request">
                                                                    <i class="fa fa-folder-open" aria-hidden="true"></i>
                                                                </a>
                                                                &nbsp;
                                                                </button>&nbsp;&nbsp;
                                                            @else
                                                                
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                                <?php $i = $i+1; $check = $training->training_id;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="view-payrol-more-details-model" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All Training Request</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindPayrolModatData">
                                 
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
        <script src="{{asset('assets/adminAssets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/js/pages/form-advanced.init.js')}}"></script>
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

            //view salary slip detail data
            function viewTrainingDetailFunction(userId) {
                let _token = $('meta[name="csrf-token"]').attr('content');
                let url = "{{ route('viewTrainingMore', ':id') }}";
                let urls = url.replace(':id', userId);

                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) {
                        if (response.statusCode === 200) {
                            let temp = "";

                            if (response.applicationRequest.length === 0) {
                                $("div#bindPayrolModatData").html("<p>No Application records found.</p>");
                                return;
                            }

                            temp += "<div class='modal-body'>";
                            
                            temp += "<h3 style='text-align: center; text-decoration: underline;'>" + response.trainings[0]['training_name'].toUpperCase()  + "</h3>";
                            temp += "<h4>" + response.trainings[0]['start_date'] + " - " + response.trainings[0]['expire_date'] + "</h4>";
                            temp += "<h5>Training Hall: " + response.trainings[0]['training_hall']+ ".</h5>";
                            temp += "</div>";

                            // Table section
                            temp += "<div class='modal-body'>";
                            temp += "<table class='table' style='border-collapse: collapse; border-spacing: 0; width: 100%;'>";
                            temp += "<thead>";
                            temp += "<tr class='modalTable'>";
                            temp += "<th>Full Name</th>";
                            temp += "<th>Phone Number</th>";
                            temp += "<th>Email</th>";
                            temp += "<th>Training Name</th>";
                            temp += "</tr>";
                            temp += "</thead><tbody>";

                            $.each(response.applicationRequest, function(index, value) {

                                temp += "<tr>";
                                temp += "<td><code>" + value.first_name + " " + value.middle_name + " " + value.last_name + "</code></td>";
                                temp += "<td><code>" + value.phone_no + "</code></td>";
                                temp += "<td><code>" + value.email + "</code></td>";
                                temp += "<td><code>" + value.training_name + "</code></td>";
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
