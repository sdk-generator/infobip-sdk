<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AppleMbMoConfigurationRequestUnset;
use \InfobipSDK\Enums\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ConfigurationType;
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"unset":{"uniqueItems":true}}}')]
final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553SmsMoConfigurationRequest extends DTO
{
    #[Required]
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ConfigurationType $channel;

    #[Length(min: 0, max: 50)]
    public string $keyword;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AppleMbMoConfigurationRequestUnset $unset;

    #[Pattern('^(?!\\s*$).+'), Length(min: 0, max: 255)]
    public string $username;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AutoResponseActionV2Request $autoResponse;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553BlockListConfigurationRequest $blockListConfiguration;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553UseConversations $conversations;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    #[Discriminator('type', ['HTTP_FORWARD' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553HttpForwardActionDocs::class, 'MAIL_FORWARD' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MailForwardActionDocs::class, 'PULL' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553PullActionDocs::class, 'SMPP_FORWARD' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553SmppForwardActionDocs::class])]
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553HttpForwardActionDocs|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MailForwardActionDocs|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553PullActionDocs|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553SmppForwardActionDocs $forwarding;

    public string $number;

    public string $numberKey;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553PlatformDocs $platform;
}
