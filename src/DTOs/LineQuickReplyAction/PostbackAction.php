<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineQuickReplyAction;

use \InfobipSDK\Enums\LineQuickReplyAction\ActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostbackAction extends DTO
{
    #[Required]
    public ActionType $type;

    #[Required, Length(min: 0, max: 300)]
    public string $data;

    #[Length(min: 0, max: 300)]
    public string $displayText;

    #[Required, Length(min: 0, max: 20)]
    public string $label;
}
