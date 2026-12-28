<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Pin\Email\Post;

use \SDKRuntime\Models\DTO;

final class EmailStatus extends DTO
{
    public string $description;

    public string $name;
}
