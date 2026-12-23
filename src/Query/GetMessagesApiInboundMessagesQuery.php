<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\InboundMoGetEndpointChannel;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class GetMessagesApiInboundMessagesQuery extends QueryParams
{
    public string $applicationId;

    public string $campaignReferenceId;

    #[Required]
    public InboundMoGetEndpointChannel $channel;

    public string $entityId;

    #[Format('int32')]
    public int $limit;
}
