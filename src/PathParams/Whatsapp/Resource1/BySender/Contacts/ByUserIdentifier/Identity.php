<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Whatsapp\Resource1\BySender\Contacts\ByUserIdentifier;

final class Identity extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'sender',
        'userIdentifier',
    ];

    public string $sender;
    public string $userIdentifier;

    public function __construct(string $sender, string $userIdentifier)
    {
        $this->sender = $sender;
        $this->userIdentifier = $userIdentifier;
        $this->validateLevel('request');
    }
}
