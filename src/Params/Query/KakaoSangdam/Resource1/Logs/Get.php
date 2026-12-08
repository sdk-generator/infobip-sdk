<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\KakaoSangdam\Resource1\Logs;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'bulkId' => 'bulkId',
            'campaignReferenceId' => 'campaignReferenceId',
            'cursor' => 'cursor',
            'destination' => 'destination',
            'entityId' => 'entityId',
            'generalStatus' => 'generalStatus',
            'limit' => 'limit',
            'messageId' => 'messageId',
            'sender' => 'sender',
            'sentSince' => 'sentSince',
            'sentUntil' => 'sentUntil',
            'useCursor' => 'useCursor',
        ],
    ];

    protected const array SERIALIZATION = [
        'bulkId' => 'multi',
        'campaignReferenceId' => 'multi',
        'messageId' => 'multi',
    ];

    protected const array VALIDATION = [
        'bulkId' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'campaignReferenceId' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'limit' => [
            'maximum' => 1000,
            'format' => 'int32',
        ],
        'messageId' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?string $applicationId;
    /** @var list<string>|null */
    public ?array $bulkId;
    /** @var list<string>|null */
    public ?array $campaignReferenceId;
    public ?string $cursor;
    public ?string $destination;
    public ?string $entityId;
    public ?\InfobipSDK\Enums\N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215\MessageGeneralStatus $generalStatus;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $messageId;
    public ?string $sender;
    public ?string $sentSince;
    public ?string $sentUntil;
    public ?bool $useCursor;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $bulkId
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $campaignReferenceId
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $messageId
     */
    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $bulkId = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $campaignReferenceId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $cursor = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $destination = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215\MessageGeneralStatus|null|\SDKGenerator\Runtime\Omitted $generalStatus = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $messageId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sender = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sentSince = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sentUntil = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $useCursor = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($bulkId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->bulkId = $bulkId;
        }
        if ($campaignReferenceId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->campaignReferenceId = $campaignReferenceId;
        }
        if ($cursor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->cursor = $cursor;
        }
        if ($destination !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->destination = $destination;
        }
        if ($entityId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->entityId = $entityId;
        }
        if ($generalStatus !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->generalStatus = $generalStatus;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($messageId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->messageId = $messageId;
        }
        if ($sender !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sender = $sender;
        }
        if ($sentSince !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sentSince = $sentSince;
        }
        if ($sentUntil !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sentUntil = $sentUntil;
        }
        if ($useCursor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->useCursor = $useCursor;
        }
        $this->validateLevel('request');
    }
}
