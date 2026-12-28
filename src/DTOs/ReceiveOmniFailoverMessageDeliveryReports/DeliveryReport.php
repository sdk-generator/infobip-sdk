<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOmniFailoverMessageDeliveryReports;

use \InfobipSDK\DTOs\DeliveryReports\Error;
use \InfobipSDK\DTOs\OmniLog\{Price, Status};
use \InfobipSDK\DTOs\SeenReports\Contact;
use \InfobipSDK\Enums\Step\OmniChannel;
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
