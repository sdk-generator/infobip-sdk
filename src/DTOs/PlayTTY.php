<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class PlayTTY extends DTO
{
    #[Format('int32')]
    public int $actionId;

    public PlayTtyOptions $options;

    #[Required, Length(min: 1)]
    public string $playTty;
}
