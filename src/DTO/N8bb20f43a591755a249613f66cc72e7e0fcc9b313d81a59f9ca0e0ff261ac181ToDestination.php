<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181ToDestination extends DTO
{
    #[Length(min: 0, max: 200)]
    public string $messageId;

    #[Required]
    public string $to;
}
