<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MmsConfigurationArray;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class MmsConfigurations extends DTO
{
    public MmsConfigurationArray $configurations;

    #[Format('int32')]
    public int $totalCount;
}
