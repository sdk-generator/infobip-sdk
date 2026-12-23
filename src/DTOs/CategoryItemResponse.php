<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ContentVisibility;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CategoryItemResponse extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public string $name;

    #[Required]
    public ContentVisibility $visibility;
}
