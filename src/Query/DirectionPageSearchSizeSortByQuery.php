<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{CertificatesSortType, SortDirection};
use \SDKRuntime\Request\QueryParams;

final class DirectionPageSearchSizeSortByQuery extends QueryParams
{
    public SortDirection $direction;

    public string $page;

    public string $search;

    public string $size;

    public CertificatesSortType $sortBy;
}
