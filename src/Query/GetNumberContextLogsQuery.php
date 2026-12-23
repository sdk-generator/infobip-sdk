<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\IpCoreGeneralStatus;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetNumberContextLogsQuery extends QueryParams
{
    public Strings $bulkId;

    public IpCoreGeneralStatus $generalStatus;

    #[Format('int32'), Range(min: 0)]
    public int $limit;

    public string $mcc;

    public Strings $messageId;

    public string $mnc;

    public string $sentSince;

    public string $sentUntil;

    public string $to;
}
