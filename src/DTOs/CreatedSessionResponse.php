<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CreatedSessionResponse extends DTO
{
    public string $redirectUrl;

    public string $sessionId;
}
