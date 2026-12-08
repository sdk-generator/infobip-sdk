<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\KnowledgeBase\Resource1\Articles\ByArticleId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'recordView' => 'recordView',
        ],
    ];

    public ?bool $recordView;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $recordView = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($recordView !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->recordView = $recordView;
        }
        $this->validateLevel('request');
    }
}
