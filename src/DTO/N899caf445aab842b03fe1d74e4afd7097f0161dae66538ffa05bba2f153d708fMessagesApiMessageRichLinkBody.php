<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageRichLinkBody extends DTO
{
    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageBodyType $type;

    public string $buttonText;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageCardOptions $cardOptions;

    public bool $isVideo;

    #[Pattern(''), Length(min: 1)]
    public string $redirectUrl;

    #[Length(min: 1)]
    public string $text;

    #[Pattern('')]
    public string $thumbnailUrl;

    #[Pattern(''), Length(min: 1)]
    public string $url;
}
