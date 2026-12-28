<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource1\Reports\Get;

use \InfobipSDK\DTOs\Email\Resource1\Logs\Get\{Error, Price, Status};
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

    public Error $error;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Price $price;

    public string $sentAt;

    public Status $status;

    public int $timeToFirstAttempt;

    public string $to;
}
