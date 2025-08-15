<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ProjectStageActivity extends Model
{
    use LogsActivity, HasFactory, SoftDeletes;
    
    /**
    * The table associated with the model.
    *
    * @var string
    */
    protected $table = 'project_stage_activities';

        /**
    * The primary key associated with the table.
    *
    * @var string
    */
    protected $primaryKey = 'proj_stage_activity_id';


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
        'project_id',
        'stage_id',
        'status_id',
        'project_stage_id',
        'activity_name',
        'participant',
        'number_day',
        'total_budget',
        'unit_cost',
        'is_activity',
        'activty_report',
        'upload_type_id',
        'parent_id',
        'project_request_path_id',
        'sequence',
        'permision_name',
        'reallocation_comment',
        'is_published',
        'status',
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
