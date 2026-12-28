<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Subscriptions\Resource1\Certificates;

use \InfobipSDK\Enums\{CertificatesSortType, SortDirection};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public SortDirection $direction;

    public string $page;

    public string $search;

    public string $size;

    public CertificatesSortType $sortBy;
}
