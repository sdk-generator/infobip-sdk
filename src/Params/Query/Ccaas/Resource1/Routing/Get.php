<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Resource1\Routing;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'enabled' => 'enabled',
            'ruleIds' => 'ruleIds',
        ],
    ];

    protected const array SERIALIZATION = [
        'ruleIds' => 'multi',
    ];

    protected const array VALIDATION = [
        'ruleIds' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?bool $enabled;
    /** @var list<string>|null */
    public ?array $ruleIds;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $ruleIds
     */
    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $enabled = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $ruleIds = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($enabled !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->enabled = $enabled;
        }
        if ($ruleIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ruleIds = $ruleIds;
        }
        $this->validateLevel('request');
    }
}
