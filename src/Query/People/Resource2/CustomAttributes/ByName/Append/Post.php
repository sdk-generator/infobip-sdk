<?php
declare(strict_types=1);

namespace InfobipSDK\Query\People\Resource2\CustomAttributes\ByName\Append;

use \InfobipSDK\Enums\People\Resource2\Companies\Persons\Patch\PersonUniqueFieldType;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public string $identifier;

    public string $sender;

    public PersonUniqueFieldType $type;
}
