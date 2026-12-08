<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Resource1\Conversations;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'agentId' => 'agentId',
            'closedAfter' => 'closedAfter',
            'closedBefore' => 'closedBefore',
            'conversationIds' => 'conversationIds',
            'createdAfter' => 'createdAfter',
            'createdBefore' => 'createdBefore',
            'limit' => 'limit',
            'orderBy' => 'orderBy',
            'page' => 'page',
            'priority' => 'priority',
            'queueIds' => 'queueIds',
            'status' => 'status',
            'tagNames' => 'tagNames',
            'updatedAfter' => 'updatedAfter',
            'updatedBefore' => 'updatedBefore',
        ],
    ];

    protected const array SERIALIZATION = [
        'conversationIds' => 'multi',
        'queueIds' => 'multi',
        'tagNames' => 'multi',
    ];

    protected const array VALIDATION = [
        'conversationIds' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'limit' => [
            'maximum' => 999,
        ],
        'queueIds' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'tagNames' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?string $agentId;
    public ?string $closedAfter;
    public ?string $closedBefore;
    /** @var list<string>|null */
    public ?array $conversationIds;
    public ?string $createdAfter;
    public ?string $createdBefore;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $orderBy;
    public ?int $page;
    public ?\InfobipSDK\Enums\Ccaas\Resource1\Conversations\Get\Query\QueryPriorityEnum $priority;
    /** @var list<string>|null */
    public ?array $queueIds;
    public ?\InfobipSDK\Enums\Ccaas\Resource1\Conversations\Get\Query\QueryStatusEnum $status;
    /** @var list<string>|null */
    public ?array $tagNames;
    public ?string $updatedAfter;
    public ?string $updatedBefore;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $conversationIds
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $queueIds
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $tagNames
     */
    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $agentId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $closedAfter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $closedBefore = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $conversationIds = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdAfter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdBefore = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $orderBy = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\Ccaas\Resource1\Conversations\Get\Query\QueryPriorityEnum|null|\SDKGenerator\Runtime\Omitted $priority = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $queueIds = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\Ccaas\Resource1\Conversations\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $tagNames = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updatedAfter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updatedBefore = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($agentId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->agentId = $agentId;
        }
        if ($closedAfter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->closedAfter = $closedAfter;
        }
        if ($closedBefore !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->closedBefore = $closedBefore;
        }
        if ($conversationIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->conversationIds = $conversationIds;
        }
        if ($createdAfter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdAfter = $createdAfter;
        }
        if ($createdBefore !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdBefore = $createdBefore;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($orderBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->orderBy = $orderBy;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($priority !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->priority = $priority;
        }
        if ($queueIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->queueIds = $queueIds;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        if ($tagNames !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->tagNames = $tagNames;
        }
        if ($updatedAfter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->updatedAfter = $updatedAfter;
        }
        if ($updatedBefore !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->updatedBefore = $updatedBefore;
        }
        $this->validateLevel('request');
    }
}
