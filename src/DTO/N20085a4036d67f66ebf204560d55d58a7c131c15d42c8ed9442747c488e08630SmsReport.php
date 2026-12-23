<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsReport extends DTO
{
    public string $applicationId;

    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $doneAt;

    public string $entityId;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Error $error;

    public string $from;

    public string $mccMnc;

    public string $messageId;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Price $price;

    public string $sentAt;

    #[Format('int32')]
    public int $smsCount;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Status $status;

    public string $to;
}
