<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Log extends DTO
{
    public string $applicationId;

    #[ResponseOnly]
    public string $bulkId;

    public string $campaignReferenceId;

    #[ResponseOnly]
    public string $doneAt;

    public string $entityId;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LogError $error;

    #[ResponseOnly]
    public string $from;

    #[ResponseOnly]
    public string $mccMnc;

    #[ResponseOnly]
    public string $messageId;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LogPrice $price;

    #[ResponseOnly]
    public string $sentAt;

    #[ResponseOnly]
    public int $smsCount;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LogStatus $status;

    #[ResponseOnly]
    public string $text;

    #[ResponseOnly]
    public string $to;
}
