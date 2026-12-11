<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Whatsapp\Resource1\Senders\BySender\Flows;

final class ByFlowId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'flowId',
        'sender',
    ];

    protected const array VALIDATION = [
        'sender' => [
            'minLength' => 1,
        ],
    ];

    public string $flowId;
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
