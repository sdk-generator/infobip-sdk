<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Channel;

/**
 * The channel used to deliver a message. This property will be present only if the original message was sent with the failover option defined. The property will be included in the delivery report for the original RCS message and for the failover message (in case the failover was triggered).
 *
 * Used by:
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.RcsWebhookDeliveryReport.Channel
 */
enum DeliveryReportEnum: string
{
    case MMS = 'MMS';
    case RCS = 'RCS';
    case SMS = 'SMS';
}
