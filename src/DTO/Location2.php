<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Location2 extends DTO
{
    public Altitude $altitude;

    public Position $position;

    public Radius $radius;
}
