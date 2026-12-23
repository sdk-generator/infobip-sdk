<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N2a53d681c9399f766b0cfff54e0469d04419b36fc1603e6db03e69cc8ad55f34RetrieveContextRequest extends DTO
{
    #[Format('int32')]
    public int $k;

    #[Required]
    public string $message;

    #[Format('int32')]
    public int $reRankK;

    public string $sessionId;

    public bool $useSharedHistory;
}
