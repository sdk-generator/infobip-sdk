<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Enums\Type7;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Note extends DTO
{
    public stdClass $content;

    #[Required]
    public string $id;

    #[Required]
    public Type7 $type;
}
