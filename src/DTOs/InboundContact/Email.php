<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\InboundContact;

use \SDKRuntime\Models\DTO;

final class Email extends DTO
{
    public string $email;

    public string $type;
}
