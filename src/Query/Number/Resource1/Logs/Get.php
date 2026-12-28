<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Number\Resource1\Logs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\MessageGeneralStatus;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Strings $bulkId;

    public MessageGeneralStatus $generalStatus;

    #[Format('int32'), Range(min: 1)]
    public int $limit;

    public string $mcc;

    public Strings $messageId;

    public string $mnc;

    public string $sentSince;

    public string $sentUntil;

    public string $to;
}
