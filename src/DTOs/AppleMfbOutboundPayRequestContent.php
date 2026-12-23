<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    AppleMfbOutboundPayRequestContentImages, AppleMfbOutboundPayRequestContentLineItems,
    AppleMfbOutboundPayRequestContentShippingMethods
};
use \InfobipSDK\DTOs\AppleMfbOutboundPayRequestContent\ReceivedMessage;
use \InfobipSDK\Enums\AppleMfbOutboundPayRequestContentType;
use \SDKRuntime\Attributes\{Items, Pattern};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundPayRequestContent extends DTO
{
    public AppleMfbOutboundPayRequestContentType $type;

    public PaymentConfiguration $configuration;

    public AppleMfbOutboundPayRequestContentImages $images;

    #[Items(min: 1, max: 20)]
    public AppleMfbOutboundPayRequestContentLineItems $lineItems;

    public ReceivedMessage $receivedMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;

    public AppleMfbOutboundPayRequestContentShippingMethods $shippingMethods;

    public ApplePayLineItem $total;
}
