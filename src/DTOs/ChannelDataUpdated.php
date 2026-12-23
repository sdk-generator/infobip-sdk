<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ChannelDataUpdatedType;
use \SDKRuntime\Models\DTO;

final class ChannelDataUpdated extends DTO
{
    public string $from;

    public string $property;

    public string $source;

    public string $sourceId;

    public string $to;

    public ChannelDataUpdatedType $type;
}
