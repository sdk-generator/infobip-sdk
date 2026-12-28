<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Email\Resource1\Logs\Get\Content;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class EmailUnificationLog extends DTO
{
    public string $bulkId;

    public string $campaignReferenceId;

    public Content $content;

    public string $destination;

    public string $doneAt;

    public MessageError $error;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Platform $platform;

    public MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public MessageStatus $status;

    public string $text;
}
