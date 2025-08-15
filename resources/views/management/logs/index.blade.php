@extends('layouts.admin')
    @section('datatable-css')
        <!-- third party css -->
        <link href="{{asset('assets/adminAssets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets/adminAssets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- third party css end -->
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
                                <li class="breadcrumb-item active">System Audity</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">System Audity</h4>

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
                            <strong>System Audity :</strong>System Audity Management.
                        </div>
                        <form role="form" enctype="multipart/form-data" method="POST" action="{{route('showAudit')}}">
                            @csrf
                            @method('post')
                            <div class="card p-2"  style="">
                                <div class="row m-2">
                                    <div class="col-sm-5">
                                        <div class="mb-3">
                                        <input type="text" onfocus="(this.type='date')" onblur="(this.type='text')" name="start_date" class="form-control" id="startDate" placeholder="Enter Start Date">
                                            <div class="error" id="startDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-5">
                                        <div class="mb-3">
                                        <input type="text" onfocus="(this.type='date')" onblur="(this.type='text')" name="end_date" class="form-control" id="endDate" placeholder="Enter End Date">
                                            <div class="error" id="endDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="submit" class="btn btn-md btn-blue waves-effect waves-light" id="searchValidateSubmite">
                                            <i class="fa fa-search"></i> Search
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
                            <h4 class="header-title mb-4">All Activities</h4>

                            <div class="table-responsive">
                                <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                    <thead>
                                    <tr>
                                        <th>User Name</th>
                                        <th>Full Name</th>
                                        <th>Activity</th>
                                        <th>Affected Model</th>
                                        <th>Date</th>
                                        <!-- <th>Action</th> -->
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $count=0; ?>
                                    @foreach($activity as $activity)
                                        <tr>
                                                <td>{{$activity->email}}</td>
                                                <td>{{$activity->first_name}}&nbsp;{{$activity->middle_name}}&nbsp;{{$activity->last_name}}</td>
                                                <td>
                                                <?php 
                                                    $json=$activity->properties;
                                                    $json=json_decode($json, true);
                                                    foreach ($json as $key => $value) {
                                                    $json=$value;
                                                    }
                                                    $json[]=json_encode($json);
                                                    ?>
                                                    {{ $activity->description}}

                                                </td>
                                                <td>
                                                    {{ $activity->subject }}
                                                </td>
                                                <td>
                                                    {{ $activity->created_at }}
                                                </td>
                                                <!-- <td class="actions d-flex">
                                                    <a href="#">
                                                        <button type="submit" class="btn btn-info btn-rounded waves-light m-b-5" title="more details"  data-toggle="modal" data-target="#moreDetailsModalLager" id="logsDetails" value="{{$activity->id}}">
                                                            <i class="fa fa-eye" aria-hidden="true" ></i>
                                                        </button>
                                                    </a> &nbsp; &nbsp;
                                                </td> -->
                                            </tr>
                                @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- container -->
    @endsection
    @section('datatable-js')
        <!-- third party js -->
        <script src="{{asset('assets/adminAssets/libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js')}}"></script>
        <!-- third party js ends -->
        <!-- Tickets js -->
        <script src="{{asset('assets/adminAssets/js/pages/tickets.js')}}"></script>
        <script>
            document.getElementById("startDate").addEventListener("change", function() {
                let startDate = this.value;
                if (startDate) {
                    let nextDay = new Date(startDate);
                    nextDay.setDate(nextDay.getDate() + 1);
                    let nextDayFormatted = nextDay.toISOString().split('T')[0];

                    let endDateInput = document.getElementById("endDate");
                    endDateInput.min = nextDayFormatted;
                    endDateInput.value = ''; // Reset end date if already selected
                }
            });

            $(document).on('click', '#startDate', function(e){
                printError("startDateErr", "");
            });
            $(document).on('click', '#endDate', function(e){
                printError("endDateErr", "");
            });

            // search validation
            $(document).on('click', '#searchValidateSubmite', function(e){
                e.preventDefault();

                var startDate = document.getElementById("startDate").value;
                var endDate = document.getElementById("endDate").value;

                let flag1 = true;
                let flag2 = true;

                if (startDate == "") {
                    printError("startDateErr", "Please Choose Start Date *");
                    flag1 = false;
                } else {
                    printError("startDateErr", ""); // Clear error if valid
                }

                if (endDate == "") {
                    printError("endDateErr", "Please Choose End Date *");
                    flag2 = false;
                } else {
                    printError("endDateErr", ""); // Clear error if valid
                }

                if (flag1 && flag2) {
                    // Submit the form after successful validation
                    $(this).closest("form").submit();
                }
            });
        </script>
    @endsection
