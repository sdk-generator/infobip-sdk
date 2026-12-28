<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\SimpleReport;

enum IntegrationTypeIntegrationType: string
{
    case FACEBOOK = 'FACEBOOK';
    case VIBER = 'VIBER';
    case WHATSAPP = 'WHATSAPP';
}
