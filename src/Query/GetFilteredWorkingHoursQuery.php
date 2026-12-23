<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetFilteredWorkingHoursQuery extends QueryParams
{
    public string $createdAfter;

    public string $createdBefore;

    public bool $enabled;

    public bool $isDefault;

    #[Range(max: 999)]
    public int $limit;

    public string $name;

    public string $orderBy;

    public int $page;

    public string $updatedAfter;

    public string $updatedBefore;
}
