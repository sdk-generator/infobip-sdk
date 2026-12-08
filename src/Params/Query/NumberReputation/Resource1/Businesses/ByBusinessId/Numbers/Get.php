<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\NumberReputation\Resource1\Businesses\ByBusinessId\Numbers;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'jobName' => 'jobName',
            'lastUpdatedFrom' => 'lastUpdatedFrom',
            'lastUpdatedTo' => 'lastUpdatedTo',
            'page' => 'page',
            'phoneNumbers' => 'phoneNumbers',
            'registeredFrom' => 'registeredFrom',
            'registeredTo' => 'registeredTo',
            'reputationAvailable' => 'reputationAvailable',
            'size' => 'size',
            'status' => 'status',
        ],
    ];

    protected const array SERIALIZATION = [
        'phoneNumbers' => 'multi',
        'reputationAvailable' => 'multi',
        'status' => 'multi',
    ];

    protected const array VALIDATION = [
        'page' => [
            'format' => 'int32',
        ],
        'phoneNumbers' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'reputationAvailable' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'AVAILABLE',
                        'NOT_FOUND',
                        'UNAVAILABLE',
                        'UNKNOWN',
                    ],
                ],
            ],
        ],
        'size' => [
            'format' => 'int32',
        ],
        'status' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'ERROR_FRAUD',
                        'ERROR_INVALID',
                        'ERROR_REGISTERED',
                        'ERROR_UNEXPECTED',
                        'NOT_FOUND',
                        'PENDING',
                        'REGISTERED',
                        'UNKNOWN',
                    ],
                ],
            ],
        ],
    ];

    public ?string $jobName;
    public ?string $lastUpdatedFrom;
    public ?string $lastUpdatedTo;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $phoneNumbers;
    public ?string $registeredFrom;
    public ?string $registeredTo;
    /** @var list<string>|null */
    public ?array $reputationAvailable;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $status;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $phoneNumbers
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $reputationAvailable
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $status
     */
    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $jobName = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $lastUpdatedFrom = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $lastUpdatedTo = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $phoneNumbers = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $registeredFrom = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $registeredTo = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $reputationAvailable = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($jobName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->jobName = $jobName;
        }
        if ($lastUpdatedFrom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lastUpdatedFrom = $lastUpdatedFrom;
        }
        if ($lastUpdatedTo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lastUpdatedTo = $lastUpdatedTo;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($phoneNumbers !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->phoneNumbers = $phoneNumbers;
        }
        if ($registeredFrom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->registeredFrom = $registeredFrom;
        }
        if ($registeredTo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->registeredTo = $registeredTo;
        }
        if ($reputationAvailable !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->reputationAvailable = $reputationAvailable;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
