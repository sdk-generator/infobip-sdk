<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ApiReport extends DTO
{
    public string $applicationId;

    #[Format('int32')]
    public int $attemptCount;

    public string $bulkId;

    public string $doneAt;

    public string $entityId;

    public Error3 $error;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Price5 $price;

    public string $sentAt;

    public Status4 $status;

    public int $timeToFirstAttempt;

    public string $to;
}
