<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\Channel2;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetMessagesApiDeliveryReportsQuery extends QueryParams
{
    public string $applicationId;

    public string $bulkId;

    public string $campaignReferenceId;

    public Channel2 $channel;

    public string $entityId;

    #[Format('int32'), Range(max: 1000)]
    public int $limit;

    public string $messageId;
}
