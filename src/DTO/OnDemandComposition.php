<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class OnDemandComposition extends DTO
{
    public bool $deleteCallRecordings;

    public MultiChannel $multiChannel;
}
