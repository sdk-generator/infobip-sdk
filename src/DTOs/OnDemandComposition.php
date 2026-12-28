<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OnDemandComposition extends DTO
{
    public bool $deleteCallRecordings;

    public MultiChannel $multiChannel;
}
