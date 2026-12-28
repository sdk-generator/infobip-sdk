<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{CallTransferArray, IvrMessageDestinationArray};
use \InfobipSDK\DTOs\AdvancedTtsApiMessage\DeliveryTimeWindow;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class AdvancedTtsApiMessage extends DTO
{
    public string $audioFileUrl;

    #[Format('int32')]
    public int $callTimeout;

    public CallTransferArray $callTransfers;

    #[Length(min: 0, max: 700)]
    public string $callbackData;

    public DeliveryTimeWindow $deliveryTimeWindow;

    #[Required, Length(min: 1)]
    public IvrMessageDestinationArray $destinations;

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

    public Retry $retry;

    #[Format('int32')]
    public int $ringTimeout;

    public string $sendAt;

    public SendingSpeed $sendingSpeed;

    public float $speechRate;

    public string $text;

    #[Format('int32'), Range(min: 1)]
    public int $validityPeriod;

    public Voice $voice;
}
