<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488DeliveryReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $doneAt;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488MessageError $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488Platform $platform;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488MessageStatus $status;

    public string $to;
}
