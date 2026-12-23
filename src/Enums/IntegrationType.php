<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum IntegrationType: string
{
    case FACEBOOK = 'FACEBOOK';
    case VIBER = 'VIBER';
    case WHATSAPP = 'WHATSAPP';
}
