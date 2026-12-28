<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Script;

use \InfobipSDK\DTOs\PlayOptions;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Play extends DTO
{
    #[Format('int32')]
    public int $actionId;

    public PlayOptions $options;

    #[Required]
    public string $playFromUrl;
}
