<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fInboundMoGetEndpointChannel;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class GetMessagesApiInboundMessagesQuery extends QueryParams
{
    public string $applicationId;

    public string $campaignReferenceId;

    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fInboundMoGetEndpointChannel $channel;

    public string $entityId;

    #[Format('int32')]
    public int $limit;
}
