<?php
declare(strict_types=1);

namespace InfobipSDK\Query\People\Resource3\Lists\ByListName\Items;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\People\Resource2\Persons\MatchModel\Post\PersonUniqueFieldType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    #[Required, Length(min: 1)]
    public string $identifier;

    #[Required]
    public Strings $itemIds;

    public string $sender;

    #[Required]
    public PersonUniqueFieldType $type;
}
