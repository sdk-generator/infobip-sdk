<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\SimpleReport;

enum IntegrationTypeIntegrationType: string
{
    case FACEBOOK = 'FACEBOOK';
    case VIBER = 'VIBER';
    case WHATSAPP = 'WHATSAPP';
}
