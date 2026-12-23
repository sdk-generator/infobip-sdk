<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SortDirection,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificatesSortType
};
use \SDKRuntime\Request\QueryParams;

final class DirectionPageSearchSizeSortByQuery extends QueryParams
{
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SortDirection $direction;

    public string $page;

    public string $search;

    public string $size;

    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificatesSortType $sortBy;
}
