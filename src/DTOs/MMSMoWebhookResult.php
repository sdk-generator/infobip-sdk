<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MMSMoWebhookResult\{Group, Message};
use \InfobipSDK\DTOs\Mms\Resource1\Inbox\Reports\Get\Price;
use \SDKRuntime\Models\DTO;

final class MMSMoWebhookResult extends DTO
{
    public string $applicationId;

    public string $callbackData;

    public string $entityId;

    public string $from;

    public Group $group;

    public Message $message;

    public string $messageId;

    public string $pairedMessageId;

    public Price $price;

    public string $receivedAt;

    public string $to;

    public string $userAgent;
}
