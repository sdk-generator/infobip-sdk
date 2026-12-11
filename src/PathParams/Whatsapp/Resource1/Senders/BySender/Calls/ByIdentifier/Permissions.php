<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Whatsapp\Resource1\Senders\BySender\Calls\ByIdentifier;

final class Permissions extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'identifier',
        'sender',
    ];

    protected const array VALIDATION = [
        'identifier' => [
            'pattern' => '^([0-9]{1,15}|[A-Z]{2}\\..*)$',
        ],
        'sender' => [
            'minLength' => 1,
            'maxLength' => 15,
            'pattern' => '[0-9]+',
        ],
    ];

    public string $identifier {
        set {
            $this->assigning('identifier', $value);
            $this->identifier = $value;
        }
    }
    public string $sender {
        set {
            $this->assigning('sender', $value);
            $this->sender = $value;
        }
    }

    public function __construct(string $identifier, string $sender)
    {
        $this->identifier = $identifier;
        $this->sender = $sender;
        $this->validateLevel('request');
    }
}
