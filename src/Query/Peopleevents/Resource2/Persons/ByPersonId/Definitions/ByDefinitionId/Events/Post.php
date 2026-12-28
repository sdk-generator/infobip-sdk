<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Peopleevents\Resource2\Persons\ByPersonId\Definitions\ByDefinitionId\Events;

use \InfobipSDK\Enums\People\Resource3\Events\Post\PersonUniqueFieldType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public bool $createPerson;

    #[Required]
    public PersonUniqueFieldType $identifierType;
}
