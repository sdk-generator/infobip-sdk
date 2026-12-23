<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class NumberMaskingSetupRequest extends DTO
{
    #[Pattern('')]
    public string $backupCallbackUrl;

    #[Pattern('')]
    public string $backupStatusUrl;

    #[Required, Pattern(''), Length(min: 1)]
    public string $callbackUrl;

    #[Pattern('[a-zA-Z0-9 ]*')]
    public string $description;

    #[Required, Pattern('[a-zA-Z0-9 ]+'), Length(min: 1)]
    public string $name;

    #[Pattern('')]
    public string $statusUrl;
}
