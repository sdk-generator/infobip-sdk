<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\Note\Type;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Note extends DTO
{
    public stdClass $content;

    #[Required]
    public string $id;

    #[Required]
    public Type $type;
}
