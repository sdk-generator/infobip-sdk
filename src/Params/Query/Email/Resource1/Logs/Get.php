<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Email\Resource1\Logs;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'bulkId' => 'bulkId',
            'campaignReferenceId' => 'campaignReferenceId',
            'cursor' => 'cursor',
            'entityId' => 'entityId',
            'from' => 'from',
            'generalStatus' => 'generalStatus',
            'limit' => 'limit',
            'messageId' => 'messageId',
            'sentSince' => 'sentSince',
            'sentUntil' => 'sentUntil',
            'to' => 'to',
            'useCursor' => 'useCursor',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'maximum' => 1000,
            'format' => 'int32',
        ],
    ];

    public ?string $applicationId;
    public ?string $bulkId;
    public ?string $campaignReferenceId;
    public ?string $cursor;
    public ?string $entityId;
    public ?string $from;
    public ?string $generalStatus;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $messageId;
    public ?string $sentSince;
    public ?string $sentUntil;
    public ?string $to;
    public ?bool $useCursor;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $bulkId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $campaignReferenceId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $cursor = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $from = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $generalStatus = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $messageId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sentSince = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sentUntil = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $to = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $useCursor = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($entityId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->entityId = $entityId;
        }
        if ($from !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->from = $from;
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
        if ($sentSince !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sentSince = $sentSince;
        }
        if ($sentUntil !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sentUntil = $sentUntil;
        }
        if ($to !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->to = $to;
        }
        if ($useCursor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->useCursor = $useCursor;
        }
        $this->validateLevel('request');
    }
}
