<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotMediaScaleType;
use \SDKRuntime\Models\DTO;

final class ViberBotButtonMedia extends DTO
{
    public ViberBotMediaScaleType $imageScaleType;

    public string $imageUrl;
}
