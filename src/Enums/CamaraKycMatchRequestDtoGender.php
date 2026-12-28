<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CamaraKycMatchRequestDtoGender: string
{
    case FEMALE = 'FEMALE';
    case MALE = 'MALE';
    case OTHER = 'OTHER';
}
