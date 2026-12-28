<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\EventBatchResourceRequest\Item;

use \InfobipSDK\Enums\People\Resource3\Events\Post\PersonUniqueFieldType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Identifier extends DTO
{
    #[Required]
    public string $id;

    public ?string $sender;

    #[Required]
    public PersonUniqueFieldType $type;
}
