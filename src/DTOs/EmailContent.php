<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\EmailType;
use \SDKRuntime\Models\DTO;

final class EmailContent extends DTO
{
    public string $email;

    public EmailType $type;
}
