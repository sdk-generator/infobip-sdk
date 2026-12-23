<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventFormItem extends DTO
{
    #[Required]
    public string $title;

    #[Required]
    public string $value;
}
