<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTemplateCarouselCardHeaderType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class A4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512ReferralMediaVideo extends DTO
{
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTemplateCarouselCardHeaderType $type;

    #[RequestOnly]
    public string $url;
}
