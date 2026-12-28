<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Batch\Delete\BatchDeleteResult;

use \InfobipSDK\Enums\People\Resource2\Companies\Persons\Patch\PersonUniqueFieldType;
use \SDKRuntime\Models\DTO;

final class Query extends DTO
{
    public string $identifier;

    public string $sender;

    public PersonUniqueFieldType $type;
}
