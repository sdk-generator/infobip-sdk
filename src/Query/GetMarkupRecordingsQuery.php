<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{CallsMarkupLanguageRecordingSortColumn, RecordingLocation2, SortDirection};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetMarkupRecordingsQuery extends QueryParams
{
    public string $callId;

    public string $dialogId;

    public RecordingLocation2 $location;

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
