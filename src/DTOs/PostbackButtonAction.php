<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ActionActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostbackButtonAction extends DTO
{
    #[Required, Length(min: 0, max: 20)]
    public string $label;

    public ActionActionType $type;

    #[Required, Length(min: 0, max: 300)]
    public string $data;

    #[Required, Length(min: 0, max: 300)]
    public string $displayText;
}
