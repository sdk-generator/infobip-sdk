<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\EventBatchResourceRequest;

use \InfobipSDK\Collections\EventBatchResourceRequest\Item\Properties;
use \InfobipSDK\DTOs\EventBatchResourceRequest\Item\Identifier;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $definitionId;

    public ?string $eventId;

    #[Required]
    public Identifier $identifier;

    #[Required]
    public string $occurredTime;

    public ?Properties $properties;
}
