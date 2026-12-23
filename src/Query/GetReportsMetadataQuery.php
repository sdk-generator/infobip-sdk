<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetReportsMetadataQuery extends QueryParams
{
    public string $dateFrom;

    public string $dateTo;

    public string $generatedDateFrom;

    public string $generatedDateTo;

    #[Format('int32')]
    public int $networkId;

    public string $networkName;

    #[Format('int32')]
    public int $page;

    public string $reportId;

    #[Format('int32')]
    public int $size;
}
