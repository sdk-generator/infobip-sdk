<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PegasusSipTrunkType;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ProviderSipTrunkUpdateRequest extends DTO
{
    #[Format('int32'), Range(max: 1000)]
    public int $channelLimit;

    public bool $internationalCallsAllowed;

    #[Required]
    public string $name;

    public PegasusSipTrunkType $type;

    #[Discriminator('type', ['CISCO_WEBEX' => CiscoWebexProvider::class, 'FRESHWORKS' => FreshworksProvider::class, 'GENESYS_CLOUD' => GenesysCloudProvider::class, 'MICROSOFT_DIRECT_ROUTING' => MicrosoftDirectRoutingProvider::class, 'OPENAI_REALTIME' => OpenAiProvider::class, 'TWILIO' => TwilioProvider::class])]
    public CiscoWebexProvider|FreshworksProvider|GenesysCloudProvider|MicrosoftDirectRoutingProvider|OpenAiProvider|TwilioProvider $provider;
}
