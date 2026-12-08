<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Resource1\Queues;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'agentId' => 'agentId',
            'limit' => 'limit',
            'name' => 'name',
            'orderBy' => 'orderBy',
            'page' => 'page',
            'queueIds' => 'queueIds',
            'workingHoursId' => 'workingHoursId',
        ],
    ];

    protected const array SERIALIZATION = [
        'queueIds' => 'multi',
    ];

    protected const array VALIDATION = [
        'limit' => [
            'maximum' => 999,
        ],
        'queueIds' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?string $agentId;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $name;
    public ?string $orderBy;
    public ?int $page;
    /** @var list<string>|null */
    public ?array $queueIds;
    public ?string $workingHoursId;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $queueIds
     */
    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $agentId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $orderBy = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $queueIds = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $workingHoursId = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($agentId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->agentId = $agentId;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        if ($orderBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->orderBy = $orderBy;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($queueIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->queueIds = $queueIds;
        }
        if ($workingHoursId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->workingHoursId = $workingHoursId;
        }
        $this->validateLevel('request');
    }
}
