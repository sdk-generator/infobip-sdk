<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\CreateNoteApiRequestType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateNoteApiRequest extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $agentId;

    #[Required]
    public stdClass $content;

    public CreateNoteApiRequestType $type;
}
