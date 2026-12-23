<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ConfigurationType;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoConfigurationResponse extends DTO
{
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553UseAnswers $answers;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AutoResponseActionV2Response $autoResponse;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553BlockListConfigurationResponse $blockListConfiguration;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ConfigurationType $channel;

    #[Required]
    public string $configurationKey;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553UseConversations $conversations;

    #[Discriminator('type', ['HTTP_FORWARD' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553HttpForwardActionDocs::class, 'MAIL_FORWARD' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MailForwardActionDocs::class, 'PULL' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553PullActionDocs::class, 'SMPP_FORWARD' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553SmppForwardActionDocs::class])]
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553HttpForwardActionDocs|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MailForwardActionDocs|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553PullActionDocs|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553SmppForwardActionDocs $forwarding;

    public string $keyword;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553PlatformDocs $platform;

    public string $username;
}
