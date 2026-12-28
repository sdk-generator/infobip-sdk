<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\EventFieldResource;

use \InfobipSDK\Collections\ListItemFieldResourceArray;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Schema extends DTO
{
    #[Required, Length(min: 1, max: 128)]
    public ListItemFieldResourceArray $fields;

    #[Wire('type')]
    public const string TYPE = 'Object';
}
