<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Models\DTO;

final class PlayProperties extends DTO
{
    public string $capturedDtmf;

    public StringMap $customData;

    public int $duration;

    public bool $playedCompletely;
}
