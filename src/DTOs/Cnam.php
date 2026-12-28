<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Cnam extends DTO
{
    public CnamDelivery $delivery;

    public CnamStorage $storage;
}
