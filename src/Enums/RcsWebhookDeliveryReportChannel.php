<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsWebhookDeliveryReportChannel: string
{
    case MMS = 'MMS';
    case RCS = 'RCS';
    case SMS = 'SMS';
}
