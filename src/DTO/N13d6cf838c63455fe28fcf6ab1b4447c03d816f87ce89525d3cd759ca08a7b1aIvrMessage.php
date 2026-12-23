<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aIvrMessageDestinations, StringMap
};
use \SDKRuntime\Attributes\{Format, Items, Required};
use \SDKRuntime\Models\DTO;

final class N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aIvrMessage extends DTO
{
    #[Format('int32')]
    public int $callTimeout;

    public string $callbackData;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aDeliveryTimeWindow $deliveryTimeWindow;

    #[Required, Items(min: 1)]
    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aIvrMessageDestinations $destinations;

    public string $from;

    public string $notifyContentType;

    #[Format('int32')]
    public int $notifyContentVersion;

    public string $notifyUrl;

    public StringMap $parameters;

    #[Format('int32')]
    public int $pause;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aRetry $retry;

    #[Format('int32')]
    public int $ringTimeout;

    #[Required]
    public string $scenarioId;

    public string $sendAt;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aSendingSpeed $sendingSpeed;

    #[Format('int32')]
    public int $validityPeriod;
}
