    <div class="topbar">
        <div class="topbar-menu d-flex align-items-center gap-1">
            <div class="logo-box">
                <a href="index-2.html" class="logo-light">
                </a>
                <a href="index-2.html" class="logo-dark">
                </a>
            </div>
            <button class="button-toggle-menu">
                <i class="mdi mdi-menu"></i>
            </button>
            <h4 class="page-title text-white">Dashboard</h4>
        </div>

        <ul class="topbar-menu d-flex align-items-center">
            <!--Project Activity Notofication dropdown -->
            @if(auth()->user()->can('Approve Project Sub Activity') || auth()->user()->can('Approve Project Activity'))
                <li class="dropdown notification-list">
                    <a class="nav-link dropdown-toggle waves-effect waves-light arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false" title="Activities Notofication">
                        @php
                            $user_id = auth()->user()->id;

                            $userHierarchies = DB::table('user_hierarchies')
                                                ->select('organization_id')
                                                ->where('user_id', $user_id)
                                                ->whereNull('deleted_at')
                                                ->get();

                            if (count($userHierarchies) > 0) {
                                $organizationId = $userHierarchies[0]->organization_id;

                                $totalSubActivity = DB::select("
                                    SELECT COUNT(project_stage_activities.proj_stage_activity_id) as total_sub_activity 
                                    FROM project_stage_activities 
                                    INNER JOIN projects ON projects.project_id = project_stage_activities.project_id
                                    WHERE project_stage_activities.is_activity = false AND project_stage_activities.is_published = true AND project_stage_activities.deleted_at IS NULL
                                    AND project_stage_activities.status NOT IN ('MAIN_ACTIVITY_REPORT_UPLOADED', 'PROJECT_REPORT_UPLOADED', 'ACTIVITY_REPORT_UPLOADED')
                                    AND projects.organization_id = ?
                                ", [$organizationId]);

                                $subActivityNotifications = DB::select("
                                    SELECT project_stage_activities.activity_name, project_stage_activities.uuid, project_stage_activities.created_by,project_stage_activities.proj_stage_activity_id,project_stage_activities.parent_id
                                    FROM project_stage_activities 
                                    INNER JOIN projects ON projects.project_id = project_stage_activities.project_id
                                    WHERE project_stage_activities.is_activity = false AND project_stage_activities.is_published = true AND project_stage_activities.deleted_at IS NULL
                                    AND project_stage_activities.status NOT IN ('MAIN_ACTIVITY_REPORT_UPLOADED', 'PROJECT_REPORT_UPLOADED', 'ACTIVITY_REPORT_UPLOADED')
                                    AND projects.organization_id = ?
                                ", [$organizationId]);
                            } else {
                                $totalSubActivity = [];
                                $subActivityNotifications = [];
                            }
                        @endphp
                       
                        @if(sizeof($totalSubActivity) != 0)
                            <i class="fas fa-bell" style="font-size: 22px; color:rgb(17, 19, 1);{{ $totalSubActivity > 0 ? 'animation: shake 0.8s infinite;' : '' }}"></i>
                            <span class="badge bg-warning rounded-circle noti-icon-badge">{{$totalSubActivity[0]->total_sub_activity}}</span>
                            
                        @else
                            <i class="fas fa-bell" style="font-size: 22px; color:rgb(17, 19, 1);"></i>
                            <span class="badge bg-warning rounded-circle noti-icon-badge">0</span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated dropdown-lg py-0">
                        <div class="p-2 border-top-0 border-start-0 border-end-0 border-dashed border">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h6 class="m-0 font-16 fw-semibold">Activities Notofication</h6>
                                </div>
                            </div>
                        </div>

                        <div class="px-1" style="max-height: 300px;" data-simplebar>
                            <h5 class="text-muted font-13 fw-normal mt-2"> </h5>
                            @foreach($subActivityNotifications as $warrantNotification)
                                <a href="javascript:void(0);" class="dropdown-item p-0 notify-item card unread-noti shadow-none mb-1" onclick="viewActivityDetailFunction('{{$warrantNotification->parent_id}}/All')" data-bs-toggle="modal" data-bs-target="#view-activity-model" title="View Request">
                                    <div class="card-body">
                                        <span class="float-end noti-close-btn text-muted"><i class="mdi mdi-close"></i></span>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                            <div class="notify-icon bg-warning" title="Warrant expiring soon">
                                                <i class="mdi mdi-alert"></i>
                                            </div>
                                            </div>
                                            <div class="flex-grow-1 text-truncate ms-2">
                                                <h5 class="noti-item-title fw-semibold font-14" title="{{$warrantNotification->activity_name}} ">{{$warrantNotification->activity_name}} 
                                                <small class="fw-normal text-muted ms-1"></small></h5>
                                                <small class="noti-item-subtitle text-muted">Activity ID: {{$warrantNotification->uuid}}</small>
                                            
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <a href="javascript:void(0);" class="dropdown-item text-center text-primary notify-item border-top border-light py-2">
                            View All
                        </a>
                    </div>
                </li>
            @endif
            
            <!--Asset Warrant Notofication dropdown -->
            @if(auth()->user()->can('Delete Asset') || auth()->user()->can('Approve Project Sub Activity'))
                <li class="dropdown notification-list">
                    <a class="nav-link dropdown-toggle waves-effect waves-light arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false" title="Warrant Notofication">
                        @php
                            $user_id = auth()->user()->id;

                            $userHierarchies = DB::table('user_hierarchies')
                                ->select('organization_id')
                                ->where('user_id', $user_id)
                                ->whereNull('deleted_at')
                                ->get();

                            if (count($userHierarchies) > 0) {
                                $organizationId = $userHierarchies[0]->organization_id;

                                $totalwarrant = DB::select("
                                    SELECT COUNT(asset_registration_id) as total_warrant 
                                    FROM asset_registrations 
                                    WHERE warrant_end_date - CURRENT_DATE BETWEEN 0 AND 30 AND deleted_at IS NULL
                                    AND organization_id = ?
                                ", [$organizationId]);

                                $warrantNotifications = DB::select("
                                    SELECT registration_number, asset_registration_id, warrant_end_date 
                                    FROM asset_registrations 
                                    WHERE warrant_end_date - CURRENT_DATE BETWEEN 0 AND 30 AND deleted_at IS NULL
                                    AND organization_id = ?
                                ", [$organizationId]);
                            } else {
                                $totalwarrant = [];
                                $warrantNotifications = [];
                            }
                        @endphp
                        
                        @if(sizeof($totalwarrant) != 0)
                            <i class="fas fa-bell font-22 text-warning" style="{{ $totalwarrant > 0 ? 'animation: shake 0.8s infinite;' : '' }}"></i>
                            <span class="badge bg-danger rounded-circle noti-icon-badge">{{$totalwarrant[0]->total_warrant}}</span>
                            
                        @else
                            <i class="fas fa-bell font-22 text-warning"></i>
                            <span class="badge bg-danger rounded-circle noti-icon-badge">0</span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated dropdown-lg py-0">
                        <div class="p-2 border-top-0 border-start-0 border-end-0 border-dashed border">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h6 class="m-0 font-16 fw-semibold">Warrant Notofication</h6>
                                </div>
                                <!-- <div class="col-auto">
                                    <a href="javascript: void(0);" class="text-dark text-decoration-underline">
                                        <small>Clear All</small>
                                    </a>
                                </div> -->
                            </div>
                        </div>

                        <div class="px-1" style="max-height: 300px;" data-simplebar>
                            <h5 class="text-muted font-13 fw-normal mt-2"> </h5>
                            @foreach($warrantNotifications as $warrantNotification)
                                <a href="javascript:void(0);" class="dropdown-item p-0 notify-item card unread-noti shadow-none mb-1" onclick="viewAssetDetailFunction('{{$warrantNotification->asset_registration_id}}')" data-bs-toggle="modal" data-bs-target="#view-asset-more-modal" >
                                    <div class="card-body">
                                        <span class="float-end noti-close-btn text-muted"><i class="mdi mdi-close"></i></span>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                            <div class="notify-icon bg-warning" title="Warrant expiring soon">
                                                <i class="mdi mdi-alert"></i>
                                            </div>
                                            </div>
                                            <div class="flex-grow-1 text-truncate ms-2">
                                                <h5 class="noti-item-title fw-semibold font-14" title="{{$warrantNotification->registration_number}} ">{{$warrantNotification->registration_number}} 
                                                <small class="fw-normal text-muted ms-1"></small></h5>
                                                <small class="noti-item-subtitle text-muted">Expire Date: {{$warrantNotification->warrant_end_date}}</small>
                                            
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <a href="javascript:void(0);" class="dropdown-item text-center text-primary notify-item border-top border-light py-2">
                            View All
                        </a>
                    </div>
                </li>
            @endif
            <!-- Staff Contract Notofication dropdown -->
            @if(auth()->user()->can('Delete User') || auth()->user()->can('Director'))
                <li class="dropdown notification-list">
                    <a class="nav-link dropdown-toggle waves-effect waves-light arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false" title="Staff Contract Notofication">
                        @php

                            $user_id = auth()->user()->id;

                            $userHierarchies = DB::table('user_hierarchies')
                                ->select('organization_id')
                                ->where('user_id', $user_id)
                                ->whereNull('deleted_at')
                                ->get();
                                
                            if (count($userHierarchies) > 0) {
                                $organizationId = $userHierarchies[0]->organization_id;

                                $totalContractEnd = DB::select("
                                    SELECT COUNT(user_hierarche_id) AS total_contract_end 
                                    FROM user_hierarchies 
                                    WHERE (contract_end_date <= CURRENT_DATE OR contract_end_date - CURRENT_DATE BETWEEN 0 AND 30) 
                                    AND deleted_at IS NULL 
                                    AND organization_id = ?
                                ", [$organizationId]);

                                $contractEndNotifications = DB::select("
                                    SELECT users.id, users.first_name, users.last_name, staffs.payroll_no, user_hierarchies.user_id, user_hierarchies.contract_end_date 
                                    FROM user_hierarchies INNER JOIN staffs ON staffs.user_id = user_hierarchies.user_id INNER JOIN users ON users.id = staffs.user_id
                                    WHERE (contract_end_date <= CURRENT_DATE OR contract_end_date - CURRENT_DATE BETWEEN 0 AND 30) AND user_hierarchies.deleted_at IS NULL
                                    AND user_hierarchies.organization_id = ?
                                ", [$organizationId]);
                            } else {
                                
                                $totalContractEnd = [];
                                $contractEndNotifications = [];
                            }
                        @endphp

                        @if(sizeof($contractEndNotifications) != 0)
                            <i class="fas fa-bell font-22 text-danger" style="{{ $totalContractEnd > 0 ? 'animation: shake 0.8s infinite;' : '' }}"></i>
                            <span class="badge bg-warning rounded-circle noti-icon-badge">{{$totalContractEnd[0]->total_contract_end}}</span>
                            
                        @else
                            <i class="fas fa-bell font-22 text-danger"></i>
                            <span class="badge bg-warning rounded-circle noti-icon-badge">0</span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated dropdown-lg py-0">
                        <div class="p-2 border-top-0 border-start-0 border-end-0 border-dashed border">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h6 class="m-0 font-16 fw-semibold">Staff Contract Notification</h6>
                                </div>
                                <!-- <div class="col-auto">
                                    <a href="javascript: void(0);" class="text-dark text-decoration-underline">
                                        <small>Clear All</small>
                                    </a>
                                </div> -->
                            </div>
                        </div>

                        <div class="px-1" style="max-height: 300px;" data-simplebar>

                            <h5 class="text-muted font-13 fw-normal mt-2"> </h5>

                            @foreach($contractEndNotifications as $contractEndNotification)
                                <a href="javascript:void(0);" class="dropdown-item p-0 notify-item card unread-noti shadow-none mb-1" onclick="viewUserDetailFunction('{{$contractEndNotification->id}}')" data-bs-toggle="modal" data-bs-target="#view-staff-more-details-model">
                                    <div class="card-body">
                                        <span class="float-end noti-close-btn text-muted"><i class="mdi mdi-close"></i></span>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                            <div class="notify-icon bg-warning" title="Warrant expiring soon">
                                                <i class="mdi mdi-alert"></i>
                                            </div>
                                            </div>
                                            <div class="flex-grow-1 text-truncate ms-2">
                                                <h5 class="noti-item-title fw-semibold font-14" title="{{$contractEndNotification->first_name}} {{$contractEndNotification->last_name}} - {{$contractEndNotification->payroll_no}}  ">{{$contractEndNotification->first_name}} {{$contractEndNotification->last_name}} - {{$contractEndNotification->payroll_no}}  
                                                <small class="fw-normal text-muted ms-1"></small></h5>
                                                <small class="noti-item-subtitle text-muted">Contract End Date: {{$contractEndNotification->contract_end_date}}</small>
                                            
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <a href="javascript:void(0);" class="dropdown-item text-center text-primary notify-item border-top border-light py-2">
                            View All
                        </a>
                    </div>
                </li>
            @endif
            <li class="dropdown">
                <a class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    {{-- @if($profile[0]->upload_file) --}}
                    {{-- $pr = {{ auth()->user()->upload_file }}; --}}
                    {{-- <img alt="User Pic" src="{{asset('uploads/userProfiles/'.$profile[0]->upload_file)}}" class="rounded-circle" width="50%">  --}}
                    {{-- @else --}}
                        {{-- <img alt="User Pic" src="{{asset('assets/img/user.png')}}" class="img-circle img-responsive" width="50%">  --}}
                    {{-- @endif --}}
                    {{-- In top.blade.php or any other Blade file --}}
                    <img alt="User Pic"
                        src="{{ auth()->user()->profile_image_url }}"
                        class="rounded-circle" width="50%" style="margin-right: 4px">
                    
                    {{auth()->user()->first_name}} &nbsp; {{auth()->user()->middle_name}} &nbsp; {{auth()->user()->last_name}}<i class="mdi mdi-chevron-down"></i>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
                    <!-- item-->
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">Welcome !</h6>
                    </div>

                    <!-- item-->
                    <a href="{{route('profile')}}" class="dropdown-item notify-item">
                        <i class="fa fa-user"></i>
                        <span>My Account</span>
                    </a>
{{-- 
                    <div class="dropdown-divider"></div>

                    <!-- item-->
                    <a href="javascript:void(0)" class="dropdown-item notify-item" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                        <span>{{ __('Logout') }}</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form> --}}
                </div>
            </li>

            <!-- Right Bar offcanvas button (Theme Customization Panel) -->
            <!-- <li>
                <a class="nav-link waves-effect waves-light" data-bs-toggle="offcanvas" href="#theme-settings-offcanvas">
                    <i class="fa fa-cog font-22"></i>
                </a>
            </li> -->
        </ul>
    </div>
