<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864PersonUniqueFieldType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class SendCustomEventQuery extends QueryParams
{
    public bool $createPerson;

    #[Required]
    public Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864PersonUniqueFieldType $identifierType;
}
