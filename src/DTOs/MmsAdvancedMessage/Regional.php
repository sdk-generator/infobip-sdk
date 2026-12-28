<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\MmsAdvancedMessage;

use \InfobipSDK\DTOs\MmsSouthKoreaOptions;
use \SDKRuntime\Models\DTO;

final class Regional extends DTO
{
    public MmsSouthKoreaOptions $southKorea;
}
