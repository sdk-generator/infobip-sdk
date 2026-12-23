<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetSendingStrategiesV2Query extends QueryParams
{
    public string $applicationId;

    public string $entityId;

    #[Range(min: 0)]
    public int $page;

    public string $sendingStrategyId;

    #[Range(min: 1, max: 1000)]
    public int $size;
}
