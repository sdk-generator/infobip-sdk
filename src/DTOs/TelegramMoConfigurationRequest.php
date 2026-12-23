<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMbMoConfigurationRequestUnset;
use \InfobipSDK\Enums\ConfigurationType;
use \SDKRuntime\Attributes\{Length, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"unset":{"uniqueItems":true}}}')]
final class TelegramMoConfigurationRequest extends DTO
{
    #[Required]
    public ConfigurationType $channel;

    #[Length(min: 0, max: 50)]
    public string $keyword;

    public AppleMbMoConfigurationRequestUnset $unset;

    #[Pattern('^(?!\\s*$).+'), Length(min: 0, max: 255)]
    public string $username;

    public UseConversations $conversations;

    public string $resource;

    public string $resourceKey;
}
