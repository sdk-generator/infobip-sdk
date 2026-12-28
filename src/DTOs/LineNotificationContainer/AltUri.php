<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineNotificationContainer;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AltUri extends DTO
{
    #[Length(min: 0, max: 1000)]
    public string $desktop;
}
