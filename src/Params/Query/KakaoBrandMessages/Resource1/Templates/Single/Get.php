<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\KakaoBrandMessages\Resource1\Templates\Single;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'templateCode',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'sender' => 'sender',
            'senderGroup' => 'senderGroup',
            'templateCode' => 'templateCode',
        ],
    ];

    protected const array VALIDATION = [
        'sender' => [
            'minLength' => 1,
            'maxLength' => 40,
        ],
        'senderGroup' => [
            'minLength' => 1,
            'maxLength' => 40,
        ],
        'templateCode' => [
            'minLength' => 1,
            'maxLength' => 50,
        ],
    ];

    public ?string $sender {
        set {
            $this->assigning('sender', $value);
            $this->sender = $value;
        }
    }
    public ?string $senderGroup {
        set {
            $this->assigning('senderGroup', $value);
            $this->senderGroup = $value;
        }
    }
    public string $templateCode {
        set {
            $this->assigning('templateCode', $value);
            $this->templateCode = $value;
        }
    }

    public function __construct(string $templateCode, string|null|\SDKGenerator\Runtime\Omitted $sender = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $senderGroup = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($sender !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sender = $sender;
        }
        if ($senderGroup !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->senderGroup = $senderGroup;
        }
        $this->templateCode = $templateCode;
        $this->validateLevel('request');
    }
}
