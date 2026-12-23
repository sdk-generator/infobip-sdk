<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FolderItemResponse extends DTO
{
    #[Required]
    public Strings $breadCrumbList;

    #[Required]
    public string $id;

    #[Required]
    public string $name;
}
