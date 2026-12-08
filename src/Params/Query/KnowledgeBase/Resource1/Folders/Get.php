<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\KnowledgeBase\Resource1\Folders;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'categoryId' => 'categoryId',
            'name' => 'name',
            'page' => 'page',
            'size' => 'size',
            'sort' => 'sort',
        ],
    ];

    protected const array VALIDATION = [
        'page' => [
            'minimum' => 0,
            'format' => 'int32',
        ],
        'size' => [
            'minimum' => 1,
            'maximum' => 5000,
            'format' => 'int32',
        ],
    ];

    public ?string $categoryId;
    public ?string $name;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    public ?string $sort;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $categoryId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($categoryId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->categoryId = $categoryId;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($sort !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort = $sort;
        }
        $this->validateLevel('request');
    }
}
