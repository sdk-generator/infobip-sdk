<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Signals\Resource2\Configs\Blocking\ByConfigId\TrustedNumbers;

final class ByPhoneNumber extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'configId',
        'phoneNumber',
    ];

    protected const array VALIDATION = [
        'configId' => [
            'minLength' => 32,
            'maxLength' => 32,
        ],
    ];

    public string $configId {
        set {
            $this->assigning('configId', $value);
            $this->configId = $value;
        }
    }
    public string $phoneNumber;

    public function __construct(string $configId, string $phoneNumber)
    {
        $this->configId = $configId;
        $this->phoneNumber = $phoneNumber;
        $this->validateLevel('request');
    }
}
