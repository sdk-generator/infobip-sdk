<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Email\Resource1\Logs;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $applicationId;

    public string $bulkId;

    public string $campaignReferenceId;

    public string $cursor;

    public string $entityId;

    public string $from;

    public string $generalStatus;

    #[Format('int32'), Range(max: 1000)]
    public int $limit;

    public string $messageId;

    public string $sentSince;

    public string $sentUntil;

    public string $to;

    public bool $useCursor;
}
