<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ApiPersonIdIdentifier extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'PERSON_ID';

    #[Required, Range(min: 1)]
    public int $personId;
}
