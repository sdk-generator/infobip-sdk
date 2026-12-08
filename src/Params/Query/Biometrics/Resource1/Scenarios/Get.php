<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Biometrics\Resource1\Scenarios;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationTypes' => 'applicationTypes',
        ],
    ];

    protected const array SERIALIZATION = [
        'applicationTypes' => 'multi',
    ];

    protected const array VALIDATION = [
        'applicationTypes' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $applicationTypes;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $applicationTypes
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $applicationTypes = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationTypes !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationTypes = $applicationTypes;
        }
        $this->validateLevel('request');
    }
}
