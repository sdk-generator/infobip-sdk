<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ApiAddSuppressionType: string
{
    case BOUNCE = 'BOUNCE';
    case COMPLAINT = 'COMPLAINT';
}
