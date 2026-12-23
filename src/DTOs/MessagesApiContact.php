<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MessagesApiContact extends DTO
{
    public string $name;

    public string $parentUserId;

    public string $phoneNumber;

    public string $userId;

    public string $username;
}
