<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\People\Resource2\Persons\MatchModel\Post\PersonUniqueFieldType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MatchAmgModel extends DTO
{
    #[Required]
    public string $identifier;

    #[Required]
    public int $personId;

    public string $sender;

    #[Required]
    public PersonUniqueFieldType $type;
}
