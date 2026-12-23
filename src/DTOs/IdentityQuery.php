<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PersonUniqueFieldType2;
use \SDKRuntime\Models\DTO;

final class IdentityQuery extends DTO
{
    public string $identifier;

    public string $sender;

    public PersonUniqueFieldType2 $type;
}
