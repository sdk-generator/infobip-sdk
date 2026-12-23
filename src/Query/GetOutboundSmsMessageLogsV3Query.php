<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\MessageGeneralStatus;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetOutboundSmsMessageLogsV3Query extends QueryParams
{
    public string $applicationId;

    public Strings $bulkId;

    public Strings $campaignReferenceId;

    public string $cursor;

    public string $destination;

    public string $entityId;

    public MessageGeneralStatus $generalStatus;

    #[Format('int32'), Range(max: 1000)]
    public int $limit;

    public string $mcc;

    public Strings $messageId;

    public string $mnc;

    public string $sender;

    public string $sentSince;

    public string $sentUntil;

    public bool $useCursor;
}
