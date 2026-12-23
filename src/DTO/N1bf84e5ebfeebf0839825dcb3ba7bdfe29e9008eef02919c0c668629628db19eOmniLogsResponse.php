<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N1bf84e5ebfeebf0839825dcb3ba7bdfe29e9008eef02919c0c668629628db19eOmniLogsResponseResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N1bf84e5ebfeebf0839825dcb3ba7bdfe29e9008eef02919c0c668629628db19eOmniLogsResponse extends DTO
{
    #[ResponseOnly]
    public N1bf84e5ebfeebf0839825dcb3ba7bdfe29e9008eef02919c0c668629628db19eOmniLogsResponseResults $results;
}
