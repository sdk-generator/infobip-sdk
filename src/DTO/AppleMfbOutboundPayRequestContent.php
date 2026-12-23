<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    AppleMfbOutboundPayRequestContentImages, AppleMfbOutboundPayRequestContentLineItems,
    AppleMfbOutboundPayRequestContentShippingMethods
};
use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\{Items, Pattern};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundPayRequestContent extends DTO
{
    public AppleMfbOutboundMessageContentType $type;

    public PaymentConfiguration $configuration;

    public AppleMfbOutboundPayRequestContentImages $images;

    #[Items(min: 1, max: 20)]
    public AppleMfbOutboundPayRequestContentLineItems $lineItems;

    public AppleMfbOutboundPayRequestContentReceivedMessage $receivedMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;

    public AppleMfbOutboundPayRequestContentShippingMethods $shippingMethods;

    public ApplePayLineItem $total;
}
