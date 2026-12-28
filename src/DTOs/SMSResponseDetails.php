<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Sms\Resource1\Reports\Get\Status;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class SMSResponseDetails extends DTO
{
    #[ResponseOnly]
    public string $messageId;

    #[ResponseOnly]
    public int $smsCount;

    public Status $status;

    #[ResponseOnly]
    public string $to;
}
