<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\NoteType2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Note extends DTO
{
    public stdClass $content;

    #[Required]
    public string $id;

    #[Required]
    public NoteType2 $type;
}
