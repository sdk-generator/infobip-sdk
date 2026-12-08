<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Provisioning\Resource1\Applications\ByApplicationId;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'failOnLinkedResources' => 'failOnLinkedResources',
        ],
    ];

    public ?bool $failOnLinkedResources;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $failOnLinkedResources = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($failOnLinkedResources !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->failOnLinkedResources = $failOnLinkedResources;
        }
        $this->validateLevel('request');
    }
}
