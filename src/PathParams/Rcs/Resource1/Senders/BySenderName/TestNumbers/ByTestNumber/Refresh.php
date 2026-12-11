<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Rcs\Resource1\Senders\BySenderName\TestNumbers\ByTestNumber;

final class Refresh extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'senderName',
        'testNumber',
    ];

    public string $senderName;
    public string $testNumber;

    public function __construct(string $senderName, string $testNumber)
    {
        $this->senderName = $senderName;
        $this->testNumber = $testNumber;
        $this->validateLevel('request');
    }
}
