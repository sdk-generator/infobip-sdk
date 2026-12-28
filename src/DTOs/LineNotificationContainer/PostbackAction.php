<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineNotificationContainer;

use \InfobipSDK\Enums\ActionActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostbackAction extends DTO
{
    public ActionActionType $type;

    #[Required, Length(min: 0, max: 1000)]
    public string $data;

    #[Length(min: 0, max: 300)]
    public string $displayText;

    #[Required, Length(min: 0, max: 20)]
    public string $label;
}
