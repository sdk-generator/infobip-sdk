<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PublicCnamStatus extends DTO
{
    public PublicCnamDeliveryStatus $delivery;

    public PublicCnamStorageStatus $storage;
}
