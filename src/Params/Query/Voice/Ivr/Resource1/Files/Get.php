<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Voice\Ivr\Resource1\Files;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'messageId' => 'messageId',
            'number' => 'number',
            'page' => 'page',
            'pageSize' => 'pageSize',
        ],
    ];

    protected const array VALIDATION = [
        'page' => [
            'format' => 'int32',
        ],
        'pageSize' => [
            'format' => 'int32',
        ],
    ];

    public ?string $messageId;
    public ?string $number;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?int $pageSize {
        set {
            $this->assigning('pageSize', $value);
            $this->pageSize = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $messageId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $number = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $pageSize = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($messageId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->messageId = $messageId;
        }
        if ($number !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->number = $number;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($pageSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->pageSize = $pageSize;
        }
        $this->validateLevel('request');
    }
}
