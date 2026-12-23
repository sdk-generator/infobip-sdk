<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PushConfigurationResponse extends DTO
{
    public bool $androidConfigured;

    public string $id;

    public bool $iosConfigured;

    public string $name;
}
