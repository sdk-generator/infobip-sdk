<?php
declare(strict_types=1);

namespace InfobipSDK\Query\KakaoSangdam\Resource1\Reports;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $applicationId;

    public string $bulkId;

    public string $campaignReferenceId;

    public string $entityId;

    #[Format('int32'), Range(max: 1000)]
    public int $limit;

    public string $messageId;
}
