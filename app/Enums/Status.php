<?php

namespace App\Enums;

enum Status: string
{
    case active = 'ACTIVE';
    case inactive = 'INACTIVE';
    case suspended = 'SUSPENDED';
    case leaves = 'LEAVE';

    // case denied = 'DENIED';
    case received = 'RECEIVED';
    case sub_activity_report = 'ACTIVITY_REPORT_UPLOADED';
    case activity_report = 'PROJECT_REPORT_UPLOADED';
    case main_activity_report = 'MAIN_ACTIVITY_REPORT_UPLOADED';
    case published = 'PUBLISHED';
    case project_manager_approved = 'APPROVED_BY_PROJECT_MANAGER';
    case project_manager_denied = 'DENIED_BY_PROJECT_MANAGER';
    case head_department_approved = 'APPROVED_BY_HEAD_OF_DEPARTMENT';
    case head_department_denied = 'DENIED_BY_HEAD_OF_DEPARTMENT';
    case accontant_approved = 'APPROVED_BY_ACCOUNTANT';
    case accontant_denied = 'DENIED_BY_ACCOUNTANT';
    case cheif_accon_approved = 'APPROVED_BY_CHIEF_ACCOUNTANT';
    case chief_accon_denied = 'DENIED_BY_CHIEF_ACCOUNTANT';
    case me_approved = 'APPROVED_BY_M&E';
    case me_denied = 'DENIED_BY_M&E';
    case director_approved = 'APPROVED_BY_DIRECTOR';
    case director_denied = 'DENIED_BY_DIRECTOR';
    case finish = 'COMPLETED';
    case in_progress = 'IN_PROGRESS';
    case hr_approved = 'APPROVED_BY_HR';
    case hr_denied = 'DENIED_BY_HR';

    case paid_completed = 'PAID_COMPLETED';
    case assigned = 'ASSIGNED';

    case submitted = 'SUBMITTED';
    case exam_completed = 'EXAM_COMPLETED';
    case scheduled = 'SCHEDULED';
    case selected = 'SELECTED';
    case rejected = 'REJECTED';
    
}