<?php

namespace App;

enum UserRole: string {
    case BUYER = 'buyer';
    case SELLER = 'seller';
    case ADMIN = 'admin';
}
