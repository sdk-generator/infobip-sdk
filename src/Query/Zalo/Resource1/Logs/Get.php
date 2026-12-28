<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Zalo\Resource1\Logs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\IpCoreGeneralStatus;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $from;

    public IpCoreGeneralStatus $generalStatus;

    #[Format('int32'), Range(min: 1, max: 1000)]
    public int $limit;

    public Strings $messageId;

    public string $sentSince;

    public string $sentUntil;

    public string $to;
}
