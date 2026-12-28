<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ViberBotContact extends DTO
{
    public string $avatar;

    public string $name;

    public string $phoneNumber;
}
