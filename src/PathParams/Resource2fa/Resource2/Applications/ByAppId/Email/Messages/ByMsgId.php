<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Resource2fa\Resource2\Applications\ByAppId\Email\Messages;

final class ByMsgId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'appId',
        'msgId',
    ];

    public string $appId;
    public string $msgId;

    public function __construct(string $appId, string $msgId)
    {
        $this->appId = $appId;
        $this->msgId = $msgId;
        $this->validateLevel('request');
    }
}
