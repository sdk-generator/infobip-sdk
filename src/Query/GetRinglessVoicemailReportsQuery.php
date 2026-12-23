<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\{Pattern, Range};
use \SDKRuntime\Request\QueryParams;

final class GetRinglessVoicemailReportsQuery extends QueryParams
{
    #[Pattern('(?s).*\\S.*')]
    public string $bulkId;

    #[Range(min: 1, max: 1000)]
    public int $limit;

    #[Pattern('(?s).*\\S.*')]
    public string $messageId;
}
