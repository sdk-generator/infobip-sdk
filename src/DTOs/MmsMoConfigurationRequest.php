<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMbMoConfigurationRequestUnset;
use \InfobipSDK\Enums\ConfigurationType;
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"unset":{"uniqueItems":true}}}')]
final class MmsMoConfigurationRequest extends DTO
{
    #[Required]
    public ConfigurationType $channel;

    #[Length(min: 0, max: 50)]
    public string $keyword;

    public AppleMbMoConfigurationRequestUnset $unset;

    #[Pattern('^(?!\\s*$).+'), Length(min: 0, max: 255)]
    public string $username;

    public AutoResponseActionV2Request $autoResponse;

    public BlockListConfigurationRequest $blockListConfiguration;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    #[Discriminator('type', ['HTTP_FORWARD' => MmsHttpForwardActionDocs::class, 'PULL' => MmsPullActionDocs::class])]
    public MmsHttpForwardActionDocs|MmsPullActionDocs $forwarding;

    public string $number;

    public string $numberKey;

    public PlatformDocs $platform;
}
