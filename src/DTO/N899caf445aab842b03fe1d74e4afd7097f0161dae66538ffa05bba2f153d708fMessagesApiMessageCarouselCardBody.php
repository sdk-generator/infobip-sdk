<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageCarouselCardBody extends DTO
{
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageCardOptions $cardOptions;

    public bool $isVideo;

    public string $text;

    #[Pattern('')]
    public string $thumbnailUrl;

    public string $title;

    #[Pattern('')]
    public string $url;
}
