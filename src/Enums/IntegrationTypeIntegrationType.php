<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum IntegrationTypeIntegrationType: string
{
    case FACEBOOK = 'FACEBOOK';
    case VIBER = 'VIBER';
    case WHATSAPP = 'WHATSAPP';
}
