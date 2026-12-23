<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailTemplateListItem extends DTO
{
    public string $createdAt;

    #[Required]
    public int $id;

    public string $imagePreviewUrl;

    public string $name;

    public string $updatedAt;
}
