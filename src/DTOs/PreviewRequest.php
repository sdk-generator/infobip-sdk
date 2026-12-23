<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class PreviewRequest extends DTO
{
    #[Pattern('^(TR|ES|PT|AUTODETECT)$')]
    public string $languageCode;

    #[Required, Length(min: 1)]
    public string $text;

    #[Pattern('^(TURKISH|GREEK|CYRILLIC|SERBIAN_CYRILLIC|BULGARIAN_CYRILLIC|CENTRAL_EUROPEAN|BALTIC|PORTUGUESE|COLOMBIAN|NON_UNICODE|NONE|ALL)$')]
    public string $transliteration;
}
