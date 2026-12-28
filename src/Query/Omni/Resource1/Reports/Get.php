<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Omni\Resource1\Reports;

use \InfobipSDK\Enums\Omni\Resource1\Logs\Get\OmniChannel;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $bulkId;

    public OmniChannel $channel;

    #[Format('int32'), Range(max: 1000)]
    public int $limit;

    public string $messageId;
}
