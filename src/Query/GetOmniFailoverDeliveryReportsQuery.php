<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\OmniChannel2;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetOmniFailoverDeliveryReportsQuery extends QueryParams
{
    public string $bulkId;

    public OmniChannel2 $channel;

    #[Format('int32'), Range(max: 1000)]
    public int $limit;

    public string $messageId;
}
