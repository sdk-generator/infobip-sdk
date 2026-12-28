<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Email\Resource1\Suppressions;

use \InfobipSDK\Enums\ApiSuppressionType;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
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
    public ApiSuppressionType $type;
}
