<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\IdentityQuery\PersonUniqueFieldType;
use \SDKRuntime\Models\DTO;

final class IdentityQuery extends DTO
{
    public string $identifier;

    public string $sender;

    public PersonUniqueFieldType $type;
}
