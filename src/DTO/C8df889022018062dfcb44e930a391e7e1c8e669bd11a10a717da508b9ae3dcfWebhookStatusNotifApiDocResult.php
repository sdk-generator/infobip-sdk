<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfWebhookStatusNotifApiDocResult extends DTO
{
    #[Required]
    public stdClass $content;

    #[Wire('event')]
    public const string EVENT = 'RESOURCE_REQUEST_STATUS_UPDATE';

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfPlatform $platform;

    #[Required]
    public string $receivedAt;
}
