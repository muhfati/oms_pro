        <!-- Brand Logo -->
        <div class="logo-box">
            <!-- Brand Logo Light -->
            <a href="{{route('home')}}" class="logo-light">
                <img src="{{asset('assets/adminAssets/img/logo.png')}}" alt="" width="50"/>
            </a>
            <!-- Brand Logo Dark -->
            <a href="{{route('home')}}" class="logo-dark">
                <img src="{{asset('assets/adminAssets/img/logo.png')}}" alt="" width="50" style="margin-top:18% !important;"/>
            </a>
        </div>
        <div class="block p-2 text-center">
           <b>{{ Auth::user()->getRoleNames()->first() ?? 'No Role' }} </b>
        </div>
        <!-- menu-left -->
        <div class="scrollbar">
            <!-- User box -->
            <!--- Menu -->
            <ul class="menu">
                <li class="menu-item active">
                    <a href="{{route('home')}}" class="menu-link">
                        <span class="menu-icon"><i data-feather="airplay"></i></span>
                        <span class="menu-text"> Dashboards </span>
                    </a>
                </li>

                @if(auth()->user()->can('View Logs') || auth()->user()->can('Director'))
                    <li class="menu-item">
                        <a href="{{route('audit')}}" class="menu-link">
                            <span class="menu-icon"><i class="fa fa-history" aria-hidden="true"></i></span>
                            <span class="menu-text"> System Audit </span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->can('Setup Module') || auth()->user()->can('User Module') || auth()->user()->hasRole('ROLE ADMIN'))
                    <li class="menu-item">
                        <a href="#menuSystemConfiguration" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="tool"></i></span> {{-- You can choose an appropriate icon here --}}
                            <span class="menu-text">System Configuration</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuSystemConfiguration">
                            <ul class="sub-menu">
                                @if(auth()->user()->can('Setup Module'))
                                    <li class="menu-item">
                                        <a href="#menuSetting" data-bs-toggle="collapse" class="menu-link">
                                            <span class="menu-icon"><i data-feather="settings"></i></span>
                                            <span class="menu-text">Manage Setup </span>
                                            <span class="menu-arrow"></span>
                                        </a>
                                        <div class="collapse" id="menuSetting">
                                            <ul class="sub-menu">
                                                @if(auth()->user()->hasRole('ROLE ADMIN'))
                                                    <li class="menu-item">
                                                        <a href="{{route('location')}}" class="menu-link">
                                                            <span class="menu-text">Location</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('assetType')}}" class="menu-link">
                                                            <span class="menu-text">Asset Type</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('leavePath')}}" class="menu-link">
                                                            <span class="menu-text">Leave Path</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('advanceSalaryPath')}}" class="menu-link">
                                                            <span class="menu-text">Advance Salary Path</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('bank')}}" class="menu-link">
                                                            <span class="menu-text">Bank</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('relation')}}" class="menu-link">
                                                            <span class="menu-text">Relationship</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('uploadType')}}" class="menu-link">
                                                            <span class="menu-text">Upload Type</span>
                                                        </a>
                                                    </li>
                                                
                                                    <li class="menu-item">
                                                        <a href="{{route('projectType')}}" class="menu-link">
                                                            <span class="menu-text">Project Type</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('stage')}}" class="menu-link">
                                                            <span class="menu-text">Project Stage</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('fundSourceType')}}" class="menu-link">
                                                            <span class="menu-text">Fund Source Type</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('depreciationType')}}" class="menu-link">
                                                            <span class="menu-text">Depreciation Method</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('leaveType')}}" class="menu-link">
                                                            <span class="menu-text">Leave Type</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('paymentType')}}" class="menu-link">
                                                            <span class="menu-text">Payment Type</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('educationLevel')}}" class="menu-link">
                                                            <span class="menu-text">Education Level</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('socialServiceFund')}}" class="menu-link">
                                                            <span class="menu-text">Social Service Fund</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('healthServiceFund')}}" class="menu-link">
                                                            <span class="menu-text">Health Service Fund</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('taxDeduction')}}" class="menu-link">
                                                            <span class="menu-text">Tax & Deduction</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('salaryScale')}}" class="menu-link">
                                                            <span class="menu-text">Salary Scale</span>
                                                        </a>
                                                    </li>
                                                @elseif(auth()->user()->can('Setup Module'))
                                                    <li class="menu-item">
                                                        <a href="{{route('location')}}" class="menu-link">
                                                            <span class="menu-text">Location</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('educationLevel')}}" class="menu-link">
                                                            <span class="menu-text">Education Level</span>
                                                        </a>
                                                    </li>
                                                    @if((auth()->user()->can('Project Module') || auth()->user()->can('Asset Module') || auth()->user()->can('HR Module')) && auth()->user()->can('Setup Module'))
                                                        <li class="menu-item">
                                                            <a href="{{route('paymentType')}}" class="menu-link">
                                                                <span class="menu-text">Payment Type</span>
                                                            </a>
                                                        </li>
                                                    @endif

                                                    <li class="menu-item">
                                                        <a href="{{route('fundSourceType')}}" class="menu-link">
                                                            <span class="menu-text">Fund Source Type</span>
                                                        </a>
                                                    </li>

                                                    <li class="menu-item">
                                                        <a href="{{route('fundSource')}}" class="menu-link">
                                                            <span class="menu-text">Fund Source</span>
                                                        </a>
                                                    </li>

                                                    @if((auth()->user()->can('Project Module') ||auth()->user()->can('Asset Module')) && auth()->user()->can('Setup Module'))
                                                        <li class="menu-item">
                                                            <a href="{{route('vendor')}}" class="menu-link">
                                                                <span class="menu-text">Vendor</span>
                                                            </a>
                                                        </li>
                                                    @endif

                                                    @if(auth()->user()->can('HR Module') && auth()->user()->can('Create Salary Slip'))
                                                        <li class="menu-item">
                                                            <a href="{{route('advanceSalaryPath')}}" class="menu-link">
                                                                <span class="menu-text">Advance Salary Path</span>
                                                            </a>
                                                        </li>

                                                        <li class="menu-item">
                                                            <a href="{{route('leavePath')}}" class="menu-link">
                                                                <span class="menu-text">Leave Path</span>
                                                            </a>
                                                        </li>
                                                    @endif

                                                    <li class="menu-item">
                                                        <a href="{{route('bank')}}" class="menu-link">
                                                            <span class="menu-text">Bank</span>
                                                        </a>
                                                    </li>

                                                    <li class="menu-item">
                                                        <a href="{{route('socialServiceFund')}}" class="menu-link">
                                                            <span class="menu-text">Social Service Fund</span>
                                                        </a>
                                                    </li>

                                                    <li class="menu-item">
                                                        <a href="{{route('healthServiceFund')}}" class="menu-link">
                                                            <span class="menu-text">Health Service Fund</span>
                                                        </a>
                                                    </li>
                                                    
                                                    @can('Create Condition')
                                                        <li class="menu-item">
                                                            <a href="{{route('condition')}}" class="menu-link">
                                                                <span class="menu-text">Condition</span>
                                                            </a>
                                                        </li>

                                                        <li class="menu-item">
                                                            <a href="{{route('transferType')}}" class="menu-link">
                                                                <span class="menu-text">Transfer Type</span>
                                                            </a>
                                                        </li>
                                                    @endcan

                                                    @can('Create Project Type')
                                                        <li class="menu-item">
                                                            <a href="{{route('projectType')}}" class="menu-link">
                                                                <span class="menu-text">Project Type</span>
                                                            </a>
                                                        </li>

                                                        <li class="menu-item">
                                                            <a href="{{route('stage')}}" class="menu-link">
                                                                <span class="menu-text">Project Stage</span>
                                                            </a>
                                                        </li>

                                                        <li class="menu-item">
                                                            <a href="{{route('activityItem')}}" class="menu-link">
                                                                <span class="menu-text">Item</span>
                                                            </a>
                                                        </li>
                                                    @endcan

                                                    @can('Create Salary Scale')
                                                        <li class="menu-item">
                                                            <a href="{{route('program')}}" class="menu-link">
                                                                <span class="menu-text">Programs</span>
                                                            </a>
                                                        </li>

                                                        <li class="menu-item">
                                                            <a href="{{route('overTimeCondition')}}" class="menu-link">
                                                                <span class="menu-text">Over Time Condition</span>
                                                            </a>
                                                        </li>

                                                        <li class="menu-item">
                                                            <a href="{{route('leaveType')}}" class="menu-link">
                                                                <span class="menu-text">Leave Type</span>
                                                            </a>
                                                        </li>

                                                        <li class="menu-item">
                                                            <a href="{{route('taxDeduction')}}" class="menu-link">
                                                                <span class="menu-text">Tax & Deduction</span>
                                                            </a>
                                                        </li>

                                                        <li class="menu-item">
                                                            <a href="{{route('salaryScale')}}" class="menu-link">
                                                                <span class="menu-text">Salary Scale</span>
                                                            </a>
                                                        </li>
                                                    @endcan

                                                    @can('Create Role')
                                                        <li class="menu-item">
                                                            <a href="{{route('roles')}}" class="menu-link">
                                                                <span class="menu-text">Role</span>
                                                            </a>
                                                        </li>
                                                    @endcan

                                                    @can('View Permission')
                                                        <li class="menu-item">
                                                            <a href="{{route('permission')}}"  class="menu-link">
                                                                <span class="menu-text">Permission</span>
                                                            </a>
                                                        </li>
                                                    @endcan

                                                @endif
                                            </ul>
                                        </div>
                                    </li>
                                @endif

                                @can('User Module')
                                    @if(auth()->user()->hasRole('ROLE ADMIN'))
                                        <li class="menu-item">
                                            <a href="#organization" data-bs-toggle="collapse" class="menu-link">
                                                <span class="menu-icon"><i data-feather="home"></i></span>
                                                <span class="menu-text">Manage Organization</span>
                                                <span class="menu-arrow"></span>
                                            </a>
                                            <div class="collapse" id="organization">
                                                <ul class="sub-menu">
                                                    <li class="menu-item">
                                                        <a href="{{route('organization')}}" class="menu-link">
                                                            <span class="menu-text">Organization</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="{{route('adminHierarchy')}}" class="menu-link">
                                                            <span class="menu-text">Admin Hierarchy</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    @endif
                                    
                                    @if(auth()->user()->hasRole('ROLE ADMIN'))
                                        <li class="menu-item">
                                            <a href="#menuLayouts" data-bs-toggle="collapse" class="menu-link">
                                                <span class="menu-icon"><i data-feather="users"></i></span>
                                                <span class="menu-text">Manage User</span>
                                                <span class="menu-arrow"></span>
                                            </a>
                                            <div class="collapse" id="menuLayouts">
                                                <ul class="sub-menu">
                                                    @can('View Role')
                                                        <li class="menu-item">
                                                            <a href="{{route('roles')}}"  class="menu-link">
                                                                <span class="menu-text">Roles</span>
                                                            </a>
                                                        </li>
                                                    @endcan
                                                    <li class="menu-item">
                                                        <a href="{{route('account')}}"  class="menu-link">
                                                            <span class="menu-text">Users</span>
                                                        </a>
                                                    </li>
                                                    
                                                    @can('View Permission')
                                                        <li class="menu-item">
                                                            <a href="{{route('permission')}}"  class="menu-link">
                                                                <span class="menu-text">Permissions</span>
                                                            </a>
                                                        </li>
                                                    @endcan
                                                </ul>
                                            </div>
                                        </li>
                                    @endif
                                @endcan
                            </ul>
                        </div>
                    </li>
                @endif

                @if(auth()->user()->hasRole('ROLE ADMIN'))
                    {{-- Products menu new Added --}}
                    <li class="menu-item">
                        <a href="#menuProducts" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="box"></i></span>
                            <span class="menu-text">Products</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuProducts">
                            <ul class="sub-menu">

                                <li class="menu-item">
                                    <a href="#" class="menu-link">
                                        <span class="menu-text">All Services</span>
                                    </a>
                                </li>

                                <li class="menu-item">
                                    <a href="#menuSingleService" data-bs-toggle="collapse" class="menu-link">
                                        <span class="menu-text">Single Service</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="menuSingleService">
                                        <ul class="sub-menu">
                                            <li class="menu-item">
                                                <a href="#" class="menu-link">
                                                    <span class="menu-text">HR</span>
                                                </a>
                                            </li>
                                            <li class="menu-item">
                                                <a href="#" class="menu-link">
                                                    <span class="menu-text">Assets</span>
                                                </a>
                                            </li>
                                            <li class="menu-item">
                                                <a href="#" class="menu-link">
                                                    <span class="menu-text">Organization + Project</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>

                                <li class="menu-item">
                                    <a href="#menuDoubleService" data-bs-toggle="collapse" class="menu-link">
                                        <span class="menu-text">Double Service</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="menuDoubleService">
                                        <ul class="sub-menu">
                                            <li class="menu-item">
                                                <a href="#" class="menu-link">
                                                    <span class="menu-text">Assets + Project</span>
                                                </a>
                                            </li>
                                            <li class="menu-item">
                                                <a href="#" class="menu-link">
                                                    <span class="menu-text">Project + HR</span>
                                                </a>
                                            </li>
                                            <li class="menu-item">
                                                <a href="#" class="menu-link">
                                                    <span class="menu-text">HR + Assets</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </li>

                    {{-- Orders menu new Added --}}
                    <li class="menu-item">
                        <a href="#menuOrders" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="shopping-cart"></i></span> {{-- Icon for Orders --}}
                            <span class="menu-text">Orders</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuOrders">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="#" class="menu-link">
                                        <span class="menu-text">Active</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="#" class="menu-link">
                                        <span class="menu-text">Expired</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="#" class="menu-link">
                                        <span class="menu-text">Near Expired</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="#" class="menu-link">
                                        <span class="menu-text">Blocked</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    
                    {{-- Clients menu new added --}}
                    <li class="menu-item">
                        <a href="#menuClients" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span> {{-- Icon for Clients --}}
                            <span class="menu-text">Clients</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuClients">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="#" class="menu-link">
                                        <span class="menu-text">Active</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="#" class="menu-link">
                                        <span class="menu-text">Expired</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="#" class="menu-link">
                                        <span class="menu-text">Near Expired</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="#" class="menu-link">
                                        <span class="menu-text">Blocked</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    {{-- Messages menu new addeed --}}
                    <li class="menu-item">
                        <a href="#menuMessages" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="message-square"></i></span> {{-- Icon for Messages --}}
                            <span class="menu-text">Messages</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuMessages">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="#" class="menu-link">
                                        <span class="menu-text">System Messages</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="#" class="menu-link">
                                        <span class="menu-text">Client Messages</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="menu-item active">
                        <a href="#" class="menu-link">
                            <span class="menu-icon"><i data-feather="send"></i></span>
                            <span class="menu-text">Support Tickets </span>
                        </a>
                    </li>
                @endif

                @if(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Project Module') && auth()->user()->can('HR Module') && auth()->user()->can('Asset Module'))
                    
                    <li class="menu-item">
                        <a href="#organization" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="home"></i></span>
                            <span class="menu-text">Manage Organization</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="organization">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{route('organization')}}" class="menu-link">
                                        <span class="menu-text">Organization</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('adminHierarchy')}}" class="menu-link">
                                        <span class="menu-text">Admin Hierarchy</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <!-- <li class="menu-item">
                        <a href="{{route('projects')}}" class="menu-link">
                            <span class="menu-icon">
                                <i class="fa fa-file-alt" aria-hidden="true"></i>
                                <i class="fa fa-tasks" aria-hidden="true"></i>
                                <span class="menu-icon"><i data-feather="grid"></i></span>
                            </span>
                            <span class="menu-text">Manage Project </span>
                        </a>
                    </li> -->
                    @if(!auth()->user()->can('HR Officer') || auth()->user()->can('Project Manager') || auth()->user()->can('View Project'))
                        <li class="menu-item">
                            <a href="#menuLayoutsProj" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="grid"></i></span>
                                <span class="menu-text">Manage Project</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsProj">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('projects')}}"  class="menu-link">
                                            <span class="menu-text">Projects Management</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('projectReport')}}"  class="menu-link">
                                            <span class="menu-text">Project Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    @if(auth()->user()->can('Director') || auth()->user()->can('Project Manager'))
                        <li class="menu-item">
                            <a href="#menuLayoutsTrain" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="file-text"></i></span>
                                <span class="menu-text">Manage Training</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsTrain">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('training')}}"  class="menu-link">
                                            <span class="menu-text">Training Announcement</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('trainingRequest')}}"  class="menu-link">
                                            <span class="menu-text">Training Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    <li class="menu-item">
                        <a href="#menuLayoutsHr" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Manage Staff</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuLayoutsHr">
                            <ul class="sub-menu">
                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') || auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="{{route('account')}}"  class="menu-link">
                                            <span class="menu-text">Employee & Volunteer</span>
                                        </a>
                                    </li>

                                    <li class="menu-item">
                                        <a href="{{route('payroll')}}"  class="menu-link">
                                            <span class="menu-text">Payroll Management</span>
                                        </a>
                                    </li>
                                @endif
                                <li class="menu-item">
                                    <a href="{{route('getLeaveRequest')}}"  class="menu-link">
                                        <span class="menu-text">Leave Management</span>
                                    </a>
                                </li>
                                @if(auth()->user()->can('Director') || auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="#"  class="menu-link">
                                            <span class="menu-text">Attendance Management</span>
                                        </a>
                                    </li>
                                @endif
                                <li class="menu-item">
                                    <a href="{{route('advanceSalaryRequest')}}"  class="menu-link">
                                        <span class="menu-text">Advance Salary Request</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('secretariat')}}"  class="menu-link">
                                        <span class="menu-text">Secretariat Document</span>
                                    </a>
                                </li>

                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') ||  auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="{{route('hrReport')}}"  class="menu-link">
                                            <span class="menu-text">Human Resource Report</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </li>

                    <li class="menu-item">
                        <a href="#menuLayoutsRecr" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Manage Recruitment</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuLayoutsRecr">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{route('advertisement')}}"  class="menu-link">
                                        <span class="menu-text">Advertisement Manag..</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('applicationRequest')}}"  class="menu-link">
                                        <span class="menu-text">Application Request</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="menu-item">
                        <a href="#asset" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="tool"></i></span>
                            <span class="menu-text">Manage Asset</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="asset">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{route('assetBrand')}}" class="menu-link">
                                        <span class="menu-text">Asset Brand</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('asset')}}" class="menu-link">
                                        <span class="menu-text">Registed Asset</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('assetReport')}}" class="menu-link">
                                        <span class="menu-text">Asset Report</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="menu-item">
                        <a href="#menuMembership" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Membership</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuMembership">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="#" class="menu-link">
                                        <span class="menu-text">Info</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    
                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Project Module') && auth()->user()->can('HR Module'))
                    <li class="menu-item">
                        <a href="#organization" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="home"></i></span>
                            <span class="menu-text">Manage Organization</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="organization">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{route('organization')}}" class="menu-link">
                                        <span class="menu-text">Organization</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('adminHierarchy')}}" class="menu-link">
                                        <span class="menu-text">Admin Hierarchy</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @if(!auth()->user()->can('HR Officer') || auth()->user()->can('Project Manager') || auth()->user()->can('View Project'))
                        <li class="menu-item">
                            <a href="#menuLayoutsRecr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="grid"></i></span>
                                <span class="menu-text">Manage Project</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecr">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('projects')}}"  class="menu-link">
                                            <span class="menu-text">Projects Management</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('projectReport')}}"  class="menu-link">
                                            <span class="menu-text">Project Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    @if(auth()->user()->can('Director') || auth()->user()->can('Project Manager'))
                        <li class="menu-item">
                            <a href="#menuLayoutsTrain" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="file-text"></i></span>
                                <span class="menu-text">Manage Training</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsTrain">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('training')}}"  class="menu-link">
                                            <span class="menu-text">Training Announcement</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('trainingRequest')}}"  class="menu-link">
                                            <span class="menu-text">Training Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    <li class="menu-item">
                        <a href="#menuLayoutsHr" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Manage Staff</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuLayoutsHr">
                            <ul class="sub-menu">
                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') || auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="{{route('account')}}"  class="menu-link">
                                            <span class="menu-text">Employee & Volunteer</span>
                                        </a>
                                    </li>

                                    <li class="menu-item">
                                        <a href="{{route('payroll')}}"  class="menu-link">
                                            <span class="menu-text">Payroll Management</span>
                                        </a>
                                    </li>
                                @endif
                                <li class="menu-item">
                                    <a href="{{route('getLeaveRequest')}}"  class="menu-link">
                                        <span class="menu-text">Leave Management</span>
                                    </a>
                                </li>
                                @if(auth()->user()->can('Director') || auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="#"  class="menu-link">
                                            <span class="menu-text">Attendance Management</span>
                                        </a>
                                    </li>
                                @endif
                                <li class="menu-item">
                                    <a href="{{route('advanceSalaryRequest')}}"  class="menu-link">
                                        <span class="menu-text">Advance Salary Request</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('secretariat')}}"  class="menu-link">
                                        <span class="menu-text">Secretariat Document</span>
                                    </a>
                                </li>
                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') ||  auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="{{route('hrReport')}}"  class="menu-link">
                                            <span class="menu-text">Human Resource Report</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </li>

                    <li class="menu-item">
                        <a href="#menuLayoutsRecr" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Manage  Recruitment</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuLayoutsRecr">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{route('advertisement')}}"  class="menu-link">
                                        <span class="menu-text">Advertisement Manag..</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('applicationRequest')}}"  class="menu-link">
                                        <span class="menu-text">Application Request</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Project Module') && auth()->user()->can('Asset Module'))
                    <li class="menu-item">
                        <a href="#organization" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="home"></i></span>
                            <span class="menu-text">Manage Organization</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="organization">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{route('organization')}}" class="menu-link">
                                        <span class="menu-text">Organization</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('adminHierarchy')}}" class="menu-link">
                                        <span class="menu-text">Admin Hierarchy</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @if(!auth()->user()->can('HR Officer') || auth()->user()->can('Project Manager') || auth()->user()->can('View Project'))
                        <li class="menu-item">
                            <a href="#menuLayoutsRecr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="grid"></i></span>
                                <span class="menu-text">Manage Project</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecr">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('projects')}}"  class="menu-link">
                                            <span class="menu-text">Projects Management</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('projectReport')}}"  class="menu-link">
                                            <span class="menu-text">Project Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    @if(auth()->user()->can('Director') || auth()->user()->can('Project Manager'))
                        <li class="menu-item">
                            <a href="#menuLayoutsTrain" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="file-text"></i></span>
                                <span class="menu-text">Manage Training</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsTrain">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('training')}}"  class="menu-link">
                                            <span class="menu-text">Training Announcement</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('trainingRequest')}}"  class="menu-link">
                                            <span class="menu-text">Training Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    <li class="menu-item">
                        <a href="#asset" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="tool"></i></span>
                            <span class="menu-text">Manage Asset</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="asset">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{route('assetBrand')}}" class="menu-link">
                                        <span class="menu-text">Asset Brand</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('asset')}}" class="menu-link">
                                        <span class="menu-text">Registed Asset</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('assetReport')}}" class="menu-link">
                                        <span class="menu-text">Asset Report</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="menu-item">
                        <a href="#menuLayoutsHr" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Manage Staff</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuLayoutsHr">
                            <ul class="sub-menu">
                                @if(auth()->user()->can('Create User'))
                                <li class="menu-item">
                                    <a href="{{route('account')}}"  class="menu-link">
                                        <span class="menu-text">Employee & Volunteer</span>
                                    </a>
                                </li>
                                @endif
                                <li class="menu-item">
                                    <a href="{{route('secretariat')}}"  class="menu-link">
                                        <span class="menu-text">Secretariat Document</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('HR Module') && auth()->user()->can('Asset Module'))
                    <li class="menu-item">
                        <a href="#organization" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="home"></i></span>
                            <span class="menu-text">Manage Organization</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="organization">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{route('organization')}}" class="menu-link">
                                        <span class="menu-text">Organization</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('adminHierarchy')}}" class="menu-link">
                                        <span class="menu-text">Admin Hierarchy</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @if(auth()->user()->can('HR and Asset Service -Admin'))
                        <li class="menu-item">
                            <a href="#menuLayoutsHr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Manage Staff</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsHr">
                                <ul class="sub-menu">
                                    @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') || auth()->user()->can('HR Officer'))
                                        <li class="menu-item">
                                            <a href="{{route('account')}}"  class="menu-link">
                                                <span class="menu-text">Employee & Volunteer</span>
                                            </a>
                                        </li>

                                        <li class="menu-item">
                                            <a href="{{route('payroll')}}"  class="menu-link">
                                                <span class="menu-text">Payroll Management</span>
                                            </a>
                                        </li>
                                    @endif
                                    <li class="menu-item">
                                        <a href="{{route('getLeaveRequest')}}"  class="menu-link">
                                            <span class="menu-text">Leave Management</span>
                                        </a>
                                    </li>
                                    @if(auth()->user()->can('Director') || auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="#"  class="menu-link">
                                            <span class="menu-text">Attendance Management</span>
                                        </a>
                                    </li>
                                    @endif
                                    <li class="menu-item">
                                        <a href="{{route('advanceSalaryRequest')}}"  class="menu-link">
                                            <span class="menu-text">Advance Salary Request</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('secretariat')}}"  class="menu-link">
                                            <span class="menu-text">Secretariat Document</span>
                                        </a>
                                    </li>
                                    @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') ||  auth()->user()->can('HR Officer'))
                                        <li class="menu-item">
                                            <a href="{{route('hrReport')}}"  class="menu-link">
                                                <span class="menu-text">Human Resource Report</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </li>

                        <li class="menu-item">
                            <a href="#menuLayoutsRecruit" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Manage  Recruitment</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecruit">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('advertisement')}}"  class="menu-link">
                                            <span class="menu-text">Advertisement Manag..</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('applicationRequest')}}"  class="menu-link">
                                            <span class="menu-text">Application Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif    

                    @if(auth()->user()->can('HR and Asset Service -Admin'))
                        <li class="menu-item">
                            <a href="#asset" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="tool"></i></span>
                                <span class="menu-text">Manage Asset</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="asset">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('assetBrand')}}" class="menu-link">
                                            <span class="menu-text">Asset Brand</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('asset')}}" class="menu-link">
                                            <span class="menu-text">Registed Asset</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('assetReport')}}" class="menu-link">
                                            <span class="menu-text">Asset Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Project Module'))
                <li class="menu-item">
                        <a href="#organization" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="home"></i></span>
                            <span class="menu-text">Manage Organization</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="organization">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{route('organization')}}" class="menu-link">
                                        <span class="menu-text">Organization</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('adminHierarchy')}}" class="menu-link">
                                        <span class="menu-text">Admin Hierarchy</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @if(!auth()->user()->can('HR Officer') || auth()->user()->can('Project Manager') || auth()->user()->can('View Project'))
                        <li class="menu-item">
                            <a href="#menuLayoutsRecr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="grid"></i></span>
                                <span class="menu-text">Manage Project</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecr">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('projects')}}"  class="menu-link">
                                            <span class="menu-text">Projects Management</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('projectReport')}}"  class="menu-link">
                                            <span class="menu-text">Project Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    @if(auth()->user()->can('Director') || auth()->user()->can('Project Manager'))
                        <li class="menu-item">
                            <a href="#menuLayoutsTrain" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="file-text"></i></span>
                                <span class="menu-text">Manage Training</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsTrain">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('training')}}"  class="menu-link">
                                            <span class="menu-text">Training Announcement</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('trainingRequest')}}"  class="menu-link">
                                            <span class="menu-text">Training Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    @if((auth()->user()->can('Project Module') || auth()->user()->can('Director')) && auth()->user()->can('Create User'))
                        <li class="menu-item">
                            <a href="#menuLayoutsHr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Manage Staff</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsHr">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('account')}}"  class="menu-link">
                                            <span class="menu-text">Employee & Volunteer</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('secretariat')}}"  class="menu-link">
                                            <span class="menu-text">Secretariat Document</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                    @if(auth()->user()->can('Fund Source') && !auth()->user()->can('Create User'))
                        <li class="menu-item">
                            <a href="#menuLayoutsHr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Employment</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsHr">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('secretariat')}}"  class="menu-link">
                                            <span class="menu-text">Secretariat Document</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                    
                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('HR Module'))
                    <li class="menu-item">
                        <a href="#organization" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="home"></i></span>
                            <span class="menu-text">Manage Organization</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="organization">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{route('organization')}}" class="menu-link">
                                        <span class="menu-text">Organization</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('adminHierarchy')}}" class="menu-link">
                                        <span class="menu-text">Admin Hierarchy</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @if(auth()->user()->can('HR Service -Admin'))
                        <li class="menu-item">
                            <a href="#menuLayoutsHr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Manage Staff</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsHr">
                                <ul class="sub-menu">
                                    @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') || auth()->user()->can('HR Officer'))
                                        <li class="menu-item">
                                            <a href="{{route('account')}}"  class="menu-link">
                                                <span class="menu-text">Employee & Volunteer</span>
                                            </a>
                                        </li>

                                        <li class="menu-item">
                                            <a href="{{route('payroll')}}"  class="menu-link">
                                                <span class="menu-text">Payroll Management</span>
                                            </a>
                                        </li>
                                    @endif
                                    <li class="menu-item">
                                        <a href="{{route('getLeaveRequest')}}"  class="menu-link">
                                            <span class="menu-text">Leave Management</span>
                                        </a>
                                    </li>
                                    @if(auth()->user()->can('Director') || auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="#"  class="menu-link">
                                            <span class="menu-text">Attendance Management</span>
                                        </a>
                                    </li>
                                    @endif
                                    <li class="menu-item">
                                        <a href="{{route('advanceSalaryRequest')}}"  class="menu-link">
                                            <span class="menu-text">Advance Salary Request</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('secretariat')}}"  class="menu-link">
                                            <span class="menu-text">Secretariat Document</span>
                                        </a>
                                    </li>
                                    @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') ||  auth()->user()->can('HR Officer'))
                                        <li class="menu-item">
                                            <a href="{{route('hrReport')}}"  class="menu-link">
                                                <span class="menu-text">Human Resource Report</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </li>

                        <li class="menu-item">
                            <a href="#menuLayoutsRecruit" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Manage  Recruitment</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecruit">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('advertisement')}}"  class="menu-link">
                                            <span class="menu-text">Advertisement Manag..</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('applicationRequest')}}"  class="menu-link">
                                            <span class="menu-text">Application Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Asset Module'))
                    <li class="menu-item">
                        <a href="#organization" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="home"></i></span>
                            <span class="menu-text">Manage Organization</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="organization">
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="{{route('organization')}}" class="menu-link">
                                        <span class="menu-text">Organization</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{route('adminHierarchy')}}" class="menu-link">
                                        <span class="menu-text">Admin Hierarchy</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    @if(auth()->user()->can('Asset Service -Admin') || auth()->user()->can('Director'))
                        <li class="menu-item">
                            <a href="#asset" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="tool"></i></span>
                                <span class="menu-text">Manage Asset</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="asset">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('assetBrand')}}" class="menu-link">
                                            <span class="menu-text">Asset Brand</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('asset')}}" class="menu-link">
                                            <span class="menu-text">Registed Asset</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('assetReport')}}" class="menu-link">
                                            <span class="menu-text">Asset Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                    @if((auth()->user()->can('Asset Module') || auth()->user()->can('Director')) && auth()->user()->can('Create User'))
                        <li class="menu-item">
                            <a href="#menuLayoutsHr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Manage Staff</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsHr">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('account')}}"  class="menu-link">
                                            <span class="menu-text">Employee & Volunteer</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('secretariat')}}"  class="menu-link">
                                            <span class="menu-text">Secretariat Document</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @elseif(auth()->user()->can('Asset Module') || auth()->user()->can('Director'))
                        <li class="menu-item">
                            <a href="#menuLayoutsHr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Manage Staff</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsHr">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('account')}}"  class="menu-link">
                                            <span class="menu-text">Employee & Volunteer</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('secretariat')}}"  class="menu-link">
                                            <span class="menu-text">Secretariat Document</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                    @if(auth()->user()->can('Fund Source') && !auth()->user()->can('Create User'))
                        <li class="menu-item">
                            <a href="#menuLayoutsHr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Employment</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsHr">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('secretariat')}}"  class="menu-link">
                                            <span class="menu-text">Secretariat Document</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('All Services'))

                    @if(!auth()->user()->can('HR Officer') || auth()->user()->can('Project Manager') || auth()->user()->can('View Project'))
                        <li class="menu-item">
                            <a href="#menuLayoutsRecr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="grid"></i></span>
                                <span class="menu-text">Manage Project</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecr">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('projects')}}"  class="menu-link">
                                            <span class="menu-text">Projects Management</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('projectReport')}}"  class="menu-link">
                                            <span class="menu-text">Project Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    @if(auth()->user()->can('Director') || auth()->user()->can('Project Manager'))
                        <li class="menu-item">
                            <a href="#menuLayoutsTrain" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="file-text"></i></span>
                                <span class="menu-text">Manage Training</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsTrain">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('training')}}"  class="menu-link">
                                            <span class="menu-text">Training Announcement</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('trainingRequest')}}"  class="menu-link">
                                            <span class="menu-text">Training Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    <li class="menu-item">
                        <a href="#menuLayoutsStaff" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Employment</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuLayoutsStaff">
                            <ul class="sub-menu">
                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') || auth()->user()->can('HR Officer') || auth()->user()->can('Accountant Officer'))
                                    @if(!auth()->user()->can('Chief Accountant') && !auth()->user()->can('Accountant Officer'))
                                        <li class="menu-item">
                                            <a href="{{route('account')}}"  class="menu-link">
                                                <span class="menu-text">Employee & Volunteer</span>
                                            </a>
                                        </li>
                                    @endif

                                    <li class="menu-item">
                                        <a href="{{route('payroll')}}"  class="menu-link">
                                            <span class="menu-text">Payroll Management</span>
                                        </a>
                                    </li>
                                @endif
                                
                                <li class="menu-item">
                                    <a href="{{route('getLeaveRequest')}}"  class="menu-link">
                                        <span class="menu-text">Leave Management</span>
                                    </a>
                                </li>

                                @if(auth()->user()->can('Director') || auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="#"  class="menu-link">
                                            <span class="menu-text">Attendance Management</span>
                                        </a>
                                    </li>
                                @endif

                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Accountant Officer') || auth()->user()->can('HR Officer') || auth()->user()->can('Staff Officer'))
                                <li class="menu-item">
                                    <a href="{{route('advanceSalaryRequest')}}"  class="menu-link">
                                        <span class="menu-text">Advance Salary Request</span>
                                    </a>
                                </li>
                                @endif

                                <li class="menu-item">
                                    <a href="{{route('secretariat')}}"  class="menu-link">
                                        <span class="menu-text">Secretariat Document</span>
                                    </a>
                                </li>
                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') ||  auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="{{route('hrReport')}}"  class="menu-link">
                                            <span class="menu-text">Human Resource Report</span>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </li>

                    @if(auth()->user()->can('Director') || auth()->user()->can('HR Officer'))
                        <li class="menu-item">
                            <a href="#menuLayoutsRecruit" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Manage Recruitment</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecruit">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('advertisement')}}"  class="menu-link">
                                            <span class="menu-text">Advertisement Manag..</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('applicationRequest')}}"  class="menu-link">
                                            <span class="menu-text">Application Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                    @if((auth()->user()->can('Director') || auth()->user()->can('Procurement Officer')) && auth()->user()->can('View Asset'))
                        <li class="menu-item">
                            <a href="#asset" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="tool"></i></span>
                                <span class="menu-text">Manage Asset</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="asset">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('assetBrand')}}" class="menu-link">
                                            <span class="menu-text">Asset Brand</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('asset')}}" class="menu-link">
                                            <span class="menu-text">Registed Asset</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('assetReport')}}" class="menu-link">
                                            <span class="menu-text">Asset Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Project and HR Service'))
                    
                    @if(!auth()->user()->can('HR Officer') || auth()->user()->can('Project Manager') || auth()->user()->can('View Project'))
                        <li class="menu-item">
                            <a href="#menuLayoutsRecr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="grid"></i></span>
                                <span class="menu-text">Manage Project</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecr">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('projects')}}"  class="menu-link">
                                            <span class="menu-text">Projects Management</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('projectReport')}}"  class="menu-link">
                                            <span class="menu-text">Project Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    @if(auth()->user()->can('Director') || auth()->user()->can('Project Manager'))
                        <li class="menu-item">
                            <a href="#menuLayoutsTrain" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="file-text"></i></span>
                                <span class="menu-text">Manage Training</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsTrain">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('training')}}"  class="menu-link">
                                            <span class="menu-text">Training Announcement</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('trainingRequest')}}"  class="menu-link">
                                            <span class="menu-text">Training Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    <li class="menu-item">
                        <a href="#menuLayoutsStaff" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Employment</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuLayoutsStaff">
                            <ul class="sub-menu">
                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') ||  auth()->user()->can('HR Officer') || auth()->user()->can('Accountant Officer'))
                                    @if(!auth()->user()->can('Chief Accountant') && !auth()->user()->can('Accountant Officer'))
                                        <li class="menu-item">
                                            <a href="{{route('account')}}"  class="menu-link">
                                                <span class="menu-text">Employee & Volunteer</span>
                                            </a>
                                        </li>
                                    @endif

                                    <li class="menu-item">
                                        <a href="{{route('payroll')}}"  class="menu-link">
                                            <span class="menu-text">Payroll Management</span>
                                        </a>
                                    </li>
                                @endif

                                <li class="menu-item">
                                    <a href="{{route('getLeaveRequest')}}"  class="menu-link">
                                        <span class="menu-text">Leave Management</span>
                                    </a>
                                </li>

                                @if(auth()->user()->can('Director') || auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="#"  class="menu-link">
                                            <span class="menu-text">Attendance Management</span>
                                        </a>
                                    </li>
                                @endif

                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') || auth()->user()->can('HR Officer') || auth()->user()->can('Staff Officer') || auth()->user()->can('Accountant Officer'))
                                <li class="menu-item">
                                    <a href="{{route('advanceSalaryRequest')}}"  class="menu-link">
                                        <span class="menu-text">Advance Salary Request</span>
                                    </a>
                                </li>
                                @endif

                                <li class="menu-item">
                                    <a href="{{route('secretariat')}}"  class="menu-link">
                                        <span class="menu-text">Secretariat Document</span>
                                    </a>
                                </li>

                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') ||  auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="{{route('hrReport')}}"  class="menu-link">
                                            <span class="menu-text">Human Resource Report</span>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </li>
                    @if(auth()->user()->can('Director') || auth()->user()->can('HR Officer'))
                        <li class="menu-item">
                            <a href="#menuLayoutsRecruit" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Manage Recruitment</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecruit">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('advertisement')}}"  class="menu-link">
                                            <span class="menu-text">Advertisement Manag..</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('applicationRequest')}}"  class="menu-link">
                                            <span class="menu-text">Application Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Asset and Project Service'))
                    
                    @if(!auth()->user()->can('HR Officer') || auth()->user()->can('Project Manager') || auth()->user()->can('View Project'))
                        <li class="menu-item">
                            <a href="#menuLayoutsRecr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="grid"></i></span>
                                <span class="menu-text">Manage Project</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecr">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('projects')}}"  class="menu-link">
                                            <span class="menu-text">Projects Management</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('projectReport')}}"  class="menu-link">
                                            <span class="menu-text">Project Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    @if(auth()->user()->can('Director') || auth()->user()->can('Project Manager'))
                        <li class="menu-item">
                            <a href="#menuLayoutsTrain" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="file-text"></i></span>
                                <span class="menu-text">Manage Training</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsTrain">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('training')}}"  class="menu-link">
                                            <span class="menu-text">Training Announcement</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('trainingRequest')}}"  class="menu-link">
                                            <span class="menu-text">Training Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    <li class="menu-item">
                        <a href="#menuLayoutsStaff" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Employment</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuLayoutsStaff">
                            <ul class="sub-menu">
                                @if(auth()->user()->can('Director') ||  auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="{{route('account')}}"  class="menu-link">
                                            <span class="menu-text">Employee & Volunteer</span>
                                        </a>
                                    </li>
                                @endif

                                <li class="menu-item">
                                    <a href="{{route('secretariat')}}"  class="menu-link">
                                        <span class="menu-text">Secretariat Document</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>

                    @if((auth()->user()->can('Director') || auth()->user()->can('Procurement Officer')) && auth()->user()->can('View Asset'))
                        <li class="menu-item">
                            <a href="#asset" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="tool"></i></span>
                                <span class="menu-text">Manage Asset</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="asset">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('assetBrand')}}" class="menu-link">
                                            <span class="menu-text">Asset Brand</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('asset')}}" class="menu-link">
                                            <span class="menu-text">Registed Asset</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('assetReport')}}" class="menu-link">
                                            <span class="menu-text">Asset Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('HR and Asset Service'))

                    <li class="menu-item">
                        <a href="#menuLayoutsStaff" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Employment</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuLayoutsStaff">
                            <ul class="sub-menu">
                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') ||  auth()->user()->can('HR Officer') || auth()->user()->can('Accountant Officer'))
                                    @if(!auth()->user()->can('Chief Accountant') && !auth()->user()->can('Accountant Officer'))
                                        <li class="menu-item">
                                            <a href="{{route('account')}}"  class="menu-link">
                                                <span class="menu-text">Employee & Volunteer</span>
                                            </a>
                                        </li>
                                    @endif

                                    <li class="menu-item">
                                        <a href="{{route('payroll')}}"  class="menu-link">
                                            <span class="menu-text">Payroll Management</span>
                                        </a>
                                    </li>
                                @endif


                                <li class="menu-item">
                                    <a href="{{route('getLeaveRequest')}}"  class="menu-link">
                                        <span class="menu-text">Leave Management</span>
                                    </a>
                                </li>

                                @if(auth()->user()->can('Director') || auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="#"  class="menu-link">
                                            <span class="menu-text">Attendance Management</span>
                                        </a>
                                    </li>
                                @endif

                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') || auth()->user()->can('HR Officer') || auth()->user()->can('Staff Officer') || auth()->user()->can('Accountant Officer'))
                                <li class="menu-item">
                                    <a href="{{route('advanceSalaryRequest')}}"  class="menu-link">
                                        <span class="menu-text">Advance Salary Request</span>
                                    </a>
                                </li>
                                @endif

                                <li class="menu-item">
                                    <a href="{{route('secretariat')}}"  class="menu-link">
                                        <span class="menu-text">Secretariat Document</span>
                                    </a>
                                </li>
                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') ||  auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="{{route('hrReport')}}"  class="menu-link">
                                            <span class="menu-text">Human Resource Report</span>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </li>

                    @if(auth()->user()->can('Director') || auth()->user()->can('HR Officer'))
                        <li class="menu-item">
                            <a href="#menuLayoutsRecruit" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Manage Recruitment</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecruit">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('advertisement')}}"  class="menu-link">
                                            <span class="menu-text">Advertisement Manag..</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('applicationRequest')}}"  class="menu-link">
                                            <span class="menu-text">Application Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    @if((auth()->user()->can('Director') || auth()->user()->can('Procurement Officer')) && auth()->user()->can('View Asset'))
                        <li class="menu-item">
                            <a href="#asset" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="tool"></i></span>
                                <span class="menu-text">Manage Asset</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="asset">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('assetBrand')}}" class="menu-link">
                                            <span class="menu-text">Asset Brand</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('asset')}}" class="menu-link">
                                            <span class="menu-text">Registed Asset</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('assetReport')}}" class="menu-link">
                                            <span class="menu-text">Asset Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Project Service'))

                    @if(!auth()->user()->can('HR Officer') || auth()->user()->can('Project Manager') || auth()->user()->can('View Project'))
                        <li class="menu-item">
                            <a href="#menuLayoutsRecr" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="grid"></i></span>
                                <span class="menu-text">Manage Project</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecr">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('projects')}}"  class="menu-link">
                                            <span class="menu-text">Projects Management</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('projectReport')}}"  class="menu-link">
                                            <span class="menu-text">Project Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    @if(auth()->user()->can('Director') || auth()->user()->can('Project Manager'))
                        <li class="menu-item">
                            <a href="#menuLayoutsTrain" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="file-text"></i></span>
                                <span class="menu-text">Manage Training</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsTrain">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('training')}}"  class="menu-link">
                                            <span class="menu-text">Training Announcement</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('trainingRequest')}}"  class="menu-link">
                                            <span class="menu-text">Training Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    <li class="menu-item">
                        <a href="#menuLayoutsStaff" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Employment</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuLayoutsStaff">
                            <ul class="sub-menu">
                                @if(auth()->user()->can('Director') ||  auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="{{route('account')}}"  class="menu-link">
                                            <span class="menu-text">Employee & Volunteer</span>
                                        </a>
                                    </li>
                                @endif

                                <li class="menu-item">
                                    <a href="{{route('secretariat')}}"  class="menu-link">
                                        <span class="menu-text">Secretariat Document</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>
                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Asset Service'))

                    <li class="menu-item">
                        <a href="#menuLayoutsStaff" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Employment</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuLayoutsStaff">
                            <ul class="sub-menu">
                                @if(auth()->user()->can('Director') || auth()->user()->can('HR Officer'))
                                    @if(!auth()->user()->can('Chief Accountant') && !auth()->user()->can('Accountant Officer') )
                                        <li class="menu-item">
                                            <a href="{{route('account')}}"  class="menu-link">
                                                <span class="menu-text">Employee & Volunteer</span>
                                            </a>
                                        </li>
                                    @endif
                                @endif

                                <li class="menu-item">
                                    <a href="{{route('secretariat')}}"  class="menu-link">
                                        <span class="menu-text">Secretariat Document</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>

                    @if((auth()->user()->can('Director') || auth()->user()->can('Procurement Officer')) && auth()->user()->can('View Asset'))
                        <li class="menu-item">
                            <a href="#asset" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="tool"></i></span>
                                <span class="menu-text">Manage Asset</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="asset">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('assetBrand')}}" class="menu-link">
                                            <span class="menu-text">Asset Brand</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('asset')}}" class="menu-link">
                                            <span class="menu-text">Registed Asset</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('assetReport')}}" class="menu-link">
                                            <span class="menu-text">Asset Report</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                @elseif(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('HR Service'))
                    <li class="menu-item">
                        <a href="#menuLayoutsStaff" data-bs-toggle="collapse" class="menu-link">
                            <span class="menu-icon"><i data-feather="users"></i></span>
                            <span class="menu-text">Employment</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="menuLayoutsStaff">
                            <ul class="sub-menu">
                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') ||  auth()->user()->can('HR Officer') || auth()->user()->can('Accountant Officer'))
                                    @if(!auth()->user()->can('Chief Accountant') && !auth()->user()->can('Accountant Officer'))
                                        <li class="menu-item">
                                            <a href="{{route('account')}}"  class="menu-link">
                                                <span class="menu-text">Employee & Volunteer</span>
                                            </a>
                                        </li>
                                    @endif

                                    <li class="menu-item">
                                        <a href="{{route('payroll')}}"  class="menu-link">
                                            <span class="menu-text">Payroll Management</span>
                                        </a>
                                    </li>
                                @endif

                                <li class="menu-item">
                                    <a href="{{route('getLeaveRequest')}}"  class="menu-link">
                                        <span class="menu-text">Leave Management</span>
                                    </a>
                                </li>

                                @if(auth()->user()->can('Director') || auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="#"  class="menu-link">
                                            <span class="menu-text">Attendance Management</span>
                                        </a>
                                    </li>
                                @endif

                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') || auth()->user()->can('HR Officer') || auth()->user()->can('Staff Officer') || auth()->user()->can('Accountant Officer')) 
                                <li class="menu-item">
                                    <a href="{{route('advanceSalaryRequest')}}"  class="menu-link">
                                        <span class="menu-text">Advance Salary Request</span>
                                    </a>
                                </li>
                                @endif

                                <li class="menu-item">
                                    <a href="{{route('secretariat')}}"  class="menu-link">
                                        <span class="menu-text">Secretariat Document</span>
                                    </a>
                                </li>

                                @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') ||  auth()->user()->can('HR Officer'))
                                    <li class="menu-item">
                                        <a href="{{route('hrReport')}}"  class="menu-link">
                                            <span class="menu-text">Human Resource Report</span>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </li>
                    @if(auth()->user()->can('Director') || auth()->user()->can('Chief Accountant') || auth()->user()->can('HR Officer'))
                        <li class="menu-item">
                            <a href="#menuLayoutsRecruit" data-bs-toggle="collapse" class="menu-link">
                                <span class="menu-icon"><i data-feather="users"></i></span>
                                <span class="menu-text">Manage Recruitment</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="menuLayoutsRecruit">
                                <ul class="sub-menu">
                                    <li class="menu-item">
                                        <a href="{{route('advertisement')}}"  class="menu-link">
                                            <span class="menu-text">Advertisement Manag..</span>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{route('applicationRequest')}}"  class="menu-link">
                                            <span class="menu-text">Application Request</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                @else

                @endif


            @if (!auth()->user()->hasRole('ROLE ADMIN'))
                <li class="menu-item">
                    <a href="#menuMessages" data-bs-toggle="collapse" class="menu-link">
                        <span class="menu-icon"><i data-feather="message-square"></i></span>
                        <span class="menu-text">Messages</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="menuMessages">
                        <ul class="sub-menu">
                            <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <span class="menu-text">Internal Communication</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif  
            
                <li class="menu-item logoutmenu">
                    <a href="javascript:void(0)" class="menu-link" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                        <span class="menu-icon text-white"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i></span>
                        <span class="menu-text text-white">Logout Now</span>
                    </a>
                </li>
            </ul>
            <!--- End Menu -->
            <div class="clearfix"></div>
            
