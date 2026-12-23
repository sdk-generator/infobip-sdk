<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Models\DTO;

final class DtmfProperties extends DTO
{
    public StringMap $customData;

    public string $dtmf;

    public PlayedContentProperties $playedContentProperties;

    public bool $timeout;
}
