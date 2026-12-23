<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\PersonUniqueFieldType3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class SendCustomEventQuery extends QueryParams
{
    public bool $createPerson;

    #[Required]
    public PersonUniqueFieldType3 $identifierType;
}
