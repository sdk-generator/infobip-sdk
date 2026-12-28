<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{RcsMessageInteractionType, RcsWebhookDeliveryReportChannel};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class RcsWebhookDeliveryReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public RcsWebhookDeliveryReportChannel $channel;

    public RcsConversationInfo $conversation;

    public string $doneAt;

    public MessageError $error;

    public RcsMessageInteractionType $interactionType;

    public string $mccMnc;

    public RcsMediaSizeInfo $media;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Platform $platform;

    public RcsDlrMessagePrice $price;

    public string $sender;

    public string $sentAt;

    public MessageStatus $status;

    public string $to;
}
