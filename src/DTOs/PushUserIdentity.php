<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PushUserIdentity extends DTO
{
    public string $email;

    public string $externalId;

    public string $phoneNumber;
}
