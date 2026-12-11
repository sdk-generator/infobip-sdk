<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Whatsapp\Resource1\Senders\BySender\Message\ByMessageId;

final class Read extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'messageId',
        'sender',
    ];

    public string $messageId;
    public string $sender;

    public function __construct(string $messageId, string $sender)
    {
        $this->messageId = $messageId;
        $this->sender = $sender;
        $this->validateLevel('request');
    }
}
