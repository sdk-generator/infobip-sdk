<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DialogState;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetDialogsHistoryQuery extends QueryParams
{
    public string $applicationId;

    public string $callsConfigurationId;

    public string $childCallId;

    public string $endTimeBefore;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    public string $parentCallId;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public string $startTimeAfter;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DialogState $state;
}
