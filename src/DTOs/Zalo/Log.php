<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Zalo;

use \InfobipSDK\DTOs\Error;
use \InfobipSDK\DTOs\LogsResponse\{Price, Status};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Log extends DTO
{
    public string $bulkId;

    public string $doneAt;

    public Error $error;

    public string $from;

    public string $mccMnc;

    public string $messageId;

    public Price $price;

    public string $sentAt;

    #[Format('int32')]
    public int $smsCount;

    public Status $status;

    public string $text;

    public string $to;
}
