<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey;

final class Actions extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'applicationCode',
        'configurationKey',
    ];

    public string $applicationCode;
    public string $configurationKey;

    public function __construct(string $applicationCode, string $configurationKey)
    {
        $this->applicationCode = $applicationCode;
        $this->configurationKey = $configurationKey;
        $this->validateLevel('request');
    }
}
