<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Resource1\Conversations\ByConversationId\Messages;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'channel' => 'channel',
            'createdAfter' => 'createdAfter',
            'createdBefore' => 'createdBefore',
            'direction' => 'direction',
            'limit' => 'limit',
            'messageIds' => 'messageIds',
            'orderBy' => 'orderBy',
            'page' => 'page',
        ],
    ];

    protected const array SERIALIZATION = [
        'messageIds' => 'multi',
    ];

    protected const array VALIDATION = [
        'limit' => [
            'maximum' => 999,
        ],
        'messageIds' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?\InfobipSDK\Enums\Ccaas\Resource1\Conversations\ByConversationId\Messages\Get\Query\QueryChannelEnum $channel;
    public ?string $createdAfter;
    public ?string $createdBefore;
    public ?\InfobipSDK\Enums\Ccaas\Resource1\Conversations\ByConversationId\Messages\Get\Query\QueryDirectionEnum $direction;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $messageIds;
    public ?string $orderBy;
    public ?int $page;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $messageIds
     */
    public function __construct(\InfobipSDK\Enums\Ccaas\Resource1\Conversations\ByConversationId\Messages\Get\Query\QueryChannelEnum|null|\SDKGenerator\Runtime\Omitted $channel = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdAfter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdBefore = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\Ccaas\Resource1\Conversations\ByConversationId\Messages\Get\Query\QueryDirectionEnum|null|\SDKGenerator\Runtime\Omitted $direction = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $messageIds = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $orderBy = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($channel !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->channel = $channel;
        }
        if ($createdAfter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdAfter = $createdAfter;
        }
        if ($createdBefore !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdBefore = $createdBefore;
        }
        if ($direction !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->direction = $direction;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($messageIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->messageIds = $messageIds;
        }
        if ($orderBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->orderBy = $orderBy;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        $this->validateLevel('request');
    }
}
