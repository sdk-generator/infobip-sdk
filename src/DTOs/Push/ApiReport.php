<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Push;

use \InfobipSDK\DTOs\ApiReportsResponse\{Error, Price, Status};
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
