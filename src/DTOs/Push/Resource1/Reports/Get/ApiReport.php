<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Push\Resource1\Reports\Get;

use \InfobipSDK\Enums\OMNIChannel;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ApiReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public OMNIChannel $channel;

    public string $doneAt;

    public Error $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Price $price;

    public string $sentAt;

    public Status $status;

    public string $to;
}
