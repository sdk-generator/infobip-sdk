<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Email\Resource1\Logs\Get\{Content, Error, Price, Status};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class EmailLog extends DTO
{
    public string $applicationId;

    public string $bulkId;

    public Content $content;

    public string $doneAt;

    public string $entityId;

    public Error $error;

    public string $from;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Price $price;

    public string $sentAt;

    public Status $status;

    public string $text;

    public string $to;
}
