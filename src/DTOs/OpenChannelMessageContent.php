<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class OpenChannelMessageContent extends DTO
{
    #[Discriminator('type', ['AUDIO' => OpenChannelAudioMessageBody::class, 'FILE' => OpenChannelFileMessageBody::class, 'IMAGE' => OpenChannelImageMessageBody::class, 'JSON' => OpenChannelJsonMessageBody::class, 'TEXT' => OpenChannelTextMessageBody::class]), Required]
    public OpenChannelAudioMessageBody|OpenChannelFileMessageBody|OpenChannelImageMessageBody|OpenChannelJsonMessageBody|OpenChannelTextMessageBody $body;
}
