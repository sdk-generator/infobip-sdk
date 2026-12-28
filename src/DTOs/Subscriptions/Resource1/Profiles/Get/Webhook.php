<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Get;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Webhook extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $contentType;

    #[Required, Length(min: 0, max: 512)]
    public string $notifyUrl;
}
