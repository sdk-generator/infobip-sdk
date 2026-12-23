<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ApiSuppressionType: string
{
    case BOUNCE = 'BOUNCE';
    case COMPLAINT = 'COMPLAINT';
    case OVERQUOTA = 'OVER_QUOTA';
}
