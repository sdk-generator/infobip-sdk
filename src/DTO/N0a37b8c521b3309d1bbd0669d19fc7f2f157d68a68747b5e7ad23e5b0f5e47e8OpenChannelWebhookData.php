<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class N0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8OpenChannelWebhookData extends DTO
{
    public stdClass $callbackData;

    #[Pattern('')]
    public string $url;
}
