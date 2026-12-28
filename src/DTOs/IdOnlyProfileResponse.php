<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class IdOnlyProfileResponse extends DTO
{
    public string $profileId;

    public IdOnlySecurityResponse $security;
}
