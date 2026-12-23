<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{IpCoreGeneralStatus, OmniChannel2};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetOmniFailoverMessageLogsQuery extends QueryParams
{
    public Strings $bulkId;

    public OmniChannel2 $channel;

    public string $from;

    public IpCoreGeneralStatus $generalStatus;

    #[Format('int32'), Range(max: 1000)]
    public int $limit;

    public string $mcc;

    public Strings $messageId;

    public string $mnc;

    public string $sentSince;

    public string $sentUntil;

    public string $to;
}
