<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Numbers;
use \SDKRuntime\Models\DTO;

final class BiometricVector extends DTO
{
    public Numbers $vector;
}
