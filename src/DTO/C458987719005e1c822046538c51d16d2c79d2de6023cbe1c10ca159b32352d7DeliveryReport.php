<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7DeliveryReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $doneAt;

    public C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7MessageError $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7Platform $platform;

    public C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7MessageStatus $status;

    public string $to;
}
