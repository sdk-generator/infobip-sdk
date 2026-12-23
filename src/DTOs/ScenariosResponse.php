<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ScenariosResponseScenarios;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class ScenariosResponse extends DTO
{
    #[ResponseOnly]
    public ScenariosResponseScenarios $scenarios;
}
