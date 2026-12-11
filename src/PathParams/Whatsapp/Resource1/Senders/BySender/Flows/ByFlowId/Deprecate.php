<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Whatsapp\Resource1\Senders\BySender\Flows\ByFlowId;

final class Deprecate extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'flowId',
        'sender',
    ];

    protected const array VALIDATION = [
        'flowId' => [
            'minLength' => 1,
        ],
        'sender' => [
            'minLength' => 1,
        ],
    ];

    public string $flowId {
        set {
            $this->assigning('flowId', $value);
            $this->flowId = $value;
        }
    }
    public string $sender {
        set {
            $this->assigning('sender', $value);
            $this->sender = $value;
        }
    }

    public function __construct(string $flowId, string $sender)
    {
        $this->flowId = $flowId;
        $this->sender = $sender;
        $this->validateLevel('request');
    }
}
