<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class AssetRegistration extends Model
{
    use LogsActivity, HasFactory, SoftDeletes;
    
    /**
    * The table associated with the model.
    *
    * @var string
    */
    protected $table = 'asset_registrations';

    /**
    * The primary key associated with the table.
    *
    * @var string
    */
    protected $primaryKey = 'asset_registration_id';


    /**
    * Indicates if the model's ID is not auto-incrementing.
    *
    * @var bool
    */
    public $incrementing = true;


    /**
    * The data type of the auto-incrementing ID.
    *
    * @var string
    */
    protected $keyType = 'integer';

    /**
    * The attributes that are mass assignable.
    *
    * @var array
    */
    protected $fillable = [
        'uuid',
        'serial_number',
        'registration_number',
        'purchase_cost',
        'unit',
        'purchase_date',
        'warrant_end_date',
        'asset_type_id',
        'fund_source_id',
        'vendor_id',
        'asset_id',
        'is_external_device',
        'is_rental',
        'salvage_value',
        'useful_life',
        'depreciation_type_id',
        'has_external_device',
        'project_id',
        'warrant_document',
        'upload_type_id',
        'return_office',
        'return_date',
        'organization_id',
        'asset_description',
        'created_by'
    ];

    /**
    * The attributes that should be mutated to dates.
    *
    * @var array
    */
    protected $dates = ['deleted_at'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logOnly(['*']);
        // Chain fluent methods for configuration options
    }
}
