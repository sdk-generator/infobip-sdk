<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveReplyButtonContent extends DTO
{
    #[Required]
    public string $type;

    #[Required, Length(min: 1, max: 256)]
    public string $id;

    #[Required, Length(min: 1, max: 20)]
    public string $title;
}
