<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ApplePayLineItemArray, ApplePayShippingMethodArray};
use \InfobipSDK\Collections\AppleMfbOutboundAuthRequestContent\ImageArray;
use \InfobipSDK\DTOs\AppleMfbOutboundPayRequestContent\ReceivedMessage;
use \InfobipSDK\Enums\AppleMfbOutboundAppClipContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundPayRequestContent extends DTO
{
    #[Required]
    public AppleMfbOutboundAppClipContentType $type;

    public PaymentConfiguration $configuration;

    public ImageArray $images;

    #[Length(min: 1, max: 20)]
    public ApplePayLineItemArray $lineItems;

    #[Required]
    public ReceivedMessage $receivedMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;

    public ApplePayShippingMethodArray $shippingMethods;

    #[Required]
    public ApplePayLineItem $total;
}
