<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(PermissionSeeder::class);
        $this->call(AdminUserSeeder::class);
        $this->call(FundSourceTypeInfo::class);
        $this->call(ProjectTypeInfo::class);
        $this->call(StageInfo::class);
        $this->call(StatusInfo::class);
        $this->call(StageStatusInfo::class);
        $this->call(UploadTypeInfo::class);
        $this->call(EmploymentTypeInfo::class);
        $this->call(EducationLevelInfo::class);
        $this->call(LeaveTypeInfo::class);
        $this->call(LeaveConditionsInfo::class);
        $this->call(LeavePathInfo::class);
        $this->call(AdvanceSalaryPathInfo::class);
        $this->call(PaymentTypeInfo::class);
        $this->call(DefaultHealthServiceFundInfo::class);
        $this->call(DefaultSocialServiceFundInfo::class);
        $this->call(DefaultFundSourceInfo::class);
        $this->call(DefaultSalaryScalesInfo::class);
        $this->call(RelationshipInfo::class);
        $this->call(AssetTypeInfo::class);
        $this->call(DefaultDepreciationTypeInfo::class);
        $this->call(ProjectServiceRoleSeeder::class);
        $this->call(HrServiceRoleSeeder::class);
        $this->call(AssetServiceRoleSeeder::class);
        $this->call(AllServiceRoleSeeder::class);
        $this->call(AssetAndProjectServiceRoleSeeder::class);
        $this->call(HrAndAssetServiceRoleSeeder::class);
        $this->call(ProjectAndHrServiceRoleSeeder::class);
        $this->call(DefaultAdminHierarchInfo::class);
        $this->call(DefaultProjectTypeInfo::class);
        $this->call(DefaultProjectInfo::class);
        $this->call(AssetAndProjectServiceFundSourceSeeder::class);
        

        // for the current situation
        // $this->call(NewPermissionSeeder::class);
        // $this->call(ProjectAndHrServiceRoleAddPermisionSeeder::class);
        // $this->call(AdminPermisionSeeder::class);
        
        
        

        

        
        
        
        

        

        
        
        
    }
}
