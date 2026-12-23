<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class AccountConfigurationRequest extends DTO
{
    #[Pattern(''), Length(min: 0, max: 255)]
    public string $webhookUrl;
}
