<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PegasusSipTrunkType,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611SipTrunkLocation
};
use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateProviderSipTrunkResponse extends DTO
{
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611BillingPackage $billingPackage;

    #[Format('int32')]
    public int $channelLimit;

    public string $id;

    public bool $internationalCallsAllowed;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611SipTrunkLocation $location;

    public string $name;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611SbcHosts $sbcHosts;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PegasusSipTrunkType $type;

    #[Discriminator('type', ['CISCO_WEBEX' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CiscoWebexProvider::class, 'FRESHWORKS' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611FreshworksProvider::class, 'GENESYS_CLOUD' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611GenesysCloudProvider::class, 'MICROSOFT_DIRECT_ROUTING' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MicrosoftDirectRoutingProvider::class, 'OPENAI_REALTIME' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611OpenAiProvider::class, 'TWILIO' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611TwilioProvider::class])]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CiscoWebexProvider|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611FreshworksProvider|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611GenesysCloudProvider|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MicrosoftDirectRoutingProvider|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611OpenAiProvider|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611TwilioProvider $provider;
}
