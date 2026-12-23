<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetConferencesHistoryQuery extends QueryParams
{
    public string $applicationId;

    public string $callId;

    public string $callsConfigurationId;

    public string $endTimeBefore;

    public string $name;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public string $startTimeAfter;
}
