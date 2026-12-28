<?php
declare(strict_types=1);

namespace InfobipSDK\Query\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public Strings $itemIds;
}
