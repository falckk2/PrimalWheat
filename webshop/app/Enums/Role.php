<?php

namespace App\Enums;

enum Role: string
{
    case Consumer = 'consumer';
    case Farmer = 'farmer';
    case Admin = 'admin';
}
