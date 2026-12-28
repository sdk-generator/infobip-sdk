<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class SmsLogSmsMessageContent extends DTO
{
    public string $bulkId;

    public string $campaignReferenceId;

    public stdClass $content;

    public string $destination;

    public string $doneAt;

    public MessageError $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Platform $platform;

    public MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public MessageStatus $status;
}
