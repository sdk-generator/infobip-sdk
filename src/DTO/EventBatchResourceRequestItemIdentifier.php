<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PersonUniqueFieldType3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventBatchResourceRequestItemIdentifier extends DTO
{
    #[Required]
    public string $id;

    public ?string $sender;

    #[Required]
    public PersonUniqueFieldType3 $type;
}
