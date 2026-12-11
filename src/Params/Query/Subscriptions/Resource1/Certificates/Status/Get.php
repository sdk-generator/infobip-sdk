<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Subscriptions\Resource1\Certificates\Status;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?\InfobipSDK\Enums\SortDirectionEnum $direction;
    public ?string $page;
    public ?string $search;
    public ?string $size;
    public ?\InfobipSDK\Enums\CertificatesSortTypeEnum $sortBy;

    public function __construct(\InfobipSDK\Enums\SortDirectionEnum|null|\SDKGenerator\Runtime\Omitted $direction = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $search = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\CertificatesSortTypeEnum|null|\SDKGenerator\Runtime\Omitted $sortBy = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($direction !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->direction = $direction;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($search !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->search = $search;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($sortBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sortBy = $sortBy;
        }
        $this->validateLevel('request');
    }
}
