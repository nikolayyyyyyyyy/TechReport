<?php

namespace App\Enums;

enum ConditionType: string
{
    case Good = 'good';
    case Problem = 'problem';
    case NeedRepair = 'need_repair';
}
