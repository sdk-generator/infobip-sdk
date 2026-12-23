<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageFormPickerPageItem extends DTO
{
    #[Required, Length(min: 1)]
    public string $identifier;

    #[Required, Length(min: 1)]
    public string $title;

    #[Required, Length(min: 1)]
    public string $value;
}
