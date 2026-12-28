<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Provisioning\Resource1\Associations;

use \InfobipSDK\Enums\{ChannelType, ResourceType};
use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Length(max: 255)]
    public string $applicationId;

    public ChannelType $channel;

    #[Length(max: 255)]
    public string $entityId;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    #[Length(max: 255)]
    public string $resourceId;

    public ResourceType $resourceType;

    #[Format('int32'), Range(min: 1, max: 1000)]
    public int $size;
}
