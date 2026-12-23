<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{IvrMessageDestinations, StringMap};
use \SDKRuntime\Attributes\{Format, Items, Required};
use \SDKRuntime\Models\DTO;

final class IvrMessage extends DTO
{
    #[Format('int32')]
    public int $callTimeout;

    public string $callbackData;

    public DeliveryTimeWindow $deliveryTimeWindow;

    #[Required, Items(min: 1)]
    public IvrMessageDestinations $destinations;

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
