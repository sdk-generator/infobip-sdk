<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class SbcHosts extends DTO
{
    public Strings $backup;

    public Strings $primary;

    public Strings $subnets;
}
