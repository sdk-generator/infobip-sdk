<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{PegasusSipTrunkType, SipTrunkLocation};
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class ProviderSipTrunkRequest extends DTO
{
    #[Required]
    public BillingPackage $billingPackage;

    #[Required, Format('int32'), Range(max: 1000)]
    public int $channelLimit;

    public bool $internationalCallsAllowed;

    public SipTrunkLocation $location;

    #[Required, Length(min: 0, max: 128)]
    public string $name;

    #[Required]
    public PegasusSipTrunkType $type;

    #[Discriminator('type', ['CISCO_WEBEX' => CiscoWebexProvider::class, 'FRESHWORKS' => FreshworksProvider::class, 'GENESYS_CLOUD' => GenesysCloudProvider::class, 'MICROSOFT_DIRECT_ROUTING' => MicrosoftDirectRoutingProvider::class, 'OPENAI_REALTIME' => OpenAiProvider::class, 'TWILIO' => TwilioProvider::class]), Required]
    public CiscoWebexProvider|FreshworksProvider|GenesysCloudProvider|MicrosoftDirectRoutingProvider|OpenAiProvider|TwilioProvider $provider;

    public bool $tls;
}
