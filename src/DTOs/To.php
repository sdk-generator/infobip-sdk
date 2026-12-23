<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class To extends DTO
{
    public string $emailAddress;

    public string $phoneNumber;

    public string $pushRegistrationId;

    public string $whatsAppUserId;
}
