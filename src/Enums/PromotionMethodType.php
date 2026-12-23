<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PromotionMethodType: string
{
    case OUTDOOR = 'OUTDOOR';
    case POS = 'POS';
    case PRINTModel = 'PRINT';
    case RADIO = 'RADIO';
    case TV = 'TV';
    case WEB = 'WEB';
}
