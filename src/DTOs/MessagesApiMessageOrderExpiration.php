<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageOrderExpiration extends DTO
{
    #[Length(min: 0, max: 120)]
    public string $description;

    public string $timestamp;
}
