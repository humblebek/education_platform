<?php

namespace App\Enums;

enum UserCourseStatus: string
{
    case Started = 'started';
    case InProgress = 'in_progress';
    case Completed = 'completed';
}

