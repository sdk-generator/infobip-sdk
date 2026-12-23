<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1ApiSuppressionType;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\QueryParams;

final class GetSuppressionsQuery extends QueryParams
{
    public string $createdDateFrom;

    public string $createdDateTo;

    #[Required]
    public string $domainName;

    public string $emailAddress;

    #[Range(min: 0)]
    public int $page;

    public string $recipientDomain;

    #[Range(min: 1, max: 1000)]
    public int $size;

    #[Required]
    public N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1ApiSuppressionType $type;
}
