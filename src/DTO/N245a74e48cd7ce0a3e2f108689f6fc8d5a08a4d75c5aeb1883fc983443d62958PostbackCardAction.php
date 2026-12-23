<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958CardActionType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958PostbackCardAction extends DTO
{
    public N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958CardActionType $type;

    #[Length(min: 1)]
    public string $postbackData;

    #[Length(min: 1)]
    public string $title;
}
