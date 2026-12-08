<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\People\Resource2\ContactInformation\Push\ByPushRegId\Depersonalize;

final class Post extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'AppCode',
    ];
    public const array OPERATION_FIELDS = [
        'header' => [
            'AppCode' => 'AppCode',
        ],
    ];

    public string $AppCode;

    public function __construct(string $AppCode)
    {
        $this->AppCode = $AppCode;
        $this->validateLevel('request');
    }
}
