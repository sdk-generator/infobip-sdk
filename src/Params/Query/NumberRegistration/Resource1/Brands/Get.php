<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\NumberRegistration\Resource1\Brands;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'entityId' => 'entityId',
            'id' => 'id',
            'nameLike' => 'nameLike',
            'page' => 'page',
            'referenceId' => 'referenceId',
            'size' => 'size',
            'sort' => 'sort',
            'type' => 'type',
        ],
    ];

    protected const array SERIALIZATION = [
        'id' => 'multi',
        'referenceId' => 'multi',
        'sort' => 'multi',
        'type' => 'multi',
    ];

    protected const array VALIDATION = [
        'id' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'page' => [
            'format' => 'int32',
        ],
        'referenceId' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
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
        'type' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?string $applicationId;
    public ?string $entityId;
    /** @var list<string>|null */
    public ?array $id;
    public ?string $nameLike;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $referenceId;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $sort;
    /** @var list<string>|null */
    public ?array $type;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $id
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $referenceId
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $sort
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $type
     */
    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $nameLike = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $referenceId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($entityId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->entityId = $entityId;
        }
        if ($id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->id = $id;
        }
        if ($nameLike !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nameLike = $nameLike;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($referenceId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->referenceId = $referenceId;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($sort !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort = $sort;
        }
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}
