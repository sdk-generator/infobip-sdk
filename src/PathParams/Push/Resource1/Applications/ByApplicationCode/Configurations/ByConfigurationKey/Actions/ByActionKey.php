<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\Actions;

final class ByActionKey extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'actionKey',
        'applicationCode',
        'configurationKey',
    ];

    public string $actionKey;
    public string $applicationCode;
    public string $configurationKey;

    public function __construct(string $actionKey, string $applicationCode, string $configurationKey)
    {
        $this->actionKey = $actionKey;
        $this->applicationCode = $applicationCode;
        $this->configurationKey = $configurationKey;
        $this->validateLevel('request');
    }
}
