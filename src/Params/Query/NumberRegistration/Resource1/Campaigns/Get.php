<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\NumberRegistration\Resource1\Campaigns;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'brandId' => 'brandId',
            'entityId' => 'entityId',
            'id' => 'id',
            'nameLike' => 'nameLike',
            'number' => 'number',
            'page' => 'page',
            'referenceId' => 'referenceId',
            'size' => 'size',
            'sort' => 'sort',
            'stage' => 'stage',
            'type' => 'type',
        ],
    ];

    protected const array SERIALIZATION = [
        'brandId' => 'multi',
        'id' => 'multi',
        'number' => 'multi',
        'referenceId' => 'multi',
        'sort' => 'multi',
        'stage' => 'multi',
        'type' => 'multi',
    ];

    protected const array VALIDATION = [
        'brandId' => [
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
        'number' => [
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
        'stage' => [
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
    /** @var list<string>|null */
    public ?array $brandId;
    public ?string $entityId;
    /** @var list<string>|null */
    public ?array $id;
    public ?string $nameLike;
    /** @var list<string>|null */
    public ?array $number;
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
    public ?array $stage;
    /** @var list<string>|null */
    public ?array $type;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $brandId
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $id
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $number
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $referenceId
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $sort
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $stage
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $type
     */
    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $brandId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $nameLike = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $number = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $referenceId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $stage = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($brandId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->brandId = $brandId;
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
        if ($number !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->number = $number;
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
        if ($stage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->stage = $stage;
        }
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}
