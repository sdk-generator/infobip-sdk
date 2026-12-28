<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class RecordOptions extends DTO
{
    public bool $beep;

    public string $escapeDigits;

    public string $identifier;

    #[Format('int32')]
    public int $maxSilence;
}
