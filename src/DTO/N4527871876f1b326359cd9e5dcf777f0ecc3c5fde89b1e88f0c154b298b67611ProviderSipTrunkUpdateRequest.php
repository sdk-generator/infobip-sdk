<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PegasusSipTrunkType;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ProviderSipTrunkUpdateRequest extends DTO
{
    #[Format('int32'), Range(max: 1000)]
    public int $channelLimit;

    public bool $internationalCallsAllowed;

    #[Required]
    public string $name;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PegasusSipTrunkType $type;

    #[Discriminator('type', ['CISCO_WEBEX' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CiscoWebexProvider::class, 'FRESHWORKS' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611FreshworksProvider::class, 'GENESYS_CLOUD' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611GenesysCloudProvider::class, 'MICROSOFT_DIRECT_ROUTING' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MicrosoftDirectRoutingProvider::class, 'OPENAI_REALTIME' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611OpenAiProvider::class, 'TWILIO' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611TwilioProvider::class])]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CiscoWebexProvider|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611FreshworksProvider|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611GenesysCloudProvider|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MicrosoftDirectRoutingProvider|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611OpenAiProvider|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611TwilioProvider $provider;
}
