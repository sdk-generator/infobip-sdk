<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8ClickToCallApiMessage extends DTO
{
    public bool $anonymization;

    public string $audioFileUrl;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DeliveryTimeWindow $deliveryTimeWindow;

    #[Required]
    public string $destinationA;

    #[Required]
    public string $destinationB;

    #[Required]
    public string $from;

    public string $fromB;

    public string $language;

    public string $machineDetection;

    #[Format('int32')]
    public int $maxDuration;

    public string $messageId;

    public string $notifyContentType;

    #[Format('int32')]
    public int $notifyContentVersion;

    public string $notifyUrl;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Retry $retry;

    public string $text;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Voice $voice;

    #[Format('int32')]
    public int $warningTime;
}
