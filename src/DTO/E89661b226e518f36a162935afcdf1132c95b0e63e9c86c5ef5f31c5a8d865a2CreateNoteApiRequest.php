<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Enums\Type15;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2CreateNoteApiRequest extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $agentId;

    #[Required]
    public stdClass $content;

    public Type15 $type;
}
