<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AllAssetsTable extends Component
{
    public $assets;
    public $primaryColor;

    public function __construct()
    {
        $this->primaryColor = '#015dc4';
        $this->assets = $this->fetchAssetsData();
    }

    protected function fetchAssetsData()
    {
        // Get organization ID for the current user
        $organizationId = DB::table('user_hierarchies')
            ->where('user_id', Auth::id())
            ->whereNull('deleted_at')
            ->value('organization_id');

        return DB::table('assets')
            ->leftJoin('asset_registrations', 'assets.asset_id', '=', 'asset_registrations.asset_id')
            ->leftJoin('staff_assets', 'asset_registrations.asset_registration_id', '=', 'staff_assets.asset_registration_id')
            ->leftJoin('staffs', 'staff_assets.staff_id', '=', 'staffs.staff_id')
            ->leftJoin('users', 'staffs.user_id', '=', 'users.id')
            ->leftJoin('asset_attachments', function($join) {
                $join->on('asset_registrations.asset_registration_id', '=', 'asset_attachments.asset_registration_id')
                     ->where('asset_attachments.upload_type_id', '=', 
                         DB::table('upload_types')->where('upload_code', 'ASSET_IMAGE')->value('upload_type_id'));
            })
            ->select([
                'assets.asset_id as id',
                DB::raw("CONCAT('AST', LPAD(assets.asset_id::text, 4, '0')) as formatted_id"),
                'assets.asset_name as name',
                DB::raw("CASE WHEN assets.asset_type_id = 1 THEN 'Physical Asset' ELSE 'Digital Asset' END as type"),
                'asset_registrations.purchase_date',
                'asset_registrations.purchase_cost',
                DB::raw("CONCAT(users.first_name, ' ', users.last_name) as assigned_staff"),
                DB::raw("COALESCE(
                    CONCAT('/uploads/assetDocuments/', asset_attachments.file_name), 
                    'assets/adminAssets/img/logo.png'
                ) as image")
            ])
            ->where('assets.organization_id', $organizationId) 
            ->whereNull('assets.deleted_at')
            ->whereNull('asset_registrations.deleted_at')
            ->whereNull('staff_assets.deleted_at')
            ->orderBy('assets.asset_id', 'desc')
            ->get()
            ->map(function ($item) {
                return (array) $item;
            })
            ->toArray();
    }

    public function render()
    {
        return view('components.all-assets-table', [
            'primaryColor' => $this->primaryColor,
            'assets' => $this->assets,
        ]);
    }
}