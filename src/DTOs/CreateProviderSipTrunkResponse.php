<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{PegasusSipTrunkType, SipTrunkLocation};
use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class CreateProviderSipTrunkResponse extends DTO
{
    public BillingPackage $billingPackage;

    #[Format('int32')]
    public int $channelLimit;

    public string $id;

    public bool $internationalCallsAllowed;

    public SipTrunkLocation $location;

    public string $name;

    public SbcHosts $sbcHosts;

    public PegasusSipTrunkType $type;

    #[Discriminator('type', ['CISCO_WEBEX' => CiscoWebexProvider::class, 'FRESHWORKS' => FreshworksProvider::class, 'GENESYS_CLOUD' => GenesysCloudProvider::class, 'MICROSOFT_DIRECT_ROUTING' => MicrosoftDirectRoutingProvider::class, 'OPENAI_REALTIME' => OpenAiProvider::class, 'TWILIO' => TwilioProvider::class])]
    public CiscoWebexProvider|FreshworksProvider|GenesysCloudProvider|MicrosoftDirectRoutingProvider|OpenAiProvider|TwilioProvider $provider;
}
