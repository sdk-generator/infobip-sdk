<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class WebhookStatusNotifApiDocResult extends DTO
{
    #[Required]
    public stdClass $content;

    #[Wire('event')]
    public const string EVENT = 'RESOURCE_REQUEST_STATUS_UPDATE';

    public Platform6 $platform;

    #[Required]
    public string $receivedAt;
}
