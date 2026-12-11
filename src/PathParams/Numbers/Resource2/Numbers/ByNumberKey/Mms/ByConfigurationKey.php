<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Numbers\Resource2\Numbers\ByNumberKey\Mms;

final class ByConfigurationKey extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'configurationKey',
        'numberKey',
    ];

    public string $configurationKey;
    public string $numberKey;

    public function __construct(string $configurationKey, string $numberKey)
    {
        $this->configurationKey = $configurationKey;
        $this->numberKey = $numberKey;
        $this->validateLevel('request');
    }
}
