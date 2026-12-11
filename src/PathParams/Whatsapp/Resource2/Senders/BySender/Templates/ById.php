<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Whatsapp\Resource2\Senders\BySender\Templates;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'sender',
    ];

    public string $id;
    public string $sender;

    public function __construct(string $id, string $sender)
    {
        $this->id = $id;
        $this->sender = $sender;
        $this->validateLevel('request');
    }
}
