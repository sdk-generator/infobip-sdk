<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630DeliveryReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $doneAt;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630MessageError $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Platform $platform;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630MessageStatus $status;

    public string $to;
}
