<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Batch\Patch\People\Item;

use \InfobipSDK\Enums\IdentityQuery\PersonUniqueFieldType;
use \SDKRuntime\Models\DTO;

final class Query extends DTO
{
    public string $identifier;

    public string $sender;

    public PersonUniqueFieldType $type;
}
