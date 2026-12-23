<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Recording3CallRecordings, Recording3ComposedFiles};
use \SDKRuntime\Models\DTO;

final class Recording3 extends DTO
{
    public Recording3CallRecordings $callRecordings;

    public Recording3ComposedFiles $composedFiles;
}
