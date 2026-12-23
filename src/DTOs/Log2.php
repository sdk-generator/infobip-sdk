<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Log2 extends DTO
{
    public string $bulkId;

    public string $doneAt;

    public Error4 $error;

    public string $from;

    public string $mccMnc;

    public string $messageId;

    public Price6 $price;

    public string $sentAt;

    #[Format('int32')]
    public int $smsCount;

    public Status5 $status;

    public string $text;

    public string $to;
}
