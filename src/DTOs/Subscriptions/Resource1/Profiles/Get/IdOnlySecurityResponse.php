<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Get;

use \SDKRuntime\Models\DTO;

final class IdOnlySecurityResponse extends DTO
{
    public string $authId;
}
