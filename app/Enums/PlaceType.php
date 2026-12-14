<?php

namespace App\Enums;

enum PlaceType: string
{
    case Office = 'office';
    case School = 'school';
    case Hospital = 'hospital';
    case House = 'house';
    case Warehouse = 'warehouse';
    case Store = 'store';
    case Factory = 'factory';
    case Laboratory = 'laboratory';
    case DataCenter = 'data_center';
    case Other = 'other';
}
