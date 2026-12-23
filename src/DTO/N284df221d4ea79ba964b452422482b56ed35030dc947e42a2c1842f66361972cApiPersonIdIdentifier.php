<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Range, Wire};
use \SDKRuntime\Models\DTO;

final class N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cApiPersonIdIdentifier extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'PERSON_ID';

    #[Range(min: 1)]
    public int $personId;
}
