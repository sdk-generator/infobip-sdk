<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotActionType;
use \SDKRuntime\Models\DTO;

final class ViberBotButtonAction extends DTO
{
    public string $actionBody;

    public ViberBotActionType $actionType;

    public ViberBotOpenMapLocation $openMapLocation;

    public ViberBotOpenUrlSettings $openUrlSettings;

    public bool $silent;
}
