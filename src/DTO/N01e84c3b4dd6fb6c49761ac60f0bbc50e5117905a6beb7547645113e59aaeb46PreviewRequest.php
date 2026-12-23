<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N01e84c3b4dd6fb6c49761ac60f0bbc50e5117905a6beb7547645113e59aaeb46PreviewRequest extends DTO
{
    #[Pattern('^(TR|ES|PT|AUTODETECT)$')]
    public string $languageCode;

    #[Required, Length(min: 1)]
    public string $text;

    #[Pattern('^(TURKISH|GREEK|CYRILLIC|SERBIAN_CYRILLIC|BULGARIAN_CYRILLIC|CENTRAL_EUROPEAN|BALTIC|PORTUGUESE|COLOMBIAN|NON_UNICODE|NONE|ALL)$')]
    public string $transliteration;
}
