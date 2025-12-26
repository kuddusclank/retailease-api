<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case RETAILER = 'retailer';
    case DELIVERY_PARTNER = 'delivery_partner';
    case CUSTOMER = 'customer';
}
