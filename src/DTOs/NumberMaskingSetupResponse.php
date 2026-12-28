<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class NumberMaskingSetupResponse extends DTO
{
    public string $backupCallbackUrl;

    public string $backupStatusUrl;

    public string $callbackUrl;

    public string $description;

    public string $insertDateTime;

    public string $key;

    public string $name;

    public string $statusUrl;

    public string $updateDateTime;
}
