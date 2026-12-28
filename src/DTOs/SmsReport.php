<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Sms\Resource1\Reports\Get\{Error, Price, Status};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class SmsReport extends DTO
{
    public string $applicationId;

    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $doneAt;

    public string $entityId;

    public Error $error;

    public string $from;

    public string $mccMnc;

    public string $messageId;

    public Price $price;

    public string $sentAt;

    #[Format('int32')]
    public int $smsCount;

    public Status $status;

    public string $to;
}
