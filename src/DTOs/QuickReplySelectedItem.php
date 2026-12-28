<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuickReplySelectedItem extends DTO
{
    #[Required]
    public string $identifier;

    #[Required]
    public string $title;
}
