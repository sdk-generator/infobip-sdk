<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class EmailLog extends DTO
{
    public string $applicationId;

    public string $bulkId;

    public Content2 $content;

    public string $doneAt;

    public string $entityId;

    public Error3 $error;

    public string $from;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Price5 $price;

    public string $sentAt;

    public Status4 $status;

    public string $text;

    public string $to;
}
