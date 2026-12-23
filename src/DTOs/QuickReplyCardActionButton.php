<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class QuickReplyCardActionButton extends DTO
{
    #[Required, Length(min: 0, max: 256)]
    public string $id;

    #[Required, Length(min: 0, max: 20)]
    public string $title;
}
