<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\OMNIChannel;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ApiReport2 extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public OMNIChannel $channel;

    public string $doneAt;

    public Error6 $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Price10 $price;

    public string $sentAt;

    public Status8 $status;

    public string $to;
}
