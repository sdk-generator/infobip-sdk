<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Markuplanguage\Resource1\Recordings;

use \InfobipSDK\Enums\{CallsMarkupLanguageRecordingSortColumn, SortDirection};
use \InfobipSDK\Enums\Callrouting\Resource1\Recordings\Get\RecordingLocation;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $callId;

    public string $dialogId;

    public RecordingLocation $location;

    public string $markupRecordingId;

    public string $markupUrl;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public CallsMarkupLanguageRecordingSortColumn $sortBy;

    public SortDirection $sortDirection;

    public string $startTimeAfter;

    public string $startTimeBefore;
}
