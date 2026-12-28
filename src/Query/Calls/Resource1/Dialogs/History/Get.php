<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Calls\Resource1\Dialogs\History;

use \InfobipSDK\Enums\PublicDialogState;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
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

    public PublicDialogState $state;
}
