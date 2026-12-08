<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\NumberReputation\Resource1\Businesses\ByBusinessId\Numbers;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'jobName' => 'jobName',
            'phoneNumbers' => 'phoneNumbers',
        ],
    ];

    protected const array SERIALIZATION = [
        'phoneNumbers' => 'multi',
    ];

    protected const array VALIDATION = [
        'phoneNumbers' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?string $jobName;
    /** @var list<string>|null */
    public ?array $phoneNumbers;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $phoneNumbers
     */
    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $jobName = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $phoneNumbers = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($jobName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->jobName = $jobName;
        }
        if ($phoneNumbers !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->phoneNumbers = $phoneNumbers;
        }
        $this->validateLevel('request');
    }
}
