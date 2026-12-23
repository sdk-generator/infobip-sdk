<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PublicCnamStatus extends DTO
{
    public PublicCnamDeliveryStatus $delivery;

    public PublicCnamStorageStatus $storage;
}
