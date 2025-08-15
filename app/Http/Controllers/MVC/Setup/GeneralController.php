<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Http\Request;
use App\Models\AdminHierarchies;
use App\Models\BatchYears;
use Exception;
use Validator;
use DB;

class GeneralController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    } 

    function randomPassword() {
        $alphabet = "abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < 8; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return implode($pass); //turn the array into a string
    }

    public function getUserOrganizationDetails()
    {
        $user_id = auth()->user()->id;
        
        $userHierarchies = DB::table('user_hierarchies')
                            ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                            ->select('user_hierarchies.organization_id','user_hierarchies.admin_hierarchy_id','organizations.abraviation','user_hierarchies.fund_source_id')
                            ->where('user_hierarchies.user_id',$user_id)
                            ->get();

        if(sizeof($userHierarchies) == 0){
            return response()
                ->json(['error' => 'You are not authorized','statusCode'=> 401]);
        }

        return $userHierarchies;

        //$totalwarrant = DB::select("SELECT COUNT(asset_registration_id) as total_warrant FROM asset_registrations WHERE DATEDIFF(warrant_end_date, CURDATE()) BETWEEN 0 AND 30");
    }

    public function getOrganization($organization_id){

        $organizations = DB::table('organizations')
                                ->select('organizations.*')
                                ->where('organizations.organization_id',$organization_id)
                                ->whereNull('organizations.deleted_at')
                                ->get();

        if(sizeof($organizations) == 0){
            return false;
        }
        return $organizations;
    }

    public function get_shehias()
    {
        try
        {
            $geographicalLocations = DB::select("SELECT s.uuid, s.location_id, s.label FROM geographical_locations z
                                        JOIN geographical_locations r ON r.parent_id=z.location_id
                                        JOIN geographical_locations d ON d.parent_id=r.location_id
                                        JOIN geographical_locations s ON s.parent_id=d.location_id
                                        ");

            return response()->json($geographicalLocations);
        }
        catch (Exception $e)
        {
            return response()
                ->json(['message' => $e->getMessage(),'statusCode'=> 401]);
        }
    }

    public function get_district()
    {
        try
        {
            $geographicalLocations = DB::select("SELECT d.location_id as district_id, d.location_name 
                                        FROM geographical_locations z
                                        JOIN geographical_locations r ON r.parent_id = z.location_id
                                        JOIN geographical_locations d ON d.parent_id = r.location_id
                                        WHERE d.parent_id BETWEEN '100003' AND '100007'");

            return response()->json($geographicalLocations);
        }
        catch (Exception $e)
        {
            return response()
                ->json(['message' => 'Internal Server Error','statusCode'=> 401,'error'=>$e->getMessage()]);
        }
    }

    private function getChildren($parentId)
    {
        $children = DB::table('admin_hierarchies')
                    ->select('admin_hierarchies.*')
                    ->where('parent_id', $parentId)
                    ->whereNull('deleted_at')
                    ->get();

        $grandChildrenHierarchy = [];
        foreach ($children as $parent) {
            $parent->grandChildren = $this->getGrandChildren($parent->admin_hierarchy_id);
            $grandChildrenHierarchy[] = $parent;
        }

        return $grandChildrenHierarchy;
    }

    private function getGrandChildren($parentId)
    {
        $children = DB::table('admin_hierarchies')
                    ->select('admin_hierarchies.*')
                    ->where('parent_id', $parentId)
                    ->get();

        return $children;
    }



}
