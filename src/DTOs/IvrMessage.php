<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{IvrMessageDestinationArray, StringMap};
use \InfobipSDK\DTOs\IvrMessage\DeliveryTimeWindow;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class IvrMessage extends DTO
{
    #[Format('int32')]
    public int $callTimeout;

    public string $callbackData;

    public DeliveryTimeWindow $deliveryTimeWindow;

    #[Required, Length(min: 1)]
    public IvrMessageDestinationArray $destinations;

    public string $from;

    public string $notifyContentType;

    #[Format('int32')]
    public int $notifyContentVersion;

    public string $notifyUrl;

    public StringMap $parameters;

    #[Format('int32')]
    public int $pause;

    public Retry $retry;

    #[Format('int32')]
    public int $ringTimeout;

    #[Required]
    public string $scenarioId;

    public string $sendAt;

    public SendingSpeed $sendingSpeed;

    #[Format('int32')]
    public int $validityPeriod;
}
