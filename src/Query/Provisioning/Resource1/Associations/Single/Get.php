<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Provisioning\Resource1\Associations\Single;

use \InfobipSDK\Enums\{ChannelType, ResourceType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required, Length(max: 255)]
    public string $applicationId;

    #[Required]
    public ChannelType $channel;

    #[Length(max: 255)]
    public string $entityId;

    #[Required, Length(max: 255)]
    public string $resourceId;

    #[Required]
    public ResourceType $resourceType;
}
