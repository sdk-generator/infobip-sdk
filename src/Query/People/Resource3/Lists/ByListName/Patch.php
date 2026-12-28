<?php
declare(strict_types=1);

namespace InfobipSDK\Query\People\Resource3\Lists\ByListName;

use \InfobipSDK\Enums\People\Resource2\Persons\MatchModel\Post\PersonUniqueFieldType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class Patch extends QueryParams
{
    #[Required, Length(min: 1)]
    public string $identifier;

    public string $sender;

    #[Required]
    public PersonUniqueFieldType $type;
}
