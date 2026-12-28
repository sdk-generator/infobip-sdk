<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class AgentConfigApiModel extends DTO
{
    public BackgroundBlurSettingsApiModel $backgroundBlurSettings;

    #[Format('int32')]
    public int $wrapUpSeconds;
}
