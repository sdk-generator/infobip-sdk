<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{MMSMoWebhookResultGroup, MMSMoWebhookResultMessage};
use \SDKRuntime\Models\DTO;

final class MMSMoWebhookResult extends DTO
{
    public string $applicationId;

    public string $callbackData;

    public string $entityId;

    public string $from;

    public MMSMoWebhookResultGroup $group;

    public MMSMoWebhookResultMessage $message;

    public string $messageId;

    public string $pairedMessageId;

    public Price9 $price;

    public string $receivedAt;

    public string $to;

    public string $userAgent;
}
