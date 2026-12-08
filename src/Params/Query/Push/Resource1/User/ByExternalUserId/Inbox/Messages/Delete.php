<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Push\Resource1\User\ByExternalUserId\Inbox\Messages;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'bulkId' => 'bulkId',
            'campaignId' => 'campaignId',
            'messageId' => 'messageId',
        ],
    ];

    protected const array SERIALIZATION = [
        'messageId' => 'multi',
    ];

    protected const array VALIDATION = [
        'messageId' => [
            'maxItems' => 100,
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?string $bulkId;
    public ?string $campaignId;
    /** @var list<string>|null */
    public ?array $messageId;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $messageId
     */
    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $bulkId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $campaignId = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $messageId = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($bulkId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->bulkId = $bulkId;
        }
        if ($campaignId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->campaignId = $campaignId;
        }
        if ($messageId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->messageId = $messageId;
        }
        $this->validateLevel('request');
    }
}
