<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Omni\Resource1\Logs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\IpCoreGeneralStatus;
use \InfobipSDK\Enums\Omni\Resource1\Logs\Get\OmniChannel;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Strings $bulkId;

    public OmniChannel $channel;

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
