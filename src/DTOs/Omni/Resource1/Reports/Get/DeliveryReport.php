<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Omni\Resource1\Reports\Get;

use \InfobipSDK\DTOs\Omni\Resource1\Advanced\Post\Status;
use \InfobipSDK\DTOs\Omni\Resource1\Logs\Get\Price;
use \InfobipSDK\Enums\Omni\Resource1\Logs\Get\OmniChannel;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class DeliveryReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public OmniChannel $channel;

    public Contact $contact;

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
