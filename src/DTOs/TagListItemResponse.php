<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class TagListItemResponse extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastUpdatedAt;

    #[Required]
    public string $name;

    #[Required, Format('int32')]
    public int $referencesCount;
}
