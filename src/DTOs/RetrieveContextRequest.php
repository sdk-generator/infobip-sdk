<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class RetrieveContextRequest extends DTO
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
