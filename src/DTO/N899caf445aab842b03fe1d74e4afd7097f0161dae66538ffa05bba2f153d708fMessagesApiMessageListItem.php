<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageListItem extends DTO
{
    public string $description;

    public string $id;

    #[Pattern('')]
    public string $imageUrl;

    #[Required, Length(min: 1)]
    public string $text;
}
