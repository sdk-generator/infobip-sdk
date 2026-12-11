<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Resource1\Agents;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'agentIds' => 'multi',
        'queueIds' => 'multi',
    ];

    protected const array VALIDATION = [
        'agentIds' => [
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
    ];

    /** @var list<string>|null */
    public ?array $agentIds;
    public ?\InfobipSDK\Enums\AgentStatusGroupEnum $availability;
    public ?string $createdAfter;
    public ?string $createdBefore;
    public ?string $displayName;
    public ?string $email;
    public ?bool $enabled;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $orderBy;
    public ?int $page;
    /** @var list<string>|null */
    public ?array $queueIds;
    public ?\InfobipSDK\Enums\AgentRoleEnum $role;
    public ?\InfobipSDK\Enums\AgentStatusGroupEnum $status;
    public ?string $updatedAfter;
    public ?string $updatedBefore;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $agentIds
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $queueIds
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $agentIds = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\AgentStatusGroupEnum|null|\SDKGenerator\Runtime\Omitted $availability = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdAfter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdBefore = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $displayName = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $email = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $enabled = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $orderBy = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $queueIds = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\AgentRoleEnum|null|\SDKGenerator\Runtime\Omitted $role = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\AgentStatusGroupEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updatedAfter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updatedBefore = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($agentIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->agentIds = $agentIds;
        }
        if ($availability !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->availability = $availability;
        }
        if ($createdAfter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdAfter = $createdAfter;
        }
        if ($createdBefore !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdBefore = $createdBefore;
        }
        if ($displayName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->displayName = $displayName;
        }
        if ($email !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->email = $email;
        }
        if ($enabled !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->enabled = $enabled;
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
        if ($queueIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->queueIds = $queueIds;
        }
        if ($role !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->role = $role;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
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
