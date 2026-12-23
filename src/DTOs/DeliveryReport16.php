<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\OmniChannel2;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class DeliveryReport16 extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public OmniChannel2 $channel;

    public Contact5 $contact;

    public string $doneAt;

    public Error5 $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Price8 $price;

    public string $sentAt;

    public Status7 $status;

    public string $to;
}
