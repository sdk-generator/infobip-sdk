<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{CallDirection, CallEndpointType, CallState};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class ApplicationIdBulkIdCallsConfigurationIdConferenceIdDialogIdDirectionFromPageSizeStartTimeAfterStatusToTypeQuery extends QueryParams
{
    public string $applicationId;

    public string $bulkId;

    public string $callsConfigurationId;

    public string $conferenceId;

    public string $dialogId;

    public CallDirection $direction;

    public string $from;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public string $startTimeAfter;

    public CallState $status;

    public string $to;

    public CallEndpointType $type;
}
