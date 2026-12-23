<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class GoToOptions extends DTO
{
    public string $countVariable;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $goToLimit;
}
