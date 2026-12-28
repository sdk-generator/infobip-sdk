<?php
declare(strict_types=1);

namespace InfobipSDK\Query\MessagesApi\Resource1\Inbound;

use \InfobipSDK\Enums\InboundMoGetEndpointChannel;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $applicationId;

    public string $campaignReferenceId;

    #[Required]
    public InboundMoGetEndpointChannel $channel;

    public string $entityId;

    #[Format('int32')]
    public int $limit;
}
