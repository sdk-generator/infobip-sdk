<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTemplateButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTemplateAppLinkButton extends DTO
{
    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTemplateButtonType $type;

    #[Length(min: 0, max: 500)]
    public string $androidScheme;

    #[Length(min: 0, max: 500)]
    public string $iosScheme;

    #[Length(min: 0, max: 28)]
    public string $text;

    #[Length(min: 0, max: 500)]
    public string $url;

    #[Length(min: 0, max: 500)]
    public string $urlPc;
}
