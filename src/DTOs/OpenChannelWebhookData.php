<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class OpenChannelWebhookData extends DTO
{
    public stdClass $callbackData;

    #[Pattern('')]
    public string $url;
}
