<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Script;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UpdateScenarioRequest extends DTO
{
    public string $description;

    #[Required, Length(min: 1)]
    public string $name;

    public string $notifyContentType;

    public string $notifyUrl;

    public bool $record;

    #[Required]
    public Script $script;
}
