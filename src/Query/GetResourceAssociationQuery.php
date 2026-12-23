<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{ChannelType, ResourceType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class GetResourceAssociationQuery extends QueryParams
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
