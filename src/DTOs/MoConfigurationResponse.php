<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ConfigurationType;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class MoConfigurationResponse extends DTO
{
    public UseAnswers $answers;

    public AutoResponseActionV2Response $autoResponse;

    public BlockListConfigurationResponse $blockListConfiguration;

    public ConfigurationType $channel;

    #[Required]
    public string $configurationKey;

    public UseConversations $conversations;

    #[Discriminator('type', ['HTTP_FORWARD' => HttpForwardActionDocs::class, 'MAIL_FORWARD' => MailForwardActionDocs::class, 'PULL' => PullActionDocs::class, 'SMPP_FORWARD' => SmppForwardActionDocs::class])]
    public HttpForwardActionDocs|MailForwardActionDocs|PullActionDocs|SmppForwardActionDocs $forwarding;

    public string $keyword;

    public PlatformDocs $platform;

    public string $username;
}
