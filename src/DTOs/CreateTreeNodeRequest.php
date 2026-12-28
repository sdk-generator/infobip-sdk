<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ContentVisibility, CreateTreeNodeRequestType};
use \InfobipSDK\Enums\KnowledgeBase\Resource1\ContentTree\Nodes\Post\Position;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateTreeNodeRequest extends DTO
{
    #[Required, Length(min: 1, max: 40)]
    public string $name;

    #[Required]
    public Position $position;

    public ?string $targetId;

    #[Required]
    public CreateTreeNodeRequestType $type;

    public ContentVisibility $visibility;
}
