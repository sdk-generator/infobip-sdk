<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PlayedContentProperties extends DTO
{
    public int $duration;

    public bool $playedCompletely;
}
