<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch\Patch\Companies;

use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Patch\Companies\Item\{Query, Update};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public Query $query;

    public Update $update;
}
