<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccca\Resource1\AgentConfigs\ByAgentId\WrapUp;

final class Put extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'wrapUpSeconds' => 'wrapUpSeconds',
        ],
    ];

    protected const array VALIDATION = [
        'wrapUpSeconds' => [
            'minimum' => 0,
            'format' => 'int32',
        ],
    ];

    public ?int $wrapUpSeconds {
        set {
            $this->assigning('wrapUpSeconds', $value);
            $this->wrapUpSeconds = $value;
        }
    }

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $wrapUpSeconds = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($wrapUpSeconds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->wrapUpSeconds = $wrapUpSeconds;
        }
        $this->validateLevel('request');
    }
}
