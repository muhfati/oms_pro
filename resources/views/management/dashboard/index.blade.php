@extends('layouts.admin')
   @section('content')

    <?php

        use Illuminate\Support\Facades\DB;
        use Carbon\Carbon; 


        $organizationId = DB::table('user_hierarchies')
                            ->where('user_id', Auth::user()->id) 
                            ->whereNull('deleted_at')           
                            ->value('organization_id');  
                            
                            
    ?>


        <div class="container-fluid mt-4">
            @if(auth()->user()->hasRole('ROLE ADMIN'))
                {{-- <div class="row">

                    <?php

                    // --- Query to fetch real data for All Customers ---

                    // 1. Get the current total count of all customers (users in user_hierarchies)
                    $totalCustomers = DB::table('user_hierarchies')
                                        ->whereNull('deleted_at')
                                        ->count('user_id'); // Count distinct users if user_id can repeat, otherwise just count rows

                    // 2. To calculate change: Count new customers (users) added in the current month vs. last month.
                    $currentMonthCustomers = DB::table('user_hierarchies')
                                                ->whereMonth('created_at', Carbon::now()->month)
                                                ->whereYear('created_at', Carbon::now()->year)
                                                ->whereNull('deleted_at')
                                                ->count('user_id');

                    $lastMonthCustomers = DB::table('user_hierarchies')
                                            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                            ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                            ->whereNull('deleted_at')
                                            ->count('user_id');

                    // 3. Calculate the change percentage
                    $customerChange = 0.0;
                    $customerChangeIsUp = true; // Increasing customers is generally a positive trend

                    if ($lastMonthCustomers > 0) {
                        $customerChange = (($currentMonthCustomers - $lastMonthCustomers) / $lastMonthCustomers) * 100;
                        $customerChangeIsUp = ($customerChange >= 0);
                    } elseif ($currentMonthCustomers > 0) {
                        // If last month had 0 new customers, but this month has some, it's a 100% increase
                        $customerChange = 100.0;
                        $customerChangeIsUp = true;
                    } else {
                        // Both current and last month had 0 new customers
                        $customerChange = 0.0;
                        $customerChangeIsUp = true; // Represent as no change visually
                    }

                    ?>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-header d-flex align-items-center p-3" style="background-color: #015dc4; border-bottom: none; border-radius: 0.25rem 0.25rem 0 0;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background-color: rgba(255, 255, 255, 0.2);">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #0be40b; width: 20px; height: 20px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                                    </svg>
                                </div>
                                <h5 class="card-title text-white fw-bold mb-0" style="font-size: 0.95rem;">All Customers</h5>
                            </div>

                            <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                                <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.8rem;">
                                    <span data-plugin="counterup">{{ number_format($totalCustomers) }}</span>
                                </h2>
                                <div class="d-flex align-items-center mt-2" style="font-size: 0.9rem; <?php echo $customerChangeIsUp ? 'color: #0be40b;' : 'color: #dc3545;'; ?>">
                                    <?php if ($customerChangeIsUp): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                        </svg>
                                    <?php else: ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                        </svg>
                                    <?php endif; ?>
                                    <span class="fw-semibold">{{ number_format(abs($customerChange), 1) }}% from last month</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php

                    // 1. Get the current total count of all organizations
                    $totalOrganizations = DB::table('organizations')
                                            ->whereNull('deleted_at')
                                            ->count('organization_id');

                    // 2. To calculate change: Count new organizations added in the current month vs. last month.
                    $currentMonthOrganizations = DB::table('organizations')
                                                    ->whereMonth('created_at', Carbon::now()->month)
                                                    ->whereYear('created_at', Carbon::now()->year)
                                                    ->whereNull('deleted_at')
                                                    ->count('organization_id');

                    $lastMonthOrganizations = DB::table('organizations')
                                                ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                                ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                                ->whereNull('deleted_at')
                                                ->count('organization_id');

                    // 3. Calculate the change percentage
                    $organizationChange = 0.0;
                    $organizationChangeIsUp = true; // Increasing organizations is generally a positive trend

                    if ($lastMonthOrganizations > 0) {
                        $organizationChange = (($currentMonthOrganizations - $lastMonthOrganizations) / $lastMonthOrganizations) * 100;
                        $organizationChangeIsUp = ($organizationChange >= 0);
                    } elseif ($currentMonthOrganizations > 0) {
                        // If last month had 0 new organizations, but this month has some, it's a 100% increase
                        $organizationChange = 100.0;
                        $organizationChangeIsUp = true;
                    } else {
                        // Both current and last month had 0 new organizations
                        $organizationChange = 0.0;
                        $organizationChangeIsUp = true; // Represent as no change visually
                    }

                    ?>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-header d-flex align-items-center p-3" style="background-color: #015dc4; border-bottom: none; border-radius: 0.25rem 0.25rem 0 0;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background-color: rgba(255, 255, 255, 0.2);">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #0be40b; width: 20px; height: 20px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                    </svg>
                                </div>
                                <h5 class="card-title text-white fw-bold mb-0" style="font-size: 0.95rem;">All Organizations</h5>
                            </div>

                            <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                                <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.8rem;">
                                    <span data-plugin="counterup">{{ number_format($totalOrganizations) }}</span>
                                </h2>
                                <div class="d-flex align-items-center mt-2" style="font-size: 0.9rem; <?php echo $organizationChangeIsUp ? 'color: #0be40b;' : 'color: #dc3545;'; ?>">
                                    <?php if ($organizationChangeIsUp): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                        </svg>
                                    <?php else: ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                        </svg>
                                    <?php endif; ?>
                                    <span class="fw-semibold">{{ number_format(abs($organizationChange), 1) }}% from last month</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-header d-flex align-items-center p-3" style="background-color: #015dc4; border-bottom: none; border-radius: 0.25rem 0.25rem 0 0;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background-color: rgba(255, 255, 255, 0.2);">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #0be40b; width: 20px; height: 20px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                </div>
                                <h5 class="card-title text-white fw-bold mb-0" style="font-size: 0.95rem;">Demo Clients</h5>
                            </div>

                            <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                                <?php
                                    $demoClientsCount = 150; 
                                    $demoClientsChange = 8.0; // Example value
                                    $demoClientsChangeIsUp = true; // Example value
                                ?>
                                <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.8rem;">
                                    <span data-plugin="counterup">{{ number_format($demoClientsCount) }}</span>
                                </h2>
                                <div class="d-flex align-items-center mt-2" style="font-size: 0.9rem; <?php echo $demoClientsChangeIsUp ? 'color: #0be40b;' : 'color: #dc3545;'; ?>">
                                    <?php if ($demoClientsChangeIsUp): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                        </svg>
                                    <?php else: ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                        </svg>
                                    <?php endif; ?>
                                    <span class="fw-semibold">{{ number_format($demoClientsChange, 1) }}% from last month</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-header d-flex align-items-center p-3" style="background-color: #015dc4; border-bottom: none; border-radius: 0.25rem 0.25rem 0 0;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background-color: rgba(255, 255, 255, 0.2);">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #0be40b; width: 20px; height: 20px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </div>
                                <h5 class="card-title text-white fw-bold mb-0" style="font-size: 0.95rem;">Active Services</h5>
                            </div>

                            <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                                <?php
                                    $activeServicesCount = 35; 
                                    $activeServicesChange = 2.1; // Example value
                                    $activeServicesChangeIsUp = false; // Example value
                                ?>
                                <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.8rem;">
                                    <span data-plugin="counterup">{{ number_format($activeServicesCount) }}</span>
                                </h2>
                                <div class="d-flex align-items-center mt-2" style="font-size: 0.9rem; <?php echo $activeServicesChangeIsUp ? 'color: #0be40b;' : 'color: #dc3545;'; ?>">
                                    <?php if ($activeServicesChangeIsUp): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                        </svg>
                                    <?php else: ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                        </svg>
                                    <?php endif; ?>
                                    <span class="fw-semibold">{{ number_format($activeServicesChange, 1) }}% from last month</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}

                {{-- NULL ONE --}}
                {{-- <?php

                    // --- Data for All Customers ---
                    // Monthly Customers
                    $currentMonthCustomers = DB::table('user_hierarchies')
                                                ->whereMonth('created_at', Carbon::now()->month)
                                                ->whereYear('created_at', Carbon::now()->year)
                                                ->whereNull('deleted_at')
                                                ->count('user_id');

                    $lastMonthCustomers = DB::table('user_hierarchies')
                                            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                            ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                            ->whereNull('deleted_at')
                                            ->count('user_id');

                    $customerMonthlyChange = 0.0;
                    $customerMonthlyChangeIsUp = true;
                    if ($lastMonthCustomers > 0) {
                        $customerMonthlyChange = (($currentMonthCustomers - $lastMonthCustomers) / $lastMonthCustomers) * 100;
                        $customerMonthlyChangeIsUp = ($customerMonthlyChange >= 0);
                    } elseif ($currentMonthCustomers > 0) {
                        $customerMonthlyChange = 100.0;
                        $customerMonthlyChangeIsUp = true;
                    }

                    // Yearly Customers
                    $currentYearCustomers = DB::table('user_hierarchies')
                                                ->whereYear('created_at', Carbon::now()->year)
                                                ->whereNull('deleted_at')
                                                ->count('user_id');

                    $lastYearCustomers = DB::table('user_hierarchies')
                                            ->whereYear('created_at', Carbon::now()->subYear()->year)
                                            ->whereNull('deleted_at')
                                            ->count('user_id');

                    $customerYearlyChange = 0.0;
                    $customerYearlyChangeIsUp = true;
                    if ($lastYearCustomers > 0) {
                        $customerYearlyChange = (($currentYearCustomers - $lastYearCustomers) / $lastYearCustomers) * 100;
                        $customerYearlyChangeIsUp = ($customerYearlyChange >= 0);
                    } elseif ($currentYearCustomers > 0) {
                        $customerYearlyChange = 100.0;
                        $customerYearlyChangeIsUp = true;
                    }

                    // Total Customers (for current period display)
                    $totalCustomers = DB::table('user_hierarchies')
                                        ->whereNull('deleted_at')
                                        ->count('user_id');


                    // --- Data for All Organizations ---
                    // Monthly Organizations
                    $currentMonthOrganizations = DB::table('organizations')
                                                    ->whereMonth('created_at', Carbon::now()->month)
                                                    ->whereYear('created_at', Carbon::now()->year)
                                                    ->whereNull('deleted_at')
                                                    ->count('organization_id');

                    $lastMonthOrganizations = DB::table('organizations')
                                                ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                                ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                                ->whereNull('deleted_at')
                                                ->count('organization_id');

                    $organizationMonthlyChange = 0.0;
                    $organizationMonthlyChangeIsUp = true;
                    if ($lastMonthOrganizations > 0) {
                        $organizationMonthlyChange = (($currentMonthOrganizations - $lastMonthOrganizations) / $lastMonthOrganizations) * 100;
                        $organizationMonthlyChangeIsUp = ($organizationMonthlyChange >= 0);
                    } elseif ($currentMonthOrganizations > 0) {
                        $organizationMonthlyChange = 100.0;
                        $organizationMonthlyChangeIsUp = true;
                    }

                    // Yearly Organizations
                    $currentYearOrganizations = DB::table('organizations')
                                                    ->whereYear('created_at', Carbon::now()->year)
                                                    ->whereNull('deleted_at')
                                                    ->count('organization_id');

                    $lastYearOrganizations = DB::table('organizations')
                                                ->whereYear('created_at', Carbon::now()->subYear()->year)
                                                ->whereNull('deleted_at')
                                                ->count('organization_id');

                    $organizationYearlyChange = 0.0;
                    $organizationYearlyChangeIsUp = true;
                    if ($lastYearOrganizations > 0) {
                        $organizationYearlyChange = (($currentYearOrganizations - $lastYearOrganizations) / $lastYearOrganizations) * 100;
                        $organizationYearlyChangeIsUp = ($organizationYearlyChange >= 0);
                    } elseif ($currentYearOrganizations > 0) {
                        $organizationYearlyChange = 100.0;
                        $organizationYearlyChangeIsUp = true;
                    }

                    // Total Organizations
                    $totalOrganizations = DB::table('organizations')
                                            ->whereNull('deleted_at')
                                            ->count('organization_id');

                    // Hardcoded for demo clients and active services
                    $demoClientsCount = 150;
                    $demoClientsMonthlyChange = 8.0;
                    $demoClientsMonthlyChangeIsUp = true;
                    $demoClientsYearlyChange = 25.0; // Example yearly change
                    $demoClientsYearlyChangeIsUp = true;

                    $activeServicesCount = 35;
                    $activeServicesMonthlyChange = 2.1;
                    $activeServicesMonthlyChangeIsUp = false;
                    $activeServicesYearlyChange = 15.0; // Example yearly change
                    $activeServicesYearlyChangeIsUp = true;

                ?>
                <div class="row">
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0 position-relative overflow-hidden" style="font-family: 'Poppins', sans-serif; background-color: #015dc4; border-radius: 0.25rem;" x-data="{
                            period: 'monthly',
                            total: {{ number_format($totalCustomers, 0, '', '') }},
                            monthly: {
                                change: {{ number_format(abs($customerMonthlyChange), 1, '.', '') }},
                                isUp: {{ json_encode($customerMonthlyChangeIsUp) }}
                            },
                            yearly: {
                                change: {{ number_format(abs($customerYearlyChange), 1, '.', '') }},
                                isUp: {{ json_encode($customerYearlyChangeIsUp) }}
                            }
                        }">
                            <div class="position-absolute top-0 end-0 p-2 z-1" x-data="{ open: false }">
                                <button class="btn btn-sm btn-light dropdown-toggle" type="button" @click="open = ! open" aria-expanded="false" style="background-color: rgba(255, 255, 255, 0.2); color: white; border: none; font-size: 0.8rem; padding: 0.25rem 0.6rem; border-radius: 0.2rem;">
                                    <span x-text="period === 'monthly' ? 'Monthly' : 'Yearly'"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" x-show="open" @click.outside="open = false" x-transition style="position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate3d(0px, 34px, 0px); min-width: auto; font-size: 0.8rem;">
                                    <li><a class="dropdown-item" href="#" @click.prevent="period = 'monthly'; open = false">Monthly</a></li>
                                    <li><a class="dropdown-item" href="#" @click.prevent="period = 'yearly'; open = false">Yearly</a></li>
                                </ul>
                            </div>

                            <div class="d-flex flex-column justify-content-between h-100 p-3 text-white">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; background-color: rgba(255, 255, 255, 0.2);">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #0be40b; width: 18px; height: 18px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                                        </svg>
                                    </div>
                                    <p class="mb-0 fw-bold" style="font-size: 0.9rem;">All Customers</p>
                                </div>

                                <div class="d-flex flex-column align-items-start mt-auto">
                                    <h2 class="fw-bold mb-0" style="color: white; font-size: 2.8rem;">
                                        <span data-plugin="counterup" x-text="total"></span>
                                    </h2>
                                    <div class="d-flex align-items-center mt-1" x-cloak :style="{ 'font-size': '0.9rem', 'color': period === 'monthly' ? (monthly.isUp ? '#0be40b' : '#dc3545') : (yearly.isUp ? '#0be40b' : '#dc3545') }">
                                        <template x-if="period === 'monthly'">
                                            <template x-if="monthly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                                </svg>
                                            </template>
                                            <template x-if="!monthly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                                </svg>
                                            </template>
                                        </template>
                                        <template x-if="period === 'yearly'">
                                            <template x-if="yearly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                                </svg>
                                            </template>
                                            <template x-if="!yearly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                                </svg>
                                            </template>
                                        </template>
                                        <span class="fw-semibold" x-text="period === 'monthly' ? monthly.change + '% from last month' : yearly.change + '% from last year'"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0 position-relative overflow-hidden" style="font-family: 'Poppins', sans-serif; background-color: #015dc4; border-radius: 0.25rem;" x-data="{
                            period: 'monthly',
                            total: {{ number_format($totalOrganizations, 0, '', '') }},
                            monthly: {
                                change: {{ number_format(abs($organizationMonthlyChange), 1, '.', '') }},
                                isUp: {{ json_encode($organizationMonthlyChangeIsUp) }}
                            },
                            yearly: {
                                change: {{ number_format(abs($organizationYearlyChange), 1, '.', '') }},
                                isUp: {{ json_encode($organizationYearlyChangeIsUp) }}
                            }
                        }">
                            <div class="position-absolute top-0 end-0 p-2 z-1" x-data="{ open: false }">
                                <button class="btn btn-sm btn-light dropdown-toggle" type="button" @click="open = ! open" aria-expanded="false" style="background-color: rgba(255, 255, 255, 0.2); color: white; border: none; font-size: 0.8rem; padding: 0.25rem 0.6rem; border-radius: 0.2rem;">
                                    <span x-text="period === 'monthly' ? 'Monthly' : 'Yearly'"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" x-show="open" @click.outside="open = false" x-transition style="position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate3d(0px, 34px, 0px); min-width: auto; font-size: 0.8rem;">
                                    <li><a class="dropdown-item" href="#" @click.prevent="period = 'monthly'; open = false">Monthly</a></li>
                                    <li><a class="dropdown-item" href="#" @click.prevent="period = 'yearly'; open = false">Yearly</a></li>
                                </ul>
                            </div>

                            <div class="d-flex flex-column justify-content-between h-100 p-3 text-white">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; background-color: rgba(255, 255, 255, 0.2);">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #0be40b; width: 18px; height: 18px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                        </svg>
                                    </div>
                                    <p class="mb-0 fw-bold" style="font-size: 0.9rem;">All Organizations</p>
                                </div>

                                <div class="d-flex flex-column align-items-start mt-auto">
                                    <h2 class="fw-bold mb-0" style="color: white; font-size: 2.8rem;">
                                        <span data-plugin="counterup" x-text="total"></span>
                                    </h2>
                                    <div class="d-flex align-items-center mt-1" x-cloak :style="{ 'font-size': '0.9rem', 'color': period === 'monthly' ? (monthly.isUp ? '#0be40b' : '#dc3545') : (yearly.isUp ? '#0be40b' : '#dc3545') }">
                                        <template x-if="period === 'monthly'">
                                            <template x-if="monthly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                                </svg>
                                            </template>
                                            <template x-if="!monthly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                                </svg>
                                            </template>
                                        </template>
                                        <template x-if="period === 'yearly'">
                                            <template x-if="yearly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                                </svg>
                                            </template>
                                            <template x-if="!yearly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                                </svg>
                                            </template>
                                        </template>
                                        <span class="fw-semibold" x-text="period === 'monthly' ? monthly.change + '% from last month' : yearly.change + '% from last year'"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0 position-relative overflow-hidden" style="font-family: 'Poppins', sans-serif; background-color: #015dc4; border-radius: 0.25rem;" x-data="{
                            period: 'monthly',
                            total: {{ number_format($demoClientsCount, 0, '', '') }},
                            monthly: {
                                change: {{ number_format(abs($demoClientsMonthlyChange), 1, '.', '') }},
                                isUp: {{ json_encode($demoClientsMonthlyChangeIsUp) }}
                            },
                            yearly: {
                                change: {{ number_format(abs($demoClientsYearlyChange), 1, '.', '') }},
                                isUp: {{ json_encode($demoClientsYearlyChangeIsUp) }}
                            }
                        }">
                            <div class="position-absolute top-0 end-0 p-2 z-1" x-data="{ open: false }">
                                <button class="btn btn-sm btn-light dropdown-toggle" type="button" @click="open = ! open" aria-expanded="false" style="background-color: rgba(255, 255, 255, 0.2); color: white; border: none; font-size: 0.8rem; padding: 0.25rem 0.6rem; border-radius: 0.2rem;">
                                    <span x-text="period === 'monthly' ? 'Monthly' : 'Yearly'"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" x-show="open" @click.outside="open = false" x-transition style="position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate3d(0px, 34px, 0px); min-width: auto; font-size: 0.8rem;">
                                    <li><a class="dropdown-item" href="#" @click.prevent="period = 'monthly'; open = false">Monthly</a></li>
                                    <li><a class="dropdown-item" href="#" @click.prevent="period = 'yearly'; open = false">Yearly</a></li>
                                </ul>
                            </div>

                            <div class="d-flex flex-column justify-content-between h-100 p-3 text-white">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; background-color: rgba(255, 255, 255, 0.2);">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #0be40b; width: 18px; height: 18px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                        </svg>
                                    </div>
                                    <p class="mb-0 fw-bold" style="font-size: 0.9rem;">Demo Clients</p>
                                </div>

                                <div class="d-flex flex-column align-items-start mt-auto">
                                    <h2 class="fw-bold mb-0" style="color: white; font-size: 2.8rem;">
                                        <span data-plugin="counterup" x-text="total"></span>
                                    </h2>
                                    <div class="d-flex align-items-center mt-1" x-cloak :style="{ 'font-size': '0.9rem', 'color': period === 'monthly' ? (monthly.isUp ? '#0be40b' : '#dc3545') : (yearly.isUp ? '#0be40b' : '#dc3545') }">
                                        <template x-if="period === 'monthly'">
                                            <template x-if="monthly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                                </svg>
                                            </template>
                                            <template x-if="!monthly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                                </svg>
                                            </template>
                                        </template>
                                        <template x-if="period === 'yearly'">
                                            <template x-if="yearly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                                </svg>
                                            </template>
                                            <template x-if="!yearly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                                </svg>
                                            </template>
                                        </template>
                                        <span class="fw-semibold" x-text="period === 'monthly' ? monthly.change + '% from last month' : yearly.change + '% from last year'"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0 position-relative overflow-hidden" style="font-family: 'Poppins', sans-serif; background-color: #015dc4; border-radius: 0.25rem;" x-data="{
                            period: 'monthly',
                            total: {{ number_format($activeServicesCount, 0, '', '') }},
                            monthly: {
                                change: {{ number_format(abs($activeServicesMonthlyChange), 1, '.', '') }},
                                isUp: {{ json_encode($activeServicesMonthlyChangeIsUp) }}
                            },
                            yearly: {
                                change: {{ number_format(abs($activeServicesYearlyChange), 1, '.', '') }},
                                isUp: {{ json_encode($activeServicesYearlyChangeIsUp) }}
                            }
                        }">
                            <div class="position-absolute top-0 end-0 p-2 z-1" x-data="{ open: false }">
                                <button class="btn btn-sm btn-light dropdown-toggle" type="button" @click="open = ! open" aria-expanded="false" style="background-color: rgba(255, 255, 255, 0.2); color: white; border: none; font-size: 0.8rem; padding: 0.25rem 0.6rem; border-radius: 0.2rem;">
                                    <span x-text="period === 'monthly' ? 'Monthly' : 'Yearly'"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" x-show="open" @click.outside="open = false" x-transition style="position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate3d(0px, 34px, 0px); min-width: auto; font-size: 0.8rem;">
                                    <li><a class="dropdown-item" href="#" @click.prevent="period = 'monthly'; open = false">Monthly</a></li>
                                    <li><a class="dropdown-item" href="#" @click.prevent="period = 'yearly'; open = false">Yearly</a></li>
                                </ul>
                            </div>

                            <div class="d-flex flex-column justify-content-between h-100 p-3 text-white">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; background-color: rgba(255, 255, 255, 0.2);">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #0be40b; width: 18px; height: 18px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </div>
                                    <p class="mb-0 fw-bold" style="font-size: 0.9rem;">Active Services</p>
                                </div>

                                <div class="d-flex flex-column align-items-start mt-auto">
                                    <h2 class="fw-bold mb-0" style="color: white; font-size: 2.8rem;">
                                        <span data-plugin="counterup" x-text="total"></span>
                                    </h2>
                                    <div class="d-flex align-items-center mt-1" x-cloak :style="{ 'font-size': '0.9rem', 'color': period === 'monthly' ? (monthly.isUp ? '#0be40b' : '#dc3545') : (yearly.isUp ? '#0be40b' : '#dc3545') }">
                                        <template x-if="period === 'monthly'">
                                            <template x-if="monthly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                                </svg>
                                            </template>
                                            <template x-if="!monthly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                                </svg>
                                            </template>
                                        </template>
                                        <template x-if="period === 'yearly'">
                                            <template x-if="yearly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                                </svg>
                                            </template>
                                            <template x-if="!yearly.isUp">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                                </svg>
                                            </template>
                                        </template>
                                        <span class="fw-semibold" x-text="period === 'monthly' ? monthly.change + '% from last month' : yearly.change + '% from last year'"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}


                {{-- Design Eight --}}

                <?php

                    // First, define the helper function
                    function calculatePercentageChange($oldValue, $newValue) {
                        if ($oldValue > 0) {
                            return (($newValue - $oldValue) / $oldValue) * 100;
                        } elseif ($newValue > 0) {
                            return 100.0;
                        }
                        return 0.0;
                    }

                    // ==================== ALL CUSTOMERS ====================
                    // Total count
                    $totalCustomers = DB::table('user_hierarchies')
                                        ->whereNull('deleted_at')
                                        ->count('user_id');

                    // Monthly comparison
                    $currentMonthCustomers = DB::table('user_hierarchies')
                                            ->whereMonth('created_at', Carbon::now()->month)
                                            ->whereYear('created_at', Carbon::now()->year)
                                            ->whereNull('deleted_at')
                                            ->count('user_id');

                    $lastMonthCustomers = DB::table('user_hierarchies')
                                        ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                        ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                        ->whereNull('deleted_at')
                                        ->count('user_id');

                    $customerChange = calculatePercentageChange($lastMonthCustomers, $currentMonthCustomers);
                    $customerChangeIsUp = $customerChange >= 0;

                    // Yearly comparison
                    $currentYearCustomers = DB::table('user_hierarchies')
                                            ->whereYear('created_at', Carbon::now()->year)
                                            ->whereNull('deleted_at')
                                            ->count('user_id');

                    $lastYearCustomers = DB::table('user_hierarchies')
                                        ->whereYear('created_at', Carbon::now()->subYear()->year)
                                        ->whereNull('deleted_at')
                                        ->count('user_id');

                    $yearlyCustomerChange = calculatePercentageChange($lastYearCustomers, $currentYearCustomers);
                    $yearlyCustomerChangeIsUp = $yearlyCustomerChange >= 0;

                    // ==================== ALL ORGANIZATIONS ====================
                    // Total count
                    $totalOrganizations = DB::table('organizations')
                                        ->whereNull('deleted_at')
                                        ->count('organization_id');

                    // Monthly comparison
                    $currentMonthOrganizations = DB::table('organizations')
                                                ->whereMonth('created_at', Carbon::now()->month)
                                                ->whereYear('created_at', Carbon::now()->year)
                                                ->whereNull('deleted_at')
                                                ->count('organization_id');

                    $lastMonthOrganizations = DB::table('organizations')
                                            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                            ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                            ->whereNull('deleted_at')
                                            ->count('organization_id');

                    $organizationChange = calculatePercentageChange($lastMonthOrganizations, $currentMonthOrganizations);
                    $organizationChangeIsUp = $organizationChange >= 0;

                    // Yearly comparison
                    $currentYearOrganizations = DB::table('organizations')
                                                ->whereYear('created_at', Carbon::now()->year)
                                                ->whereNull('deleted_at')
                                                ->count('organization_id');

                    $lastYearOrganizations = DB::table('organizations')
                                            ->whereYear('created_at', Carbon::now()->subYear()->year)
                                            ->whereNull('deleted_at')
                                            ->count('organization_id');

                    $yearlyOrganizationChange = calculatePercentageChange($lastYearOrganizations, $currentYearOrganizations);
                    $yearlyOrganizationChangeIsUp = $yearlyOrganizationChange >= 0;

                    // ==================== DEMO CLIENTS ====================
                    // For demo purposes - replace with actual queries if needed
                    $demoClientsCount = 150;
                    $demoClientsMonthlyChange = 8.0;
                    $demoClientsMonthlyIsUp = true;
                    $demoClientsYearlyChange = 15.0;
                    $demoClientsYearlyIsUp = true;

                    // ==================== ACTIVE SERVICES ====================
                    // For demo purposes - replace with actual queries if needed
                    $activeServicesCount = 35;
                    $activeServicesMonthlyChange = -2.1;
                    $activeServicesMonthlyIsUp = false;
                    $activeServicesYearlyChange = 5.3;
                    $activeServicesYearlyIsUp = true;
                ?>

                <div class="row" x-data="{
                    view: 'monthly',
                    getChangePercentage(metric) {
                        if (this.view === 'monthly') {
                            return {
                                value: Math.abs(metric.monthlyChange),
                                isUp: metric.monthlyIsUp,
                                text: 'from last month'
                            };
                        } else {
                            return {
                                value: Math.abs(metric.yearlyChange),
                                isUp: metric.yearlyIsUp,
                                text: 'from last year'
                            };
                        }
                    }
                }">
                    <!-- View Toggle -->
                    <div class="col-12 mb-3">
                        <div class="btn-group btn-group-sm float-end">
                            <button @click="view = 'monthly'" 
                                    :class="{ 'btn-primary': view === 'monthly', 'btn-outline-primary': view !== 'monthly' }" 
                                    class="btn">
                                Monthly
                            </button>
                            <button @click="view = 'yearly'" 
                                    :class="{ 'btn-primary': view === 'yearly', 'btn-outline-primary': view !== 'yearly' }" 
                                    class="btn">
                                Yearly
                            </button>
                        </div>
                    </div>

                    <!-- All Customers Card -->
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-header bg-white border-0 pt-3 pb-0">
                                <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">All Customers</h5>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                            </div>
                            
                            <div class="card-body d-flex flex-column justify-content-between p-3">
                                <div class="d-flex justify-content-between align-items-end">
                                    <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                        <span data-plugin="counterup">{{ number_format($totalCustomers) }}</span>
                                    </h2>
                                    <div class="text-end">
                                        <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                            <?php echo Carbon::now()->format('M Y'); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                        :style="getChangePercentage({
                                            monthlyChange: <?php echo $customerChange ?>,
                                            monthlyIsUp: <?php echo $customerChangeIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?php echo $yearlyCustomerChange ?>,
                                            yearlyIsUp: <?php echo $yearlyCustomerChangeIsUp ? 'true' : 'false' ?>
                                        }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="getChangePercentage({
                                                monthlyChange: <?php echo $customerChange ?>,
                                                monthlyIsUp: <?php echo $customerChangeIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?php echo $yearlyCustomerChange ?>,
                                                yearlyIsUp: <?php echo $yearlyCustomerChangeIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="!getChangePercentage({
                                                monthlyChange: <?php echo $customerChange ?>,
                                                monthlyIsUp: <?php echo $customerChangeIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?php echo $yearlyCustomerChange ?>,
                                                yearlyIsUp: <?php echo $yearlyCustomerChangeIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                        </svg>
                                        <span class="fw-semibold" x-text="getChangePercentage({
                                            monthlyChange: <?php echo $customerChange ?>,
                                            monthlyIsUp: <?php echo $customerChangeIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?php echo $yearlyCustomerChange ?>,
                                            yearlyIsUp: <?php echo $yearlyCustomerChangeIsUp ? 'true' : 'false' ?>
                                        }).value.toFixed(1) + '%'"></span>
                                    </div>
                                    <div style="font-size: 0.8rem;" class="text-muted" 
                                        x-text="getChangePercentage({
                                            monthlyChange: <?php echo $customerChange ?>,
                                            monthlyIsUp: <?php echo $customerChangeIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?php echo $yearlyCustomerChange ?>,
                                            yearlyIsUp: <?php echo $yearlyCustomerChangeIsUp ? 'true' : 'false' ?>
                                        }).text">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- All Organizations Card -->
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-header bg-white border-0 pt-3 pb-0">
                                <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">All Organizations</h5>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                            </div>
                            
                            <div class="card-body d-flex flex-column justify-content-between p-3">
                                <div class="d-flex justify-content-between align-items-end">
                                    <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                        <span data-plugin="counterup">{{ number_format($totalOrganizations) }}</span>
                                    </h2>
                                    <div class="text-end">
                                        <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                            <?php echo Carbon::now()->format('M Y'); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                        :style="getChangePercentage({
                                            monthlyChange: <?php echo $organizationChange ?>,
                                            monthlyIsUp: <?php echo $organizationChangeIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?php echo $yearlyOrganizationChange ?>,
                                            yearlyIsUp: <?php echo $yearlyOrganizationChangeIsUp ? 'true' : 'false' ?>
                                        }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="getChangePercentage({
                                                monthlyChange: <?php echo $organizationChange ?>,
                                                monthlyIsUp: <?php echo $organizationChangeIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?php echo $yearlyOrganizationChange ?>,
                                                yearlyIsUp: <?php echo $yearlyOrganizationChangeIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="!getChangePercentage({
                                                monthlyChange: <?php echo $organizationChange ?>,
                                                monthlyIsUp: <?php echo $organizationChangeIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?php echo $yearlyOrganizationChange ?>,
                                                yearlyIsUp: <?php echo $yearlyOrganizationChangeIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                        </svg>
                                        <span class="fw-semibold" x-text="getChangePercentage({
                                            monthlyChange: <?php echo $organizationChange ?>,
                                            monthlyIsUp: <?php echo $organizationChangeIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?php echo $yearlyOrganizationChange ?>,
                                            yearlyIsUp: <?php echo $yearlyOrganizationChangeIsUp ? 'true' : 'false' ?>
                                        }).value.toFixed(1) + '%'"></span>
                                    </div>
                                    <div style="font-size: 0.8rem;" class="text-muted" 
                                        x-text="getChangePercentage({
                                            monthlyChange: <?php echo $organizationChange ?>,
                                            monthlyIsUp: <?php echo $organizationChangeIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?php echo $yearlyOrganizationChange ?>,
                                            yearlyIsUp: <?php echo $yearlyOrganizationChangeIsUp ? 'true' : 'false' ?>
                                        }).text">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Demo Clients Card -->
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-header bg-white border-0 pt-3 pb-0">
                                <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Demo Clients</h5>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                            </div>
                            
                            <div class="card-body d-flex flex-column justify-content-between p-3">
                                <div class="d-flex justify-content-between align-items-end">
                                    <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                        <span data-plugin="counterup">{{ number_format($demoClientsCount) }}</span>
                                    </h2>
                                    <div class="text-end">
                                        <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                            <?php echo Carbon::now()->format('M Y'); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                        :style="getChangePercentage({
                                            monthlyChange: <?php echo $demoClientsMonthlyChange ?>,
                                            monthlyIsUp: <?php echo $demoClientsMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?php echo $demoClientsYearlyChange ?>,
                                            yearlyIsUp: <?php echo $demoClientsYearlyIsUp ? 'true' : 'false' ?>
                                        }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="getChangePercentage({
                                                monthlyChange: <?php echo $demoClientsMonthlyChange ?>,
                                                monthlyIsUp: <?php echo $demoClientsMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?php echo $demoClientsYearlyChange ?>,
                                                yearlyIsUp: <?php echo $demoClientsYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="!getChangePercentage({
                                                monthlyChange: <?php echo $demoClientsMonthlyChange ?>,
                                                monthlyIsUp: <?php echo $demoClientsMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?php echo $demoClientsYearlyChange ?>,
                                                yearlyIsUp: <?php echo $demoClientsYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                        </svg>
                                        <span class="fw-semibold" x-text="getChangePercentage({
                                            monthlyChange: <?php echo $demoClientsMonthlyChange ?>,
                                            monthlyIsUp: <?php echo $demoClientsMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?php echo $demoClientsYearlyChange ?>,
                                            yearlyIsUp: <?php echo $demoClientsYearlyIsUp ? 'true' : 'false' ?>
                                        }).value.toFixed(1) + '%'"></span>
                                    </div>
                                    <div style="font-size: 0.8rem;" class="text-muted" 
                                        x-text="getChangePercentage({
                                            monthlyChange: <?php echo $demoClientsMonthlyChange ?>,
                                            monthlyIsUp: <?php echo $demoClientsMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?php echo $demoClientsYearlyChange ?>,
                                            yearlyIsUp: <?php echo $demoClientsYearlyIsUp ? 'true' : 'false' ?>
                                        }).text">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Active Services Card -->
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-header bg-white border-0 pt-3 pb-0">
                                <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Active Services</h5>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                            </div>
                            
                            <div class="card-body d-flex flex-column justify-content-between p-3">
                                <div class="d-flex justify-content-between align-items-end">
                                    <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                        <span data-plugin="counterup">{{ number_format($activeServicesCount) }}</span>
                                    </h2>
                                    <div class="text-end">
                                        <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                            <?php echo Carbon::now()->format('M Y'); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                        :style="getChangePercentage({
                                            monthlyChange: <?php echo $activeServicesMonthlyChange ?>,
                                            monthlyIsUp: <?php echo $activeServicesMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?php echo $activeServicesYearlyChange ?>,
                                            yearlyIsUp: <?php echo $activeServicesYearlyIsUp ? 'true' : 'false' ?>
                                        }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="getChangePercentage({
                                                monthlyChange: <?php echo $activeServicesMonthlyChange ?>,
                                                monthlyIsUp: <?php echo $activeServicesMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?php echo $activeServicesYearlyChange ?>,
                                                yearlyIsUp: <?php echo $activeServicesYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="!getChangePercentage({
                                                monthlyChange: <?php echo $activeServicesMonthlyChange ?>,
                                                monthlyIsUp: <?php echo $activeServicesMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?php echo $activeServicesYearlyChange ?>,
                                                yearlyIsUp: <?php echo $activeServicesYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                        </svg>
                                        <span class="fw-semibold" x-text="getChangePercentage({
                                            monthlyChange: <?php echo $activeServicesMonthlyChange ?>,
                                            monthlyIsUp: <?php echo $activeServicesMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?php echo $activeServicesYearlyChange ?>,
                                            yearlyIsUp: <?php echo $activeServicesYearlyIsUp ? 'true' : 'false' ?>
                                        }).value.toFixed(1) + '%'"></span>
                                    </div>
                                    <div style="font-size: 0.8rem;" class="text-muted" 
                                        x-text="getChangePercentage({
                                            monthlyChange: <?php echo $activeServicesMonthlyChange ?>,
                                            monthlyIsUp: <?php echo $activeServicesMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?php echo $activeServicesYearlyChange ?>,
                                            yearlyIsUp: <?php echo $activeServicesYearlyIsUp ? 'true' : 'false' ?>
                                        }).text">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            
                <div class="row" style="font-family: 'Poppins', sans-serif;">
                    <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12 mb-3">
                        <x-expired-accounts-chart />
                    </div>

                    <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12 mb-3">
                        <x-user-acquisitions-chart />
                    </div>

                    <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12 mb-3">
                        <x-recent-orders-table />
                    </div>

                    <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12 mb-3">
                        <x-top-services-table />
                    </div>

                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                </div>
                <!-- end employer row -->
            @elseif(auth()->user()->can('Dashboard') && (auth()->user()->hasRole('All Service -Admin') || auth()->user()->hasRole('All Service -Director')))


               <?php
                    // First, define the helper function
                    function calculatePercentageChange($oldValue, $newValue) {
                        if ($oldValue > 0) {
                            return (($newValue - $oldValue) / $oldValue) * 100;
                        } elseif ($newValue > 0) {
                            return 100.0;
                        }
                        return 0.0;
                    }

                    // ==================== TOTAL EMPLOYEES ====================
                    // Current month count
                    $totalEmployeesCount = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereNull('deleted_at')
                        ->count('user_id');

                    // Current month new employees
                    $currentMonthEmployees = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereMonth('created_at', Carbon::now()->month)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->whereNull('deleted_at')
                        ->count('user_id');

                    // Last month new employees
                    $lastMonthEmployees = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                        ->whereYear('created_at', Carbon::now()->subMonth()->year)
                        ->whereNull('deleted_at')
                        ->count('user_id');

                    // Current year new employees
                    $currentYearEmployees = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->whereNull('deleted_at')
                        ->count('user_id');

                    // Last year new employees
                    $lastYearEmployees = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereYear('created_at', Carbon::now()->subYear()->year)
                        ->whereNull('deleted_at')
                        ->count('user_id');

                    // Calculate changes
                    $employeesMonthlyChange = calculatePercentageChange($lastMonthEmployees, $currentMonthEmployees);
                    $employeesMonthlyIsUp = $employeesMonthlyChange >= 0;
                    $employeesYearlyChange = calculatePercentageChange($lastYearEmployees, $currentYearEmployees);
                    $employeesYearlyIsUp = $employeesYearlyChange >= 0;

                    // ==================== TOTAL PROJECTS ====================
                    // Current month count
                    $totalProjectsCount = DB::table('projects')
                                        ->where('organization_id', $organizationId)
                                        ->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)
                                        ->whereNull('deleted_at')
                                        ->count();

                    // Last month count
                    $lastMonthProjectsCount = DB::table('projects')
                                            ->where('organization_id', $organizationId)
                                            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                            ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Current year count
                    $currentYearProjectsCount = DB::table('projects')
                                                ->where('organization_id', $organizationId)
                                                ->whereYear('created_at', Carbon::now()->year)
                                                ->whereNull('deleted_at')
                                                ->count();

                    // Last year count
                    $lastYearProjectsCount = DB::table('projects')
                                            ->where('organization_id', $organizationId)
                                            ->whereYear('created_at', Carbon::now()->subYear()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Calculate changes
                    $projectMonthlyChange = calculatePercentageChange($lastMonthProjectsCount, $totalProjectsCount);
                    $projectMonthlyIsUp = $projectMonthlyChange >= 0;
                    $projectYearlyChange = calculatePercentageChange($lastYearProjectsCount, $currentYearProjectsCount);
                    $projectYearlyIsUp = $projectYearlyChange >= 0;

                    // ==================== TOTAL ASSETS ====================
                    // Current month count
                    $totalAssetsCount = DB::table('asset_registrations')
                                        ->where('organization_id', $organizationId)
                                        ->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)
                                        ->count();

                    // Last month count
                    $lastMonthAssetsCount = DB::table('asset_registrations')
                                            ->where('organization_id', $organizationId)
                                            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                            ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                            ->count();

                    // Current year count
                    $currentYearAssetsCount = DB::table('asset_registrations')
                                            ->where('organization_id', $organizationId)
                                            ->whereYear('created_at', Carbon::now()->year)
                                            ->count();

                    // Last year count
                    $lastYearAssetsCount = DB::table('asset_registrations')
                                            ->where('organization_id', $organizationId)
                                            ->whereYear('created_at', Carbon::now()->subYear()->year)
                                            ->count();

                    // Calculate changes
                    $assetMonthlyChange = calculatePercentageChange($lastMonthAssetsCount, $totalAssetsCount);
                    $assetMonthlyIsUp = $assetMonthlyChange >= 0;
                    $assetYearlyChange = calculatePercentageChange($lastYearAssetsCount, $currentYearAssetsCount);
                    $assetYearlyIsUp = $assetYearlyChange >= 0;

                    // ==================== FUNDRAISED AMOUNT ====================
                    // Current month amount
                    $fundraisedAmount = DB::table('project_fund_sources')
                                        ->join('projects', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                        ->where('projects.organization_id', $organizationId)
                                        ->whereMonth('project_fund_sources.created_at', Carbon::now()->month)
                                        ->whereYear('project_fund_sources.created_at', Carbon::now()->year)
                                        ->sum('fund_source_budget');

                    // Last month amount
                    $lastMonthFundraisedAmount = DB::table('project_fund_sources')
                                                ->join('projects', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                                ->where('projects.organization_id', $organizationId)
                                                ->whereMonth('project_fund_sources.created_at', Carbon::now()->subMonth()->month)
                                                ->whereYear('project_fund_sources.created_at', Carbon::now()->subMonth()->year)
                                                ->sum('fund_source_budget');

                    // Current year amount
                    $currentYearFundraisedAmount = DB::table('project_fund_sources')
                                                ->join('projects', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                                ->where('projects.organization_id', $organizationId)
                                                ->whereYear('project_fund_sources.created_at', Carbon::now()->year)
                                                ->sum('fund_source_budget');

                    // Last year amount
                    $lastYearFundraisedAmount = DB::table('project_fund_sources')
                                                ->join('projects', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                                ->where('projects.organization_id', $organizationId)
                                                ->whereYear('project_fund_sources.created_at', Carbon::now()->subYear()->year)
                                                ->sum('fund_source_budget');

                    // Calculate changes
                    $fundraisedMonthlyChange = calculatePercentageChange($lastMonthFundraisedAmount, $fundraisedAmount);
                    $fundraisedMonthlyIsUp = $fundraisedMonthlyChange >= 0;
                    $fundraisedYearlyChange = calculatePercentageChange($lastYearFundraisedAmount, $currentYearFundraisedAmount);
                    $fundraisedYearlyIsUp = $fundraisedYearlyChange >= 0;
                ?>

                    <div class="row" x-data="{
                        view: 'monthly',
                        getChangePercentage(metric) {
                            if (this.view === 'monthly') {
                                return {
                                    value: Math.abs(metric.monthlyChange),
                                    isUp: metric.monthlyIsUp,
                                    text: 'from last month'
                                };
                            } else {
                                return {
                                    value: Math.abs(metric.yearlyChange),
                                    isUp: metric.yearlyIsUp,
                                    text: 'from last year'
                                };
                            }
                        }
                    }">
                        <!-- View Toggle -->
                        <div class="col-12 mb-3">
                            <div class="btn-group btn-group-sm float-end">
                                <button @click="view = 'monthly'" 
                                        :class="{ 'btn-primary': view === 'monthly', 'btn-outline-primary': view !== 'monthly' }" 
                                        class="btn">
                                    Monthly
                                </button>
                                <button @click="view = 'yearly'" 
                                        :class="{ 'btn-primary': view === 'yearly', 'btn-outline-primary': view !== 'yearly' }" 
                                        class="btn">
                                    Yearly
                                </button>
                            </div>
                        </div>

                        <!-- Total Employees Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Total Employees</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($totalEmployeesCount) ?>' : '<?= number_format($currentYearEmployeesCount) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $employeeMonthlyChange ?>,
                                                monthlyIsUp: <?= $employeeMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $employeeYearlyChange ?>,
                                                yearlyIsUp: <?= $employeeYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $employeeMonthlyChange ?>,
                                                    monthlyIsUp: <?= $employeeMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $employeeYearlyChange ?>,
                                                    yearlyIsUp: <?= $employeeYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $employeeMonthlyChange ?>,
                                                    monthlyIsUp: <?= $employeeMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $employeeYearlyChange ?>,
                                                    yearlyIsUp: <?= $employeeYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $employeeMonthlyChange ?>,
                                                monthlyIsUp: <?= $employeeMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $employeeYearlyChange ?>,
                                                yearlyIsUp: <?= $employeeYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $employeeMonthlyChange ?>,
                                                monthlyIsUp: <?= $employeeMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $employeeYearlyChange ?>,
                                                yearlyIsUp: <?= $employeeYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Projects Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Total Projects</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($totalProjectsCount) ?>' : '<?= number_format($currentYearProjectsCount) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $projectMonthlyChange ?>,
                                                monthlyIsUp: <?= $projectMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $projectYearlyChange ?>,
                                                yearlyIsUp: <?= $projectYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $projectMonthlyChange ?>,
                                                    monthlyIsUp: <?= $projectMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $projectYearlyChange ?>,
                                                    yearlyIsUp: <?= $projectYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $projectMonthlyChange ?>,
                                                    monthlyIsUp: <?= $projectMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $projectYearlyChange ?>,
                                                    yearlyIsUp: <?= $projectYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $projectMonthlyChange ?>,
                                                monthlyIsUp: <?= $projectMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $projectYearlyChange ?>,
                                                yearlyIsUp: <?= $projectYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $projectMonthlyChange ?>,
                                                monthlyIsUp: <?= $projectMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $projectYearlyChange ?>,
                                                yearlyIsUp: <?= $projectYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Assets Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Total Assets</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($totalAssetsCount) ?>' : '<?= number_format($currentYearAssetsCount) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $assetMonthlyChange ?>,
                                                monthlyIsUp: <?= $assetMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $assetYearlyChange ?>,
                                                yearlyIsUp: <?= $assetYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $assetMonthlyChange ?>,
                                                    monthlyIsUp: <?= $assetMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $assetYearlyChange ?>,
                                                    yearlyIsUp: <?= $assetYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $assetMonthlyChange ?>,
                                                    monthlyIsUp: <?= $assetMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $assetYearlyChange ?>,
                                                    yearlyIsUp: <?= $assetYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $assetMonthlyChange ?>,
                                                monthlyIsUp: <?= $assetMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $assetYearlyChange ?>,
                                                yearlyIsUp: <?= $assetYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $assetMonthlyChange ?>,
                                                monthlyIsUp: <?= $assetMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $assetYearlyChange ?>,
                                                yearlyIsUp: <?= $assetYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fundraised Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Fundraised</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($fundraisedAmount) ?>' : '<?= number_format($currentYearFundraisedAmount) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $fundraisedMonthlyChange ?>,
                                                monthlyIsUp: <?= $fundraisedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $fundraisedYearlyChange ?>,
                                                yearlyIsUp: <?= $fundraisedYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $fundraisedMonthlyChange ?>,
                                                    monthlyIsUp: <?= $fundraisedMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $fundraisedYearlyChange ?>,
                                                    yearlyIsUp: <?= $fundraisedYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $fundraisedMonthlyChange ?>,
                                                    monthlyIsUp: <?= $fundraisedMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $fundraisedYearlyChange ?>,
                                                    yearlyIsUp: <?= $fundraisedYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $fundraisedMonthlyChange ?>,
                                                monthlyIsUp: <?= $fundraisedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $fundraisedYearlyChange ?>,
                                                yearlyIsUp: <?= $fundraisedYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $fundraisedMonthlyChange ?>,
                                                monthlyIsUp: <?= $fundraisedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $fundraisedYearlyChange ?>,
                                                yearlyIsUp: <?= $fundraisedYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <div class="row" style="font-family: 'Poppins', sans-serif;">
                    <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12 mb-3">
                        <x-project-charts />
                    </div>

                    <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12 mb-3">
                        <x-asset-value-chart />
                    </div>

                    <div class="container-fluid mb-4"> {{-- Use container-fluid for full width, mt-4 for top margin --}}
                        <div class="row">
                            <div class="col-12"> {{-- This ensures the column spans all 12 Bootstrap grid units (full width) --}}
                                <x-overhead-table />
                            </div>
                        </div>
                    </div>

                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                </div>

            @elseif(auth()->user()->can('Dashboard') && (auth()->user()->hasRole('All Service -Project Manager') || auth()->user()->hasRole('All Service -Monitering and Evaluation')))

                <?php
                    // Helper function to calculate percentage changes
                    function calculatePercentageChange($oldValue, $newValue) {
                        if ($oldValue > 0) {
                            return (($newValue - $oldValue) / $oldValue) * 100;
                        } elseif ($newValue > 0) {
                            return 100.0;
                        }
                        return 0.0;
                    }

                    // ==================== TOTAL PROJECTS ====================
                    // Current month count
                    $totalProjectsCount = DB::table('projects')
                                        ->where('organization_id', $organizationId)
                                        ->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)
                                        ->whereNull('deleted_at')
                                        ->count();

                    // Last month count
                    $lastMonthProjectsCount = DB::table('projects')
                                            ->where('organization_id', $organizationId)
                                            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                            ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Current year count
                    $currentYearProjectsCount = DB::table('projects')
                                                ->where('organization_id', $organizationId)
                                                ->whereYear('created_at', Carbon::now()->year)
                                                ->whereNull('deleted_at')
                                                ->count();

                    // Last year count
                    $lastYearProjectsCount = DB::table('projects')
                                            ->where('organization_id', $organizationId)
                                            ->whereYear('created_at', Carbon::now()->subYear()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Calculate changes
                    $projectMonthlyChange = calculatePercentageChange($lastMonthProjectsCount, $totalProjectsCount);
                    $projectMonthlyIsUp = $projectMonthlyChange >= 0;
                    $projectYearlyChange = calculatePercentageChange($lastYearProjectsCount, $currentYearProjectsCount);
                    $projectYearlyIsUp = $projectYearlyChange >= 0;

                    // ==================== ONGOING PROJECTS ====================
                    // Total ongoing projects
                    $ongoingProjects = DB::table('projects')
                                        ->where('organization_id', $organizationId)
                                        ->where('status', 'IN_PROGRESS')
                                        ->whereNull('deleted_at')
                                        ->count();

                    // Current month new ongoing
                    $currentMonthNewOngoing = DB::table('projects')
                                            ->where('organization_id', $organizationId)
                                            ->where('status', 'IN_PROGRESS')
                                            ->whereMonth('created_at', Carbon::now()->month)
                                            ->whereYear('created_at', Carbon::now()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Last month new ongoing
                    $lastMonthNewOngoing = DB::table('projects')
                                            ->where('organization_id', $organizationId)
                                            ->where('status', 'IN_PROGRESS')
                                            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                            ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Current year new ongoing
                    $currentYearNewOngoing = DB::table('projects')
                                            ->where('organization_id', $organizationId)
                                            ->where('status', 'IN_PROGRESS')
                                            ->whereYear('created_at', Carbon::now()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Last year new ongoing
                    $lastYearNewOngoing = DB::table('projects')
                                        ->where('organization_id', $organizationId)
                                        ->where('status', 'IN_PROGRESS')
                                        ->whereYear('created_at', Carbon::now()->subYear()->year)
                                        ->whereNull('deleted_at')
                                        ->count();

                    // Calculate changes
                    $ongoingMonthlyChange = calculatePercentageChange($lastMonthNewOngoing, $currentMonthNewOngoing);
                    $ongoingMonthlyIsUp = $ongoingMonthlyChange >= 0;
                    $ongoingYearlyChange = calculatePercentageChange($lastYearNewOngoing, $currentYearNewOngoing);
                    $ongoingYearlyIsUp = $ongoingYearlyChange >= 0;

                    // ==================== COMPLETED PROJECTS ====================
                    // Total completed projects
                    $completedProjects = DB::table('projects')
                                        ->where('organization_id', $organizationId)
                                        ->where('status', 'COMPLETED')
                                        ->whereNull('deleted_at')
                                        ->count();

                    // Current month new completed
                    $currentMonthNewCompleted = DB::table('projects')
                                                ->where('organization_id', $organizationId)
                                                ->where('status', 'COMPLETED')
                                                ->whereMonth('updated_at', Carbon::now()->month)
                                                ->whereYear('updated_at', Carbon::now()->year)
                                                ->whereNull('deleted_at')
                                                ->count();

                    // Last month new completed
                    $lastMonthNewCompleted = DB::table('projects')
                                            ->where('organization_id', $organizationId)
                                            ->where('status', 'COMPLETED')
                                            ->whereMonth('updated_at', Carbon::now()->subMonth()->month)
                                            ->whereYear('updated_at', Carbon::now()->subMonth()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Current year new completed
                    $currentYearNewCompleted = DB::table('projects')
                                                ->where('organization_id', $organizationId)
                                                ->where('status', 'COMPLETED')
                                                ->whereYear('updated_at', Carbon::now()->year)
                                                ->whereNull('deleted_at')
                                                ->count();

                    // Last year new completed
                    $lastYearNewCompleted = DB::table('projects')
                                            ->where('organization_id', $organizationId)
                                            ->where('status', 'COMPLETED')
                                            ->whereYear('updated_at', Carbon::now()->subYear()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Calculate changes
                    $completedMonthlyChange = calculatePercentageChange($lastMonthNewCompleted, $currentMonthNewCompleted);
                    $completedMonthlyIsUp = $completedMonthlyChange >= 0;
                    $completedYearlyChange = calculatePercentageChange($lastYearNewCompleted, $currentYearNewCompleted);
                    $completedYearlyIsUp = $completedYearlyChange >= 0;

                    // ==================== FUNDRAISED AMOUNT ====================
                    // Current month amount
                    $fundraisedAmount = DB::table('project_fund_sources')
                                        ->join('projects', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                        ->where('projects.organization_id', $organizationId)
                                        ->whereMonth('project_fund_sources.created_at', Carbon::now()->month)
                                        ->whereYear('project_fund_sources.created_at', Carbon::now()->year)
                                        ->sum('fund_source_budget');

                    // Last month amount
                    $lastMonthFundraisedAmount = DB::table('project_fund_sources')
                                                ->join('projects', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                                ->where('projects.organization_id', $organizationId)
                                                ->whereMonth('project_fund_sources.created_at', Carbon::now()->subMonth()->month)
                                                ->whereYear('project_fund_sources.created_at', Carbon::now()->subMonth()->year)
                                                ->sum('fund_source_budget');

                    // Current year amount
                    $currentYearFundraisedAmount = DB::table('project_fund_sources')
                                                ->join('projects', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                                ->where('projects.organization_id', $organizationId)
                                                ->whereYear('project_fund_sources.created_at', Carbon::now()->year)
                                                ->sum('fund_source_budget');

                    // Last year amount
                    $lastYearFundraisedAmount = DB::table('project_fund_sources')
                                                ->join('projects', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                                ->where('projects.organization_id', $organizationId)
                                                ->whereYear('project_fund_sources.created_at', Carbon::now()->subYear()->year)
                                                ->sum('fund_source_budget');

                    // Calculate changes
                    $fundraisedMonthlyChange = calculatePercentageChange($lastMonthFundraisedAmount, $fundraisedAmount);
                    $fundraisedMonthlyIsUp = $fundraisedMonthlyChange >= 0;
                    $fundraisedYearlyChange = calculatePercentageChange($lastYearFundraisedAmount, $currentYearFundraisedAmount);
                    $fundraisedYearlyIsUp = $fundraisedYearlyChange >= 0;
                ?>

                    <div class="row" x-data="{
                        view: 'monthly',
                        getChangePercentage(metric) {
                            if (this.view === 'monthly') {
                                return {
                                    value: Math.abs(metric.monthlyChange),
                                    isUp: metric.monthlyIsUp,
                                    text: 'from last month'
                                };
                            } else {
                                return {
                                    value: Math.abs(metric.yearlyChange),
                                    isUp: metric.yearlyIsUp,
                                    text: 'from last year'
                                };
                            }
                        },
                        getDisplayValue(metric) {
                            return this.view === 'monthly' ? metric.monthlyValue : metric.yearlyValue;
                        }
                    }">
                        <!-- View Toggle -->
                        <div class="col-12 mb-3">
                            <div class="btn-group btn-group-sm float-end">
                                <button @click="view = 'monthly'" 
                                        :class="{ 'btn-primary': view === 'monthly', 'btn-outline-primary': view !== 'monthly' }" 
                                        class="btn">
                                    Monthly
                                </button>
                                <button @click="view = 'yearly'" 
                                        :class="{ 'btn-primary': view === 'yearly', 'btn-outline-primary': view !== 'yearly' }" 
                                        class="btn">
                                    Yearly
                                </button>
                            </div>
                        </div>

                        <!-- Total Projects Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Total Projects</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($totalProjectsCount) ?>' : '<?= number_format($currentYearProjectsCount) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $projectMonthlyChange ?>,
                                                monthlyIsUp: <?= $projectMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $projectYearlyChange ?>,
                                                yearlyIsUp: <?= $projectYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $projectMonthlyChange ?>,
                                                    monthlyIsUp: <?= $projectMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $projectYearlyChange ?>,
                                                    yearlyIsUp: <?= $projectYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $projectMonthlyChange ?>,
                                                    monthlyIsUp: <?= $projectMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $projectYearlyChange ?>,
                                                    yearlyIsUp: <?= $projectYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $projectMonthlyChange ?>,
                                                monthlyIsUp: <?= $projectMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $projectYearlyChange ?>,
                                                yearlyIsUp: <?= $projectYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $projectMonthlyChange ?>,
                                                monthlyIsUp: <?= $projectMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $projectYearlyChange ?>,
                                                yearlyIsUp: <?= $projectYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ongoing Projects Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Ongoing Projects</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($ongoingProjects) ?>' : '<?= number_format($ongoingProjects) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $ongoingMonthlyChange ?>,
                                                monthlyIsUp: <?= $ongoingMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $ongoingYearlyChange ?>,
                                                yearlyIsUp: <?= $ongoingYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $ongoingMonthlyChange ?>,
                                                    monthlyIsUp: <?= $ongoingMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $ongoingYearlyChange ?>,
                                                    yearlyIsUp: <?= $ongoingYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $ongoingMonthlyChange ?>,
                                                    monthlyIsUp: <?= $ongoingMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $ongoingYearlyChange ?>,
                                                    yearlyIsUp: <?= $ongoingYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $ongoingMonthlyChange ?>,
                                                monthlyIsUp: <?= $ongoingMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $ongoingYearlyChange ?>,
                                                yearlyIsUp: <?= $ongoingYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $ongoingMonthlyChange ?>,
                                                monthlyIsUp: <?= $ongoingMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $ongoingYearlyChange ?>,
                                                yearlyIsUp: <?= $ongoingYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Completed Projects Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Completed Projects</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($completedProjects) ?>' : '<?= number_format($completedProjects) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $completedMonthlyChange ?>,
                                                monthlyIsUp: <?= $completedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $completedYearlyChange ?>,
                                                yearlyIsUp: <?= $completedYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $completedMonthlyChange ?>,
                                                    monthlyIsUp: <?= $completedMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $completedYearlyChange ?>,
                                                    yearlyIsUp: <?= $completedYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $completedMonthlyChange ?>,
                                                    monthlyIsUp: <?= $completedMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $completedYearlyChange ?>,
                                                    yearlyIsUp: <?= $completedYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $completedMonthlyChange ?>,
                                                monthlyIsUp: <?= $completedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $completedYearlyChange ?>,
                                                yearlyIsUp: <?= $completedYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $completedMonthlyChange ?>,
                                                monthlyIsUp: <?= $completedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $completedYearlyChange ?>,
                                                yearlyIsUp: <?= $completedYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fundraised Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Fundraised</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($fundraisedAmount) ?>' : '<?= number_format($currentYearFundraisedAmount) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $fundraisedMonthlyChange ?>,
                                                monthlyIsUp: <?= $fundraisedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $fundraisedYearlyChange ?>,
                                                yearlyIsUp: <?= $fundraisedYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $fundraisedMonthlyChange ?>,
                                                    monthlyIsUp: <?= $fundraisedMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $fundraisedYearlyChange ?>,
                                                    yearlyIsUp: <?= $fundraisedYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $fundraisedMonthlyChange ?>,
                                                    monthlyIsUp: <?= $fundraisedMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $fundraisedYearlyChange ?>,
                                                    yearlyIsUp: <?= $fundraisedYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $fundraisedMonthlyChange ?>,
                                                monthlyIsUp: <?= $fundraisedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $fundraisedYearlyChange ?>,
                                                yearlyIsUp: <?= $fundraisedYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $fundraisedMonthlyChange ?>,
                                                monthlyIsUp: <?= $fundraisedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $fundraisedYearlyChange ?>,
                                                yearlyIsUp: <?= $fundraisedYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <div class="row" style="font-family: 'Poppins', sans-serif;">
                    <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12 mb-3">
                        <x-project-charts />
                    </div>
                    <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12 mb-3">
                        <x-project-value-chart />
                    </div>
                </div>

                <div class="container-fluid mb-4">
                    <div class="row">
                        <div class="col-12"> 
                            <x-recent-projects-update />
                        </div>
                    </div>
                </div>
                
            
            @elseif(auth()->user()->hasRole('All Service -Procurement') && auth()->user()->can('Dashboard'))

                <?php
                    // Helper function to calculate percentage changes
                    function calculatePercentageChange($oldValue, $newValue) {
                        if ($oldValue > 0) {
                            return (($newValue - $oldValue) / $oldValue) * 100;
                        } elseif ($newValue > 0) {
                            return 100.0;
                        }
                        return 0.0;
                    }

                    // ==================== TOTAL ASSETS ====================
                    // Current month count
                    $totalAssetsCount = DB::table('asset_registrations')
                                        ->where('organization_id', $organizationId)
                                        ->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)
                                        ->count();

                    // Last month count
                    $lastMonthAssetsCount = DB::table('asset_registrations')
                                            ->where('organization_id', $organizationId)
                                            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                            ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                            ->count();

                    // Current year count
                    $currentYearAssetsCount = DB::table('asset_registrations')
                                            ->where('organization_id', $organizationId)
                                            ->whereYear('created_at', Carbon::now()->year)
                                            ->count();

                    // Last year count
                    $lastYearAssetsCount = DB::table('asset_registrations')
                                            ->where('organization_id', $organizationId)
                                            ->whereYear('created_at', Carbon::now()->subYear()->year)
                                            ->count();

                    // Calculate changes
                    $assetMonthlyChange = calculatePercentageChange($lastMonthAssetsCount, $totalAssetsCount);
                    $assetMonthlyIsUp = $assetMonthlyChange >= 0;
                    $assetYearlyChange = calculatePercentageChange($lastYearAssetsCount, $currentYearAssetsCount);
                    $assetYearlyIsUp = $assetYearlyChange >= 0;

                    // ==================== PHYSICAL ASSETS ====================
                    // Total physical assets
                    $physicalAssets = DB::table('asset_registrations')
                                    ->where('organization_id', $organizationId)
                                    ->where('asset_type_id', 1)
                                    ->whereNull('deleted_at')
                                    ->count();

                    // Current month new physical assets
                    $currentMonthPhysicalAssets = DB::table('asset_registrations')
                                                ->where('organization_id', $organizationId)
                                                ->where('asset_type_id', 1)
                                                ->whereMonth('created_at', Carbon::now()->month)
                                                ->whereYear('created_at', Carbon::now()->year)
                                                ->whereNull('deleted_at')
                                                ->count();

                    // Last month new physical assets
                    $lastMonthPhysicalAssets = DB::table('asset_registrations')
                                                ->where('organization_id', $organizationId)
                                                ->where('asset_type_id', 1)
                                                ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                                ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                                ->whereNull('deleted_at')
                                                ->count();

                    // Current year new physical assets
                    $currentYearPhysicalAssets = DB::table('asset_registrations')
                                                ->where('organization_id', $organizationId)
                                                ->where('asset_type_id', 1)
                                                ->whereYear('created_at', Carbon::now()->year)
                                                ->whereNull('deleted_at')
                                                ->count();

                    // Last year new physical assets
                    $lastYearPhysicalAssets = DB::table('asset_registrations')
                                            ->where('organization_id', $organizationId)
                                            ->where('asset_type_id', 1)
                                            ->whereYear('created_at', Carbon::now()->subYear()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Calculate changes
                    $physicalMonthlyChange = calculatePercentageChange($lastMonthPhysicalAssets, $currentMonthPhysicalAssets);
                    $physicalMonthlyIsUp = $physicalMonthlyChange >= 0;
                    $physicalYearlyChange = calculatePercentageChange($lastYearPhysicalAssets, $currentYearPhysicalAssets);
                    $physicalYearlyIsUp = $physicalYearlyChange >= 0;

                    // ==================== DIGITAL ASSETS ====================
                    // Total digital assets
                    $digitalAssets = DB::table('asset_registrations')
                                    ->where('organization_id', $organizationId)
                                    ->where('asset_type_id', 2)
                                    ->whereNull('deleted_at')
                                    ->count();

                    // Current month new digital assets
                    $currentMonthDigitalAssets = DB::table('asset_registrations')
                                                ->where('organization_id', $organizationId)
                                                ->where('asset_type_id', 2)
                                                ->whereMonth('created_at', Carbon::now()->month)
                                                ->whereYear('created_at', Carbon::now()->year)
                                                ->whereNull('deleted_at')
                                                ->count();

                    // Last month new digital assets
                    $lastMonthDigitalAssets = DB::table('asset_registrations')
                                            ->where('organization_id', $organizationId)
                                            ->where('asset_type_id', 2)
                                            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                            ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Current year new digital assets
                    $currentYearDigitalAssets = DB::table('asset_registrations')
                                            ->where('organization_id', $organizationId)
                                            ->where('asset_type_id', 2)
                                            ->whereYear('created_at', Carbon::now()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Last year new digital assets
                    $lastYearDigitalAssets = DB::table('asset_registrations')
                                            ->where('organization_id', $organizationId)
                                            ->where('asset_type_id', 2)
                                            ->whereYear('created_at', Carbon::now()->subYear()->year)
                                            ->whereNull('deleted_at')
                                            ->count();

                    // Calculate changes
                    $digitalMonthlyChange = calculatePercentageChange($lastMonthDigitalAssets, $currentMonthDigitalAssets);
                    $digitalMonthlyIsUp = $digitalMonthlyChange >= 0;
                    $digitalYearlyChange = calculatePercentageChange($lastYearDigitalAssets, $currentYearDigitalAssets);
                    $digitalYearlyIsUp = $digitalYearlyChange >= 0;

                    // ==================== ASSET VALUE ====================
                    // Total asset value
                    $assetValue = DB::table('asset_registrations')
                                ->where('organization_id', $organizationId)
                                ->whereNull('deleted_at')
                                ->sum('purchase_cost');

                    // Current month asset value
                    $currentMonthAssetValue = DB::table('asset_registrations')
                                            ->where('organization_id', $organizationId)
                                            ->whereMonth('created_at', Carbon::now()->month)
                                            ->whereYear('created_at', Carbon::now()->year)
                                            ->whereNull('deleted_at')
                                            ->sum('purchase_cost');

                    // Last month asset value
                    $lastMonthAssetValue = DB::table('asset_registrations')
                                        ->where('organization_id', $organizationId)
                                        ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                        ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                        ->whereNull('deleted_at')
                                        ->sum('purchase_cost');

                    // Current year asset value
                    $currentYearAssetValue = DB::table('asset_registrations')
                                            ->where('organization_id', $organizationId)
                                            ->whereYear('created_at', Carbon::now()->year)
                                            ->whereNull('deleted_at')
                                            ->sum('purchase_cost');

                    // Last year asset value
                    $lastYearAssetValue = DB::table('asset_registrations')
                                        ->where('organization_id', $organizationId)
                                        ->whereYear('created_at', Carbon::now()->subYear()->year)
                                        ->whereNull('deleted_at')
                                        ->sum('purchase_cost');

                    // Calculate changes
                    $valueMonthlyChange = calculatePercentageChange($lastMonthAssetValue, $currentMonthAssetValue);
                    $valueMonthlyIsUp = $valueMonthlyChange >= 0;
                    $valueYearlyChange = calculatePercentageChange($lastYearAssetValue, $currentYearAssetValue);
                    $valueYearlyIsUp = $valueYearlyChange >= 0;
                    ?>

                    <div class="row" x-data="{
                        view: 'monthly',
                        getChangePercentage(metric) {
                            if (this.view === 'monthly') {
                                return {
                                    value: Math.abs(metric.monthlyChange),
                                    isUp: metric.monthlyIsUp,
                                    text: 'from last month'
                                };
                            } else {
                                return {
                                    value: Math.abs(metric.yearlyChange),
                                    isUp: metric.yearlyIsUp,
                                    text: 'from last year'
                                };
                            }
                        },
                        getDisplayValue(metric) {
                            return this.view === 'monthly' ? metric.monthlyValue : metric.yearlyValue;
                        }
                    }">
                        <!-- View Toggle -->
                        <div class="col-12 mb-3">
                            <div class="btn-group btn-group-sm float-end">
                                <button @click="view = 'monthly'" 
                                        :class="{ 'btn-primary': view === 'monthly', 'btn-outline-primary': view !== 'monthly' }" 
                                        class="btn">
                                    Monthly
                                </button>
                                <button @click="view = 'yearly'" 
                                        :class="{ 'btn-primary': view === 'yearly', 'btn-outline-primary': view !== 'yearly' }" 
                                        class="btn">
                                    Yearly
                                </button>
                            </div>
                        </div>

                        <!-- Total Assets Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Total Assets</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($totalAssetsCount) ?>' : '<?= number_format($currentYearAssetsCount) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $assetMonthlyChange ?>,
                                                monthlyIsUp: <?= $assetMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $assetYearlyChange ?>,
                                                yearlyIsUp: <?= $assetYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $assetMonthlyChange ?>,
                                                    monthlyIsUp: <?= $assetMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $assetYearlyChange ?>,
                                                    yearlyIsUp: <?= $assetYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $assetMonthlyChange ?>,
                                                    monthlyIsUp: <?= $assetMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $assetYearlyChange ?>,
                                                    yearlyIsUp: <?= $assetYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $assetMonthlyChange ?>,
                                                monthlyIsUp: <?= $assetMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $assetYearlyChange ?>,
                                                yearlyIsUp: <?= $assetYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $assetMonthlyChange ?>,
                                                monthlyIsUp: <?= $assetMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $assetYearlyChange ?>,
                                                yearlyIsUp: <?= $assetYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Physical Assets Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Physical Assets</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($physicalAssets) ?>' : '<?= number_format($physicalAssets) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $physicalMonthlyChange ?>,
                                                monthlyIsUp: <?= $physicalMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $physicalYearlyChange ?>,
                                                yearlyIsUp: <?= $physicalYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $physicalMonthlyChange ?>,
                                                    monthlyIsUp: <?= $physicalMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $physicalYearlyChange ?>,
                                                    yearlyIsUp: <?= $physicalYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $physicalMonthlyChange ?>,
                                                    monthlyIsUp: <?= $physicalMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $physicalYearlyChange ?>,
                                                    yearlyIsUp: <?= $physicalYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $physicalMonthlyChange ?>,
                                                monthlyIsUp: <?= $physicalMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $physicalYearlyChange ?>,
                                                yearlyIsUp: <?= $physicalYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $physicalMonthlyChange ?>,
                                                monthlyIsUp: <?= $physicalMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $physicalYearlyChange ?>,
                                                yearlyIsUp: <?= $physicalYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Digital Assets Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Digital Assets</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($digitalAssets) ?>' : '<?= number_format($digitalAssets) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $digitalMonthlyChange ?>,
                                                monthlyIsUp: <?= $digitalMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $digitalYearlyChange ?>,
                                                yearlyIsUp: <?= $digitalYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $digitalMonthlyChange ?>,
                                                    monthlyIsUp: <?= $digitalMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $digitalYearlyChange ?>,
                                                    yearlyIsUp: <?= $digitalYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $digitalMonthlyChange ?>,
                                                    monthlyIsUp: <?= $digitalMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $digitalYearlyChange ?>,
                                                    yearlyIsUp: <?= $digitalYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $digitalMonthlyChange ?>,
                                                monthlyIsUp: <?= $digitalMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $digitalYearlyChange ?>,
                                                yearlyIsUp: <?= $digitalYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $digitalMonthlyChange ?>,
                                                monthlyIsUp: <?= $digitalMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $digitalYearlyChange ?>,
                                                yearlyIsUp: <?= $digitalYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Asset Value Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Asset Value</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span>Tsh. <span x-text="view === 'monthly' ? '<?= number_format($assetValue) ?>' : '<?= number_format($assetValue) ?>'"></span></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $valueMonthlyChange ?>,
                                                monthlyIsUp: <?= $valueMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $valueYearlyChange ?>,
                                                yearlyIsUp: <?= $valueYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $valueMonthlyChange ?>,
                                                    monthlyIsUp: <?= $valueMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $valueYearlyChange ?>,
                                                    yearlyIsUp: <?= $valueYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $valueMonthlyChange ?>,
                                                    monthlyIsUp: <?= $valueMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $valueYearlyChange ?>,
                                                    yearlyIsUp: <?= $valueYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $valueMonthlyChange ?>,
                                                monthlyIsUp: <?= $valueMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $valueYearlyChange ?>,
                                                yearlyIsUp: <?= $valueYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $valueMonthlyChange ?>,
                                                monthlyIsUp: <?= $valueMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $valueYearlyChange ?>,
                                                yearlyIsUp: <?= $valueYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <div class="row" style="font-family: 'Poppins', sans-serif;">
                    <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12 mb-3">
                        <x-asset-distribution-charts />
                    </div>
                    <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12 mb-3">
                        <x-asset-value-chart />
                    </div>

                        <div class="container-fluid mb-4 mt-4"> {{-- Use container-fluid for full width, mt-4 for top margin --}}
                        <div class="row">
                            <div class="col-12"> {{-- This ensures the column spans all 12 Bootstrap grid units (full width) --}}
                                <x-all-assets-table />
                            </div>
                        </div>
                    </div>
                </div>

            @elseif((auth()->user()->hasRole('All Service -Accountant') || auth()->user()->hasRole('All Service -Chief Accountant')) && auth()->user()->can('Dashboard'))

                <?php
                    function calculatePercentageChange($oldValue, $newValue) {
                        if ($oldValue > 0) {
                            return (($newValue - $oldValue) / $oldValue) * 100;
                        } elseif ($newValue > 0) {
                            return 100.0;
                        }
                        return 0.0;
                    }

                    // ==================== APPROVED ACTIVITIES ====================
                    $approvedStatuses = [
                        'approved by director',
                        'paid complete',
                        'project activity report apploaded',
                        'main activity report aploaded',
                    ];

                    // Total approved activities
                    $approvedActivitiesCount = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $approvedStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Current month approved activities
                    $currentMonthApprovedActivities = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $approvedStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereMonth('project_stage_activities.updated_at', Carbon::now()->month)
                        ->whereYear('project_stage_activities.updated_at', Carbon::now()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Last month approved activities
                    $lastMonthApprovedActivities = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $approvedStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereMonth('project_stage_activities.updated_at', Carbon::now()->subMonth()->month)
                        ->whereYear('project_stage_activities.updated_at', Carbon::now()->subMonth()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Current year approved activities
                    $currentYearApprovedActivities = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $approvedStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereYear('project_stage_activities.updated_at', Carbon::now()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Last year approved activities
                    $lastYearApprovedActivities = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $approvedStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereYear('project_stage_activities.updated_at', Carbon::now()->subYear()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Calculate changes
                    $approvedMonthlyChange = calculatePercentageChange($lastMonthApprovedActivities, $currentMonthApprovedActivities);
                    $approvedMonthlyIsUp = $approvedMonthlyChange >= 0;
                    $approvedYearlyChange = calculatePercentageChange($lastYearApprovedActivities, $currentYearApprovedActivities);
                    $approvedYearlyIsUp = $approvedYearlyChange >= 0;

                    // ==================== PAID REQUESTS ====================
                    $paidStatuses = [
                        'paid complete',
                        'activity report uploaded',
                        'project report uploaded',
                        'main activity report uploaded',
                    ];

                    // Total paid requests
                    $paidRequestsCount = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Current month paid requests
                    $currentMonthPaidRequests = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereMonth('project_stage_activities.updated_at', Carbon::now()->month)
                        ->whereYear('project_stage_activities.updated_at', Carbon::now()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Last month paid requests
                    $lastMonthPaidRequests = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereMonth('project_stage_activities.updated_at', Carbon::now()->subMonth()->month)
                        ->whereYear('project_stage_activities.updated_at', Carbon::now()->subMonth()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Current year paid requests
                    $currentYearPaidRequests = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereYear('project_stage_activities.updated_at', Carbon::now()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Last year paid requests
                    $lastYearPaidRequests = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereYear('project_stage_activities.updated_at', Carbon::now()->subYear()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Calculate changes
                    $paidMonthlyChange = calculatePercentageChange($lastMonthPaidRequests, $currentMonthPaidRequests);
                    $paidMonthlyIsUp = $paidMonthlyChange >= 0;
                    $paidYearlyChange = calculatePercentageChange($lastYearPaidRequests, $currentYearPaidRequests);
                    $paidYearlyIsUp = $paidYearlyChange >= 0;

                    // ==================== UNPAID REQUESTS ====================
                    // Total unpaid requests
                    $unpaidRequestsCount = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereNotIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Current month unpaid requests
                    $currentMonthUnpaidRequests = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereNotIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereMonth('project_stage_activities.created_at', Carbon::now()->month)
                        ->whereYear('project_stage_activities.created_at', Carbon::now()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Last month unpaid requests
                    $lastMonthUnpaidRequests = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereNotIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereMonth('project_stage_activities.created_at', Carbon::now()->subMonth()->month)
                        ->whereYear('project_stage_activities.created_at', Carbon::now()->subMonth()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Current year unpaid requests
                    $currentYearUnpaidRequests = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereNotIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereYear('project_stage_activities.created_at', Carbon::now()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Last year unpaid requests
                    $lastYearUnpaidRequests = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereNotIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereYear('project_stage_activities.created_at', Carbon::now()->subYear()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->count();

                    // Calculate changes
                    $unpaidMonthlyChange = calculatePercentageChange($lastMonthUnpaidRequests, $currentMonthUnpaidRequests);
                    $unpaidMonthlyIsUp = $unpaidMonthlyChange <= 0; // For unpaid, decrease is positive
                    $unpaidYearlyChange = calculatePercentageChange($lastYearUnpaidRequests, $currentYearUnpaidRequests);
                    $unpaidYearlyIsUp = $unpaidYearlyChange <= 0; // For unpaid, decrease is positive

                    // ==================== TOTAL PAID AMOUNT ====================
                    // Total paid amount
                    $totalPaidAmount = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->sum('project_stage_activities.total_budget');

                    // Current month paid amount
                    $currentMonthPaidAmount = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereMonth('project_stage_activities.updated_at', Carbon::now()->month)
                        ->whereYear('project_stage_activities.updated_at', Carbon::now()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->sum('project_stage_activities.total_budget');

                    // Last month paid amount
                    $lastMonthPaidAmount = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereMonth('project_stage_activities.updated_at', Carbon::now()->subMonth()->month)
                        ->whereYear('project_stage_activities.updated_at', Carbon::now()->subMonth()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->sum('project_stage_activities.total_budget');

                    // Current year paid amount
                    $currentYearPaidAmount = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereYear('project_stage_activities.updated_at', Carbon::now()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->sum('project_stage_activities.total_budget');

                    // Last year paid amount
                    $lastYearPaidAmount = DB::table('project_stage_activities')
                        ->join('projects', 'project_stage_activities.project_id', '=', 'projects.project_id')
                        ->whereIn('project_stage_activities.status', $paidStatuses)
                        ->where('projects.organization_id', $organizationId)
                        ->whereYear('project_stage_activities.updated_at', Carbon::now()->subYear()->year)
                        ->whereNull('project_stage_activities.deleted_at')
                        ->sum('project_stage_activities.total_budget');

                    // Calculate changes
                    $amountMonthlyChange = calculatePercentageChange($lastMonthPaidAmount, $currentMonthPaidAmount);
                    $amountMonthlyIsUp = $amountMonthlyChange >= 0;
                    $amountYearlyChange = calculatePercentageChange($lastYearPaidAmount, $currentYearPaidAmount);
                    $amountYearlyIsUp = $amountYearlyChange >= 0;
                ?>

                    <div class="row" x-data="{
                        view: 'monthly',
                        getChangePercentage(metric) {
                            if (this.view === 'monthly') {
                                return {
                                    value: Math.abs(metric.monthlyChange),
                                    isUp: metric.monthlyIsUp,
                                    text: 'from last month'
                                };
                            } else {
                                return {
                                    value: Math.abs(metric.yearlyChange),
                                    isUp: metric.yearlyIsUp,
                                    text: 'from last year'
                                };
                            }
                        },
                        getDisplayValue(metric) {
                            return this.view === 'monthly' ? metric.monthlyValue : metric.yearlyValue;
                        }
                    }">
                        <!-- View Toggle -->
                        <div class="col-12 mb-3">
                            <div class="btn-group btn-group-sm float-end">
                                <button @click="view = 'monthly'" 
                                        :class="{ 'btn-primary': view === 'monthly', 'btn-outline-primary': view !== 'monthly' }" 
                                        class="btn">
                                    Monthly
                                </button>
                                <button @click="view = 'yearly'" 
                                        :class="{ 'btn-primary': view === 'yearly', 'btn-outline-primary': view !== 'yearly' }" 
                                        class="btn">
                                    Yearly
                                </button>
                            </div>
                        </div>

                        <!-- Approved Activities Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Approved Activities</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($approvedActivitiesCount) ?>' : '<?= number_format($currentYearApprovedActivities) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $approvedMonthlyChange ?>,
                                                monthlyIsUp: <?= $approvedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $approvedYearlyChange ?>,
                                                yearlyIsUp: <?= $approvedYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $approvedMonthlyChange ?>,
                                                    monthlyIsUp: <?= $approvedMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $approvedYearlyChange ?>,
                                                    yearlyIsUp: <?= $approvedYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $approvedMonthlyChange ?>,
                                                    monthlyIsUp: <?= $approvedMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $approvedYearlyChange ?>,
                                                    yearlyIsUp: <?= $approvedYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $approvedMonthlyChange ?>,
                                                monthlyIsUp: <?= $approvedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $approvedYearlyChange ?>,
                                                yearlyIsUp: <?= $approvedYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $approvedMonthlyChange ?>,
                                                monthlyIsUp: <?= $approvedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $approvedYearlyChange ?>,
                                                yearlyIsUp: <?= $approvedYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Paid Requests Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Paid Requests</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($paidRequestsCount) ?>' : '<?= number_format($currentYearPaidRequests) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $paidMonthlyChange ?>,
                                                monthlyIsUp: <?= $paidMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $paidYearlyChange ?>,
                                                yearlyIsUp: <?= $paidYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $paidMonthlyChange ?>,
                                                    monthlyIsUp: <?= $paidMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $paidYearlyChange ?>,
                                                    yearlyIsUp: <?= $paidYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $paidMonthlyChange ?>,
                                                    monthlyIsUp: <?= $paidMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $paidYearlyChange ?>,
                                                    yearlyIsUp: <?= $paidYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $paidMonthlyChange ?>,
                                                monthlyIsUp: <?= $paidMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $paidYearlyChange ?>,
                                                yearlyIsUp: <?= $paidYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $paidMonthlyChange ?>,
                                                monthlyIsUp: <?= $paidMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $paidYearlyChange ?>,
                                                yearlyIsUp: <?= $paidYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Unpaid Requests Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Unpaid Requests</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span x-text="view === 'monthly' ? '<?= number_format($unpaidRequestsCount) ?>' : '<?= number_format($currentYearUnpaidRequests) ?>'"></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $unpaidMonthlyChange ?>,
                                                monthlyIsUp: <?= $unpaidMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $unpaidYearlyChange ?>,
                                                yearlyIsUp: <?= $unpaidYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $unpaidMonthlyChange ?>,
                                                    monthlyIsUp: <?= $unpaidMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $unpaidYearlyChange ?>,
                                                    yearlyIsUp: <?= $unpaidYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $unpaidMonthlyChange ?>,
                                                    monthlyIsUp: <?= $unpaidMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $unpaidYearlyChange ?>,
                                                    yearlyIsUp: <?= $unpaidYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $unpaidMonthlyChange ?>,
                                                monthlyIsUp: <?= $unpaidMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $unpaidYearlyChange ?>,
                                                yearlyIsUp: <?= $unpaidYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $unpaidMonthlyChange ?>,
                                                monthlyIsUp: <?= $unpaidMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $unpaidYearlyChange ?>,
                                                yearlyIsUp: <?= $unpaidYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Paid Amount Card -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-header bg-white border-0 pt-3 pb-0">
                                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Total Paid Amount</h5>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                                </div>
                                
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                            <span>Tsh. <span x-text="view === 'monthly' ? '<?= number_format($totalPaidAmount) ?>' : '<?= number_format($currentYearPaidAmount) ?>'"></span></span>
                                        </h2>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                                <?= Carbon::now()->format('M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                            :style="getChangePercentage({
                                                monthlyChange: <?= $amountMonthlyChange ?>,
                                                monthlyIsUp: <?= $amountMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $amountYearlyChange ?>,
                                                yearlyIsUp: <?= $amountYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="getChangePercentage({
                                                    monthlyChange: <?= $amountMonthlyChange ?>,
                                                    monthlyIsUp: <?= $amountMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $amountYearlyChange ?>,
                                                    yearlyIsUp: <?= $amountYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                                x-show="!getChangePercentage({
                                                    monthlyChange: <?= $amountMonthlyChange ?>,
                                                    monthlyIsUp: <?= $amountMonthlyIsUp ? 'true' : 'false' ?>,
                                                    yearlyChange: <?= $amountYearlyChange ?>,
                                                    yearlyIsUp: <?= $amountYearlyIsUp ? 'true' : 'false' ?>
                                                }).isUp">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <span class="fw-semibold" x-text="getChangePercentage({
                                                monthlyChange: <?= $amountMonthlyChange ?>,
                                                monthlyIsUp: <?= $amountMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $amountYearlyChange ?>,
                                                yearlyIsUp: <?= $amountYearlyIsUp ? 'true' : 'false' ?>
                                            }).value.toFixed(1) + '%'"></span>
                                        </div>
                                        <div style="font-size: 0.8rem;" class="text-muted" 
                                            x-text="getChangePercentage({
                                                monthlyChange: <?= $amountMonthlyChange ?>,
                                                monthlyIsUp: <?= $amountMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $amountYearlyChange ?>,
                                                yearlyIsUp: <?= $amountYearlyIsUp ? 'true' : 'false' ?>
                                            }).text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <div class="row">
                    <div class="col-12 col-lg-8 mb-3 d-flex flex-column">

                        {{-- Card 1: Recent Projects Update --}}
                        <div class="card h-100 shadow-sm border-0 mb-3" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-body p-0">
                                <x-recent-projects-update />
                            </div>
                        </div>

                        {{-- Card 2: Payroll Table --}}
                        <div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-body p-0">
                                <x-payroll-table />
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-4 mb-3 d-flex flex-column">

                        {{-- Card 3: Asset Value Chart --}}
                        <div class="card shadow-sm border-0 mb-3" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-body p-0">
                                <x-asset-value-chart />
                            </div>
                        </div>

                        {{-- Card 4: Request Table --}}
                        <div class="card shadow-sm border-0 mb-3" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-body p-0">
                                <x-request-table />
                            </div>
                        </div>

                        {{-- Card 5: Contract Nearly Expired Table --}}
                        <div class="card shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-body p-0">
                                <x-contract-nearly-expired-table />
                            </div>
                        </div>
                    </div>
                </div>
            
            @elseif(auth()->user()->hasRole('All Service -Human Resource') || auth()->user()->hasRole('All Service -Head of Department') && auth()->user()->can('Dashboard'))

                <?php
                    function calculatePercentageChange($oldValue, $newValue) {
                        if ($oldValue > 0) {
                            return (($newValue - $oldValue) / $oldValue) * 100;
                        } elseif ($newValue > 0) {
                            return 100.0;
                        }
                        return 0.0;
                    }

                    // ==================== TOTAL EMPLOYEES ====================
                    // Total employees count
                    $totalEmployeesCount = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereNull('deleted_at')
                        ->count('user_id');

                    // Current month new employees
                    $currentMonthEmployees = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereMonth('created_at', Carbon::now()->month)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->whereNull('deleted_at')
                        ->count('user_id');

                    // Last month new employees
                    $lastMonthEmployees = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                        ->whereYear('created_at', Carbon::now()->subMonth()->year)
                        ->whereNull('deleted_at')
                        ->count('user_id');

                    // Current year new employees
                    $currentYearEmployees = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->whereNull('deleted_at')
                        ->count('user_id');

                    // Last year new employees
                    $lastYearEmployees = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereYear('created_at', Carbon::now()->subYear()->year)
                        ->whereNull('deleted_at')
                        ->count('user_id');

                    // Calculate changes
                    $employeesMonthlyChange = calculatePercentageChange($lastMonthEmployees, $currentMonthEmployees);
                    $employeesMonthlyIsUp = $employeesMonthlyChange >= 0;
                    $employeesYearlyChange = calculatePercentageChange($lastYearEmployees, $currentYearEmployees);
                    $employeesYearlyIsUp = $employeesYearlyChange >= 0;

                    // ==================== DEPARTMENTS ====================
                    // Total departments count (from admin_hierarchies)
                    $departmentsCount = DB::table('admin_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereNull('deleted_at')
                        ->count();
                        
                    $currentMonthDepartments = DB::table('admin_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereMonth('created_at', Carbon::now()->month)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->whereNull('deleted_at')
                        ->count();
                        
                    $lastMonthDepartments = DB::table('admin_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                        ->whereYear('created_at', Carbon::now()->subMonth()->year)
                        ->whereNull('deleted_at')
                        ->count();
                        
                    $currentYearDepartments = DB::table('admin_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->whereNull('deleted_at')
                        ->count();
                        
                    $lastYearDepartments = DB::table('admin_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereYear('created_at', Carbon::now()->subYear()->year)
                        ->whereNull('deleted_at')
                        ->count();

                    // Calculate changes
                    $departmentsMonthlyChange = calculatePercentageChange($lastMonthDepartments, $currentMonthDepartments);
                    $departmentsMonthlyIsUp = $departmentsMonthlyChange >= 0;
                    $departmentsYearlyChange = calculatePercentageChange($lastYearDepartments, $currentYearDepartments);
                    $departmentsYearlyIsUp = $departmentsYearlyChange >= 0;

                    // ==================== RESIGNED EMPLOYEES ====================
                    $resignedStatus = 'LEAVE';

                    // Total resigned employees
                    $resignedEmployeesCount = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->where('status', $resignedStatus)
                        ->whereNull('deleted_at')
                        ->count();

                    // Current month resigned employees
                    $currentMonthResigned = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->where('status', $resignedStatus)
                        ->whereMonth('updated_at', Carbon::now()->month)
                        ->whereYear('updated_at', Carbon::now()->year)
                        ->whereNull('deleted_at')
                        ->count();

                    // Last month resigned employees
                    $lastMonthResigned = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->where('status', $resignedStatus)
                        ->whereMonth('updated_at', Carbon::now()->subMonth()->month)
                        ->whereYear('updated_at', Carbon::now()->subMonth()->year)
                        ->whereNull('deleted_at')
                        ->count();

                    // Current year resigned employees
                    $currentYearResigned = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->where('status', $resignedStatus)
                        ->whereYear('updated_at', Carbon::now()->year)
                        ->whereNull('deleted_at')
                        ->count();

                    // Last year resigned employees
                    $lastYearResigned = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->where('status', $resignedStatus)
                        ->whereYear('updated_at', Carbon::now()->subYear()->year)
                        ->whereNull('deleted_at')
                        ->count();

                    // Calculate changes (for resignations, decrease is positive)
                    $resignedMonthlyChange = calculatePercentageChange($lastMonthResigned, $currentMonthResigned);
                    $resignedMonthlyIsUp = $resignedMonthlyChange <= 0;
                    $resignedYearlyChange = calculatePercentageChange($lastYearResigned, $currentYearResigned);
                    $resignedYearlyIsUp = $resignedYearlyChange <= 0;

                    // ==================== NEW EMPLOYEES ====================
                    // Total new employees (current month)
                    $newEmployeesCount = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereMonth('created_at', Carbon::now()->month)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->whereNull('deleted_at')
                        ->count();

                    // Current month new employees (same as above)
                    $currentMonthNewEmployees = $newEmployeesCount;

                    // Last month new employees
                    $lastMonthNewEmployees = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                        ->whereYear('created_at', Carbon::now()->subMonth()->year)
                        ->whereNull('deleted_at')
                        ->count();

                    // Current year new employees
                    $currentYearNewEmployees = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->whereNull('deleted_at')
                        ->count();

                    // Last year new employees
                    $lastYearNewEmployees = DB::table('user_hierarchies')
                        ->where('organization_id', $organizationId)
                        ->whereYear('created_at', Carbon::now()->subYear()->year)
                        ->whereNull('deleted_at')
                        ->count();

                    // Calculate changes
                    $newEmployeesMonthlyChange = calculatePercentageChange($lastMonthNewEmployees, $currentMonthNewEmployees);
                    $newEmployeesMonthlyIsUp = $newEmployeesMonthlyChange >= 0;
                    $newEmployeesYearlyChange = calculatePercentageChange($lastYearNewEmployees, $currentYearNewEmployees);
                    $newEmployeesYearlyIsUp = $newEmployeesYearlyChange >= 0;

                ?>

                <div class="row" x-data="{
                    view: 'monthly',
                    getChangePercentage(metric) {
                        if (this.view === 'monthly') {
                            return {
                                value: Math.abs(metric.monthlyChange),
                                isUp: metric.monthlyIsUp,
                                text: 'from last month'
                            };
                        } else {
                            return {
                                value: Math.abs(metric.yearlyChange),
                                isUp: metric.yearlyIsUp,
                                text: 'from last year'
                            };
                        }
                    }
                }">
                    <!-- View Toggle -->
                    <div class="col-12 mb-3">
                        <div class="btn-group btn-group-sm float-end">
                            <button @click="view = 'monthly'" 
                                    :class="{ 'btn-primary': view === 'monthly', 'btn-outline-primary': view !== 'monthly' }" 
                                    class="btn">
                                Monthly
                            </button>
                            <button @click="view = 'yearly'" 
                                    :class="{ 'btn-primary': view === 'yearly', 'btn-outline-primary': view !== 'yearly' }" 
                                    class="btn">
                                Yearly
                            </button>
                        </div>
                    </div>

                    <!-- Total Employees Card -->
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-header bg-white border-0 pt-3 pb-0">
                                <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Total Employees</h5>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                            </div>
                            
                            <div class="card-body d-flex flex-column justify-content-between p-3">
                                <div class="d-flex justify-content-between align-items-end">
                                    <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                        <span x-text="view === 'monthly' ? '<?= number_format($totalEmployeesCount) ?>' : '<?= number_format($currentYearEmployees) ?>'"></span>
                                    </h2>
                                    <div class="text-end">
                                        <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                            <?= Carbon::now()->format('M Y') ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                        :style="getChangePercentage({
                                            monthlyChange: <?= $employeesMonthlyChange ?>,
                                            monthlyIsUp: <?= $employeesMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?= $employeesYearlyChange ?>,
                                            yearlyIsUp: <?= $employeesYearlyIsUp ? 'true' : 'false' ?>
                                        }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="getChangePercentage({
                                                monthlyChange: <?= $employeesMonthlyChange ?>,
                                                monthlyIsUp: <?= $employeesMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $employeesYearlyChange ?>,
                                                yearlyIsUp: <?= $employeesYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="!getChangePercentage({
                                                monthlyChange: <?= $employeesMonthlyChange ?>,
                                                monthlyIsUp: <?= $employeesMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $employeesYearlyChange ?>,
                                                yearlyIsUp: <?= $employeesYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                        </svg>
                                        <span class="fw-semibold" x-text="getChangePercentage({
                                            monthlyChange: <?= $employeesMonthlyChange ?>,
                                            monthlyIsUp: <?= $employeesMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?= $employeesYearlyChange ?>,
                                            yearlyIsUp: <?= $employeesYearlyIsUp ? 'true' : 'false' ?>
                                        }).value.toFixed(1) + '%'"></span>
                                    </div>
                                    <div style="font-size: 0.8rem;" class="text-muted" 
                                        x-text="getChangePercentage({
                                            monthlyChange: <?= $employeesMonthlyChange ?>,
                                            monthlyIsUp: <?= $employeesMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?= $employeesYearlyChange ?>,
                                            yearlyIsUp: <?= $employeesYearlyIsUp ? 'true' : 'false' ?>
                                        }).text">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Departments Card -->
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-header bg-white border-0 pt-3 pb-0">
                                <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Departments</h5>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                            </div>
                            
                            <div class="card-body d-flex flex-column justify-content-between p-3">
                                <div class="d-flex justify-content-between align-items-end">
                                    <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                        <span x-text="view === 'monthly' ? '<?= number_format($departmentsCount) ?>' : '<?= number_format($currentYearDepartments) ?>'"></span>
                                    </h2>
                                    <div class="text-end">
                                        <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                            <?= Carbon::now()->format('M Y') ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                        :style="getChangePercentage({
                                            monthlyChange: <?= $departmentsMonthlyChange ?>,
                                            monthlyIsUp: <?= $departmentsMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?= $departmentsYearlyChange ?>,
                                            yearlyIsUp: <?= $departmentsYearlyIsUp ? 'true' : 'false' ?>
                                        }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="getChangePercentage({
                                                monthlyChange: <?= $departmentsMonthlyChange ?>,
                                                monthlyIsUp: <?= $departmentsMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $departmentsYearlyChange ?>,
                                                yearlyIsUp: <?= $departmentsYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="!getChangePercentage({
                                                monthlyChange: <?= $departmentsMonthlyChange ?>,
                                                monthlyIsUp: <?= $departmentsMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $departmentsYearlyChange ?>,
                                                yearlyIsUp: <?= $departmentsYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                        </svg>
                                        <span class="fw-semibold" x-text="getChangePercentage({
                                            monthlyChange: <?= $departmentsMonthlyChange ?>,
                                            monthlyIsUp: <?= $departmentsMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?= $departmentsYearlyChange ?>,
                                            yearlyIsUp: <?= $departmentsYearlyIsUp ? 'true' : 'false' ?>
                                        }).value.toFixed(1) + '%'"></span>
                                    </div>
                                    <div style="font-size: 0.8rem;" class="text-muted" 
                                        x-text="getChangePercentage({
                                            monthlyChange: <?= $departmentsMonthlyChange ?>,
                                            monthlyIsUp: <?= $departmentsMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?= $departmentsYearlyChange ?>,
                                            yearlyIsUp: <?= $departmentsYearlyIsUp ? 'true' : 'false' ?>
                                        }).text">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Resigned Employees Card -->
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-header bg-white border-0 pt-3 pb-0">
                                <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">Resigned Employees</h5>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                            </div>
                            
                            <div class="card-body d-flex flex-column justify-content-between p-3">
                                <div class="d-flex justify-content-between align-items-end">
                                    <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                        <span x-text="view === 'monthly' ? '<?= number_format($resignedEmployeesCount) ?>' : '<?= number_format($currentYearResigned) ?>'"></span>
                                    </h2>
                                    <div class="text-end">
                                        <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                            <?= Carbon::now()->format('M Y') ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                        :style="getChangePercentage({
                                            monthlyChange: <?= $resignedMonthlyChange ?>,
                                            monthlyIsUp: <?= $resignedMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?= $resignedYearlyChange ?>,
                                            yearlyIsUp: <?= $resignedYearlyIsUp ? 'true' : 'false' ?>
                                        }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="getChangePercentage({
                                                monthlyChange: <?= $resignedMonthlyChange ?>,
                                                monthlyIsUp: <?= $resignedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $resignedYearlyChange ?>,
                                                yearlyIsUp: <?= $resignedYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="!getChangePercentage({
                                                monthlyChange: <?= $resignedMonthlyChange ?>,
                                                monthlyIsUp: <?= $resignedMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $resignedYearlyChange ?>,
                                                yearlyIsUp: <?= $resignedYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                        </svg>
                                        <span class="fw-semibold" x-text="getChangePercentage({
                                            monthlyChange: <?= $resignedMonthlyChange ?>,
                                            monthlyIsUp: <?= $resignedMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?= $resignedYearlyChange ?>,
                                            yearlyIsUp: <?= $resignedYearlyIsUp ? 'true' : 'false' ?>
                                        }).value.toFixed(1) + '%'"></span>
                                    </div>
                                    <div style="font-size: 0.8rem;" class="text-muted" 
                                        x-text="getChangePercentage({
                                            monthlyChange: <?= $resignedMonthlyChange ?>,
                                            monthlyIsUp: <?= $resignedMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?= $resignedYearlyChange ?>,
                                            yearlyIsUp: <?= $resignedYearlyIsUp ? 'true' : 'false' ?>
                                        }).text">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- New Employees Card -->
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-header bg-white border-0 pt-3 pb-0">
                                <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 0.95rem;">New Employees</h5>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;" x-text="view.charAt(0).toUpperCase() + view.slice(1)"></p>
                            </div>
                            
                            <div class="card-body d-flex flex-column justify-content-between p-3">
                                <div class="d-flex justify-content-between align-items-end">
                                    <h2 class="fw-bold mb-0" style="color: #015dc4; font-size: 2.2rem;">
                                        <span x-text="view === 'monthly' ? '<?= number_format($newEmployeesCount) ?>' : '<?= number_format($currentYearNewEmployees) ?>'"></span>
                                    </h2>
                                    <div class="text-end">
                                        <span class="badge bg-light text-dark" style="font-size: 0.8rem;">
                                            <?= Carbon::now()->format('M Y') ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex align-items-center" style="font-size: 0.9rem;" 
                                        :style="getChangePercentage({
                                            monthlyChange: <?= $newEmployeesMonthlyChange ?>,
                                            monthlyIsUp: <?= $newEmployeesMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?= $newEmployeesYearlyChange ?>,
                                            yearlyIsUp: <?= $newEmployeesYearlyIsUp ? 'true' : 'false' ?>
                                        }).isUp ? 'color: #0be40b;' : 'color: #dc3545;'">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="getChangePercentage({
                                                monthlyChange: <?= $newEmployeesMonthlyChange ?>,
                                                monthlyIsUp: <?= $newEmployeesMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $newEmployeesYearlyChange ?>,
                                                yearlyIsUp: <?= $newEmployeesYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 4px;"
                                            x-show="!getChangePercentage({
                                                monthlyChange: <?= $newEmployeesMonthlyChange ?>,
                                                monthlyIsUp: <?= $newEmployeesMonthlyIsUp ? 'true' : 'false' ?>,
                                                yearlyChange: <?= $newEmployeesYearlyChange ?>,
                                                yearlyIsUp: <?= $newEmployeesYearlyIsUp ? 'true' : 'false' ?>
                                            }).isUp">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                        </svg>
                                        <span class="fw-semibold" x-text="getChangePercentage({
                                            monthlyChange: <?= $newEmployeesMonthlyChange ?>,
                                            monthlyIsUp: <?= $newEmployeesMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?= $newEmployeesYearlyChange ?>,
                                            yearlyIsUp: <?= $newEmployeesYearlyIsUp ? 'true' : 'false' ?>
                                        }).value.toFixed(1) + '%'"></span>
                                    </div>
                                    <div style="font-size: 0.8rem;" class="text-muted" 
                                        x-text="getChangePercentage({
                                            monthlyChange: <?= $newEmployeesMonthlyChange ?>,
                                            monthlyIsUp: <?= $newEmployeesMonthlyIsUp ? 'true' : 'false' ?>,
                                            yearlyChange: <?= $newEmployeesYearlyChange ?>,
                                            yearlyIsUp: <?= $newEmployeesYearlyIsUp ? 'true' : 'false' ?>
                                        }).text">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-lg-8 mb-3 d-flex flex-column">

                        <div class="card h-100 shadow-sm border-0 mb-3" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-body p-0">
                                 <x-overhead-table />
                            </div>
                        </div>

                        <div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-body p-0">
                                <x-payroll-table />
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-4 mb-3 d-flex flex-column">

                        <div class="card shadow-sm border-0 mb-3" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-body p-0">
                                <x-payroll-trend-chart />
                            </div>
                        </div>

                        <div class="card shadow-sm border-0 mb-3" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-body p-0">
                                <x-request-table />
                            </div>
                        </div>

                        <div class="card shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
                            <div class="card-body p-0">
                                <x-contract-nearly-expired-table />
                            </div>
                        </div>
                    </div>
                </div>

            @elseif(auth()->user()->can('Dashboard') && (auth()->user()->can('Accountant Officer') || auth()->user()->can('Chief Accountant') || auth()->user()->can('Director') || auth()->user()->can('HR Officer')))
                <div class="row">
                <div class="col-md-6 col-xl-2">
                        <div class="card" id="tooltip-container1">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">All Projects</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                                        
                                    if ($organization) {
                                        $total_project = DB::select("SELECT COUNT(project_id) as total_project FROM projects WHERE organization_id = '$organization->organization_id' AND deleted_at IS NULL");
                                    } else {
                                        $total_project = [];
                                    }
                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup"> {{ isset($total_project[0]) ? number_format($total_project[0]->total_project) : 0 }}</span></h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-2">
                        <div class="card" id="tooltip-container2">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container2" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">All Main Activity</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                    if ($organization) {
                                        $total_project_stage_activitie = DB::select("SELECT COUNT(proj_stage_activity_id) as total_project_stage_activitie FROM project_stage_activities INNER JOIN projects ON projects.project_id = project_stage_activities.project_id  WHERE projects.organization_id = '$organization->organization_id' AND  project_stage_activities.is_activity = 'true' AND project_stage_activities.deleted_at IS NULL");
                                    } else {
                                        $total_project_stage_activitie = [];
                                    }
                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_project_stage_activitie[0]) ? number_format($total_project_stage_activitie[0]->total_project_stage_activitie) : 0 }}</span></h2>
                                
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-2">
                        <div class="card" id="tooltip-container3">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">All Sub Activity</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                    if ($organization) {
                                        $total_project_stage_activitie = DB::select("SELECT COUNT(proj_stage_activity_id) as total_project_stage_activitie FROM project_stage_activities INNER JOIN projects ON projects.project_id = project_stage_activities.project_id  WHERE projects.organization_id = '$organization->organization_id'AND  project_stage_activities.is_activity = 'false'  AND project_stage_activities.deleted_at IS NULL");
                                    } else {
                                        $total_project_stage_activitie = [];
                                    }

                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_project_stage_activitie[0]) ? number_format($total_project_stage_activitie[0]->total_project_stage_activitie) : 0 }}</span></h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-2">
                        <div class="card" id="tooltip-container3">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">Pending Request</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                    if ($organization) {
                                        $total_fund_source = DB::select("
                                        SELECT COUNT(project_stage_activities.proj_stage_activity_id) AS total_project_stage_activities
                                        FROM project_stage_activities
                                        INNER JOIN projects ON projects.project_id = project_stage_activities.project_id
                                        INNER JOIN sub_activity_comments ON sub_activity_comments.proj_stage_activity_id = project_stage_activities.proj_stage_activity_id
                                        WHERE projects.organization_id = ?
                                        AND project_stage_activities.is_activity = false
                                        AND sub_activity_comments.status IN (
                                            'APPROVED_BY_PROJECT_MANAGER', 'DENIED_BY_PROJECT_MANAGER',
                                            'APPROVED_BY_HEAD_OF_DEPARTMENT', 'DENIED_BY_HEAD_OF_DEPARTMENT',
                                            'APPROVED_BY_ACCOUNTANT', 'DENIED_BY_ACCOUNTANT',
                                            'APPROVED_BY_CHIEF_ACCOUNTANT', 'DENIED_BY_CHIEF_ACCOUNTANT',
                                            'APPROVED_BY_M&E', 'DENIED_BY_M&E','SUBMITTED'
                                        )
                                        AND sub_activity_comments.deleted_at IS NULL
                                    ", [$organization->organization_id]);
                                    } else {
                                        $total_fund_source = [];
                                    }

                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_fund_source[0]) ? number_format($total_fund_source[0]->total_project_stage_activities) : 0 }}</span></h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-2">
                        <div class="card" id="tooltip-container3">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">Approved Request</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                    if ($organization) {
                                        $total_fund_source = DB::select("
                                        SELECT COUNT(project_stage_activities.proj_stage_activity_id) AS total_project_stage_activities
                                        FROM project_stage_activities
                                        INNER JOIN projects ON projects.project_id = project_stage_activities.project_id
                                        INNER JOIN sub_activity_comments ON sub_activity_comments.proj_stage_activity_id = project_stage_activities.proj_stage_activity_id
                                        WHERE projects.organization_id = ?
                                        AND project_stage_activities.is_activity = false
                                        AND sub_activity_comments.status IN (
                                            'APPROVED_BY_DIRECTOR', 'PAID_COMPLETED','ACTIVITY_REPORT_UPLOADED','PROJECT_REPORT_UPLOADED'
                                        )
                                        AND sub_activity_comments.deleted_at IS NULL
                                    ", [$organization->organization_id]);
                                    } else {
                                        $total_fund_source = [];
                                    }

                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_fund_source[0]) ? number_format($total_fund_source[0]->total_project_stage_activities) : 0 }}</span></h2>
                            </div>
                        </div>
                    </div>
                
                    <div class="col-md-6 col-xl-2">
                        <div class="card" id="tooltip-container3">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">All Fund Source</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                    if ($organization) {
                                        $total_fund_source = DB::select("SELECT COUNT(fund_source_id) as total_fund_source FROM fund_sources WHERE organization_id = '$organization->organization_id' AND deleted_at IS NULL");
                                    } else {
                                        $total_fund_source = [];
                                    }

                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_fund_source[0]) ? number_format($total_fund_source[0]->total_fund_source) : 0 }}</span></h2>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif(auth()->user()->can('Dashboard') && auth()->user()->can('Fund Source'))
                <div class="row">
                    <div class="col-md-6 col-xl-3">
                        <div class="card" id="tooltip-container1">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">All Projects</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                                        
                                    if ($organization) {
                                        $total_project = DB::select("SELECT COUNT(projects.project_id) as total_project FROM projects 
                                        INNER JOIN project_fund_sources ON project_fund_sources.project_id = projects.project_id
                                        WHERE projects.organization_id = '$organization->organization_id' AND project_fund_sources.fund_source_id = '$organization->fund_source_id' AND  projects.deleted_at IS NULL");
                                    } else {
                                        $total_project = [];
                                    }
                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_project[0]) ? number_format($total_project[0]->total_project) : 0 }} </span></h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="card" id="tooltip-container2">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container2" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">All Main Activity</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                    if ($organization) {
                                        $total_project_stage_activitie = DB::select("SELECT COUNT(proj_stage_activity_id) as total_project_stage_activitie FROM project_stage_activities 
                                        INNER JOIN projects ON projects.project_id = project_stage_activities.project_id  
                                        INNER JOIN project_fund_sources ON project_fund_sources.project_id = projects.project_id
                                        WHERE projects.organization_id = '$organization->organization_id' AND project_stage_activities.is_activity = 'true' AND project_fund_sources.fund_source_id = '$organization->fund_source_id' AND project_stage_activities.deleted_at IS NULL");
                                    } else {
                                        $total_project_stage_activitie = [];
                                    }
                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_project_stage_activitie[0]) ? number_format($total_project_stage_activitie[0]->total_project_stage_activitie) : 0 }}</span></h2>
                                
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="card" id="tooltip-container3">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">All Sub Activity</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                    if ($organization) {
                                        $total_project_stage_activitie = DB::select("SELECT COUNT(proj_stage_activity_id) as total_project_stage_activitie FROM project_stage_activities 
                                        INNER JOIN projects ON projects.project_id = project_stage_activities.project_id  
                                        INNER JOIN project_fund_sources ON project_fund_sources.project_id = projects.project_id
                                        WHERE projects.organization_id = '$organization->organization_id'AND  project_stage_activities.is_activity = 'false' AND project_fund_sources.fund_source_id = '$organization->fund_source_id' AND project_stage_activities.deleted_at IS NULL");
                                    } else {
                                        $total_project_stage_activitie = [];
                                    }

                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_project_stage_activitie[0]) ? number_format($total_project_stage_activitie[0]->total_project_stage_activitie) : 0 }}</span></h2>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-xl-3">
                        <div class="card" id="tooltip-container3">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">Pending Request</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 

                                    if ($organization) {
                                        $total_fund_source = DB::select("
                                        SELECT COUNT(project_stage_activities.proj_stage_activity_id) AS total_project_stage_activities
                                        FROM project_stage_activities
                                        INNER JOIN projects ON projects.project_id = project_stage_activities.project_id
                                        INNER JOIN sub_activity_comments ON sub_activity_comments.proj_stage_activity_id = project_stage_activities.proj_stage_activity_id
                                        INNER JOIN project_fund_sources ON project_fund_sources.project_id = projects.project_id
                                        WHERE project_fund_sources.fund_source_id = ? AND projects.organization_id = ?
                                        
                                        AND project_stage_activities.is_activity = false
                                        AND sub_activity_comments.status IN (
                                            'APPROVED_BY_PROJECT_MANAGER', 'DENIED_BY_PROJECT_MANAGER',
                                            'APPROVED_BY_HEAD_OF_DEPARTMENT', 'DENIED_BY_HEAD_OF_DEPARTMENT',
                                            'APPROVED_BY_ACCOUNTANT', 'DENIED_BY_ACCOUNTANT',
                                            'APPROVED_BY_CHIEF_ACCOUNTANT', 'DENIED_BY_CHIEF_ACCOUNTANT',
                                            'APPROVED_BY_M&E', 'DENIED_BY_M&E','SUBMITTED'
                                        )
                                        AND sub_activity_comments.deleted_at IS NULL
                                    ", [$organization->organization_id,$organization->fund_source_id]);
                                    } else {
                                        $total_fund_source = [];
                                    }

                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_fund_source[0]) ? number_format($total_fund_source[0]->total_project_stage_activities) : 0 }}</span></h2>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="row">
                    <div class="col-md-6 col-xl-2">
                        <div class="card" id="tooltip-container3">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">All Users</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                    if ($organization) {
                                        $total_user = DB::select("SELECT COUNT(user_id) as total_user FROM user_hierarchies WHERE organization_id = '$organization->organization_id'");
                                    } else {
                                        $total_user = [];
                                    }
                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_user[0]) ? number_format($total_user[0]->total_user) : 0 }}
                                </span></h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-2">
                        <div class="card" id="tooltip-container1">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">All Projects</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                    if ($organization) {
                                        $total_project = DB::select("SELECT COUNT(project_id) as total_project FROM projects WHERE organization_id = '$organization->organization_id' AND deleted_at IS NULL");
                                    } else {
                                        $total_project = [];
                                    }
                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_project[0]) ? number_format($total_project[0]->total_project) : 0 }}
                                    </span></h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-2">
                        <div class="card" id="tooltip-container2">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container2" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">All Main Activity</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->first(); 
                                    if ($organization) {
                                        $total_project_stage_activitie = DB::select("SELECT COUNT(proj_stage_activity_id) as total_project_stage_activitie FROM project_stage_activities INNER JOIN projects ON projects.project_id = project_stage_activities.project_id  WHERE projects.organization_id = '$organization->organization_id' AND  project_stage_activities.is_activity = 'true' AND project_stage_activities.deleted_at IS NULL");
                                    } else {
                                        $total_project_stage_activitie = [];
                                    }
                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_project_stage_activitie[0]) ? number_format($total_project_stage_activitie[0]->total_project_stage_activitie) : 0 }}</span></h2>
                                
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-2">
                        <div class="card" id="tooltip-container3">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">All Sub Activity</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                    if ($organization) {
                                        $total_project_stage_activitie = DB::select("SELECT COUNT(proj_stage_activity_id) as total_project_stage_activitie FROM project_stage_activities INNER JOIN projects ON projects.project_id = project_stage_activities.project_id  WHERE projects.organization_id = '$organization->organization_id'AND  project_stage_activities.is_activity = 'false'  AND project_stage_activities.deleted_at IS NULL");
                                    } else {
                                        $total_project_stage_activitie = [];
                                    }

                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_project_stage_activitie[0]) ? number_format($total_project_stage_activitie[0]->total_project_stage_activitie) : 0 }}</span></h2>
                            </div>
                        </div>
                    </div>

                   <div class="col-md-6 col-xl-2">
                        <div class="card" id="tooltip-container3">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">Pending Request</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                    if ($organization) {
                                        $total_fund_source = DB::select("
                                        SELECT COUNT(project_stage_activities.proj_stage_activity_id) AS total_project_stage_activities
                                        FROM project_stage_activities
                                        INNER JOIN projects ON projects.project_id = project_stage_activities.project_id
                                        INNER JOIN sub_activity_comments ON sub_activity_comments.proj_stage_activity_id = project_stage_activities.proj_stage_activity_id
                                        WHERE projects.organization_id = ?
                                        AND project_stage_activities.is_activity = false
                                        AND sub_activity_comments.status IN (
                                            'APPROVED_BY_PROJECT_MANAGER', 'DENIED_BY_PROJECT_MANAGER',
                                            'APPROVED_BY_HEAD_OF_DEPARTMENT', 'DENIED_BY_HEAD_OF_DEPARTMENT',
                                            'APPROVED_BY_ACCOUNTANT', 'DENIED_BY_ACCOUNTANT',
                                            'APPROVED_BY_CHIEF_ACCOUNTANT', 'DENIED_BY_CHIEF_ACCOUNTANT',
                                            'APPROVED_BY_M&E', 'DENIED_BY_M&E','SUBMITTED'
                                        )
                                        AND sub_activity_comments.deleted_at IS NULL
                                    ", [$organization->organization_id]);
                                    } else {
                                        $total_fund_source = [];
                                    }

                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_fund_source[0]) ? number_format($total_fund_source[0]->total_project_stage_activities) : 0 }}</span></h2>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-xl-2">
                        <div class="card" id="tooltip-container3">
                            <div class="card-body">
                                <i class="fa fa-info-circle text-muted float-end" data-bs-container="#tooltip-container3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="More Info"></i>
                                <h4 class="mt-0 font-16">Approved Request</h4>
                                <?php 
                                    $user_id = auth()->user()->id;

                                    $organization = DB::table('user_hierarchies')
                                                        ->where('user_id', $user_id)
                                                        ->whereNull('user_hierarchies.deleted_at')
                                                        ->first(); 
                                    if ($organization) {
                                        $total_fund_source = DB::select("
                                        SELECT COUNT(project_stage_activities.proj_stage_activity_id) AS total_project_stage_activities
                                        FROM project_stage_activities
                                        INNER JOIN projects ON projects.project_id = project_stage_activities.project_id
                                        INNER JOIN sub_activity_comments ON sub_activity_comments.proj_stage_activity_id = project_stage_activities.proj_stage_activity_id
                                        WHERE projects.organization_id = ?
                                        AND project_stage_activities.is_activity = false
                                        AND sub_activity_comments.status IN (
                                            'APPROVED_BY_DIRECTOR', 'PAID_COMPLETED','ACTIVITY_REPORT_UPLOADED','PROJECT_REPORT_UPLOADED'
                                        )
                                        AND sub_activity_comments.deleted_at IS NULL
                                    ", [$organization->organization_id]);
                                    } else {
                                        $total_fund_source = [];
                                    }

                                ?>
                                <h2 class="text-primary my-3 text-center"><span data-plugin="counterup">{{ isset($total_fund_source[0]) ? number_format($total_fund_source[0]->total_project_stage_activities) : 0 }}</span></h2>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(auth()->user()->hasRole('All Service -main') && auth()->user()->can('Dashboard'))
            {{-- <div class="row">
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title">Project Vs Activity</h4>
                                <div class="mt-3 chartjs-chart">
                                    <canvas id="project-main-activity-chart" data-colors="#1fa083,#f1556c" height="300"></canvas>
                                </div>
                            </div> <!-- end card-body-->
                        </div> <!-- end card-->
                    </div> <!-- end col -->

                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title">Project Vs Sub Activity</h4>
                                <div class="mt-3 chartjs-chart">
                                    <canvas id="main-activty-sub-chart" data-colors="#4a81d4,#e3eaef" height="300"></canvas>
                                </div>
                            </div>
                        </div> <!-- end card-->
                    </div> <!-- end col -->
                </div> --}}

                

            @endif                     
            </div> 
            <!-- container -->
        </div>
    @endsection


