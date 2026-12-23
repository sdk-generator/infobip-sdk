<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentConfigApiModel extends DTO
{
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866BackgroundBlurSettingsApiModel $backgroundBlurSettings;

    #[Format('int32')]
    public int $wrapUpSeconds;
}
