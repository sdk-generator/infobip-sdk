<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Settings\Resource1\Accounts\ByAccountKey\ApiKeys;

final class ByKey extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'accountKey',
        'key',
    ];

    public string $accountKey;
    public string $key;

    public function __construct(string $accountKey, string $key)
    {
        $this->accountKey = $accountKey;
        $this->key = $key;
        $this->validateLevel('request');
    }
}
