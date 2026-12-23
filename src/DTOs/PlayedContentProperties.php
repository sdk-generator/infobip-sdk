<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PlayedContentProperties extends DTO
{
    public int $duration;

    public bool $playedCompletely;
}
