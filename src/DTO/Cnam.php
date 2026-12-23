<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Cnam extends DTO
{
    public CnamDelivery $delivery;

    public CnamStorage $storage;
}
