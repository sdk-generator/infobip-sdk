<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DialogInformation extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public string $name;
}
