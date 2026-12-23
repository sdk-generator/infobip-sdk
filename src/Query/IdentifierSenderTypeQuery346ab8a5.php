<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\PersonUniqueFieldType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class IdentifierSenderTypeQuery346ab8a5 extends QueryParams
{
    #[Required, Length(min: 1)]
    public string $identifier;

    public string $sender;

    #[Required]
    public PersonUniqueFieldType $type;
}
