<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\Batch\Patch\People;

use \InfobipSDK\DTOs\People\Resource2\Persons\Batch\Patch\People\Item\{Query, Update};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public Query $query;

    public Update $update;
}
