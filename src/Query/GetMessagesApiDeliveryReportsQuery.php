<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fChannel;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetMessagesApiDeliveryReportsQuery extends QueryParams
{
    public string $applicationId;

    public string $bulkId;

    public string $campaignReferenceId;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fChannel $channel;

    public string $entityId;

    #[Format('int32'), Range(max: 1000)]
    public int $limit;

    public string $messageId;
}
