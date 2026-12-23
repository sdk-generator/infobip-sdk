<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0DeliveryReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $doneAt;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0MessageError $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0Platform $platform;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0MessageStatus $status;

    public string $to;
}
