<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\SeenReports;

use \SDKRuntime\Models\DTO;

final class Contact extends DTO
{
    public string $name;

    public string $parentUserId;

    public string $phoneNumber;

    public string $userId;

    public string $username;
}
