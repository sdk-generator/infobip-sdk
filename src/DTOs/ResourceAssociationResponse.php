<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ChannelType, ResourceType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ResourceAssociationResponse extends DTO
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
