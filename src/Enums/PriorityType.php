<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PriorityType: string
{
    case SHORTCODE = 'SHORT_CODE';
    case TENDLC = 'TEN_DLC';
    case TFN = 'TFN';
}
