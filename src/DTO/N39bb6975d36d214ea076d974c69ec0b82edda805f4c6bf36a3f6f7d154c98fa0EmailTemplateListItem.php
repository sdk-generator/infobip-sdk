<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N39bb6975d36d214ea076d974c69ec0b82edda805f4c6bf36a3f6f7d154c98fa0EmailTemplateListItem extends DTO
{
    public string $createdAt;

    #[Required]
    public int $id;

    public string $imagePreviewUrl;

    public string $name;

    public string $updatedAt;
}
