<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8AdvancedTtsApiMessageCallTransfers,
    N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8AdvancedTtsApiMessageDestinations
};
use \SDKRuntime\Attributes\{Format, Items, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8AdvancedTtsApiMessage extends DTO
{
    public string $audioFileUrl;

    #[Format('int32')]
    public int $callTimeout;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8AdvancedTtsApiMessageCallTransfers $callTransfers;

    #[Length(min: 0, max: 700)]
    public string $callbackData;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DeliveryTimeWindow $deliveryTimeWindow;

    #[Required, Items(min: 1)]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8AdvancedTtsApiMessageDestinations $destinations;

    #[Format('int32')]
    public int $dtmfTimeout;

    public string $from;

    public string $language;

    public string $machineDetection;

    #[Format('int32')]
    public int $maxDtmf;

    public string $notifyContentType;

    #[Format('int32')]
    public int $notifyContentVersion;

    public string $notifyUrl;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $pause;

    public string $repeatDtmf;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Retry $retry;

    #[Format('int32')]
    public int $ringTimeout;

    public string $sendAt;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SendingSpeed $sendingSpeed;

    public float $speechRate;

    public string $text;

    #[Format('int32'), Range(min: 1)]
    public int $validityPeriod;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Voice $voice;
}
