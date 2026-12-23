<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N322179e48f777ec7fa4be8d16ebc634ba865098b0ae9d513535e196958077f6cNumberMaskingSetupRequest extends DTO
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
