<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Tts\Resource3\Logs;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'bulkId' => 'bulkId',
            'from' => 'from',
            'generalStatus' => 'generalStatus',
            'limit' => 'limit',
            'mcc' => 'mcc',
            'messageId' => 'messageId',
            'mnc' => 'mnc',
            'sentSince' => 'sentSince',
            'sentUntil' => 'sentUntil',
            'to' => 'to',
        ],
    ];

    protected const array SERIALIZATION = [
        'bulkId' => 'multi',
        'messageId' => 'multi',
    ];

    protected const array VALIDATION = [
        'bulkId' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'limit' => [
            'format' => 'int32',
        ],
        'messageId' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $bulkId;
    public ?string $from;
    public ?\InfobipSDK\Enums\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\IpCoreGeneralStatus $generalStatus;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $mcc;
    /** @var list<string>|null */
    public ?array $messageId;
    public ?string $mnc;
    public ?string $sentSince;
    public ?string $sentUntil;
    public ?string $to;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $bulkId
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $messageId
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $bulkId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $from = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a\IpCoreGeneralStatus|null|\SDKGenerator\Runtime\Omitted $generalStatus = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $mcc = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $messageId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $mnc = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sentSince = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sentUntil = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $to = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($bulkId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->bulkId = $bulkId;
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
        if ($mcc !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->mcc = $mcc;
        }
        if ($messageId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->messageId = $messageId;
        }
        if ($mnc !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->mnc = $mnc;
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
        $this->validateLevel('request');
    }
}
