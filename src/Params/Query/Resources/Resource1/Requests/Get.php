<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Resources\Resource1\Requests;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'countryCode' => 'countryCode',
            'entityId' => 'entityId',
            'id' => 'id',
            'page' => 'page',
            'senderNameLike' => 'senderNameLike',
            'size' => 'size',
            'sort' => 'sort',
            'status' => 'status',
            'type' => 'type',
        ],
    ];

    protected const array SERIALIZATION = [
        'applicationId' => 'multi',
        'countryCode' => 'multi',
        'entityId' => 'multi',
        'id' => 'multi',
        'sort' => 'multi',
        'status' => 'multi',
        'type' => 'multi',
    ];

    protected const array VALIDATION = [
        'applicationId' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'countryCode' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'entityId' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'id' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'page' => [
            'format' => 'int32',
        ],
        'size' => [
            'format' => 'int32',
        ],
        'sort' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'status' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'AUTOMATIC_VALIDATION',
                        'CANCELED',
                        'COMPLETED',
                        'EXPIRED',
                        'IN_PROGRESS',
                        'IN_REVIEW',
                        'PENDING',
                        'PENDING_REVIEW',
                        'REJECTED',
                        'UPDATE_REQUESTED',
                        'UPDATE_REQUESTED_BY_INTERNAL_REVIEWER',
                    ],
                ],
            ],
        ],
        'type' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'ALPHANUMERIC_REGISTRATION',
                        'NUMBER_PURCHASE',
                        'RCS_SENDER_LAUNCH',
                    ],
                ],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $applicationId;
    /** @var list<string>|null */
    public ?array $countryCode;
    /** @var list<string>|null */
    public ?array $entityId;
    /** @var list<string>|null */
    public ?array $id;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $senderNameLike;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $sort;
    /** @var list<string>|null */
    public ?array $status;
    /** @var list<string>|null */
    public ?array $type;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $applicationId
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $countryCode
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $entityId
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $id
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $sort
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $status
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $type
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $countryCode = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $id = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $senderNameLike = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($countryCode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->countryCode = $countryCode;
        }
        if ($entityId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->entityId = $entityId;
        }
        if ($id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->id = $id;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($senderNameLike !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->senderNameLike = $senderNameLike;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($sort !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort = $sort;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}
