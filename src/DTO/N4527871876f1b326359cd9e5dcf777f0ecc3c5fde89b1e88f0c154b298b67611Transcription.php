<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{N61f95109c33ad36c729390593c474a655f9ca0e00403d6dbc107cf0f6c5cf04bLanguage, Provider};
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Transcription extends DTO
{
    public bool $advancedFormatting;

    public Strings $customDictionary;

    #[Required]
    public N61f95109c33ad36c729390593c474a655f9ca0e00403d6dbc107cf0f6c5cf04bLanguage $language;

    #[Pattern('GOOGLE|AZURE|DEEPGRAM|SONIOX')]
    public Provider $provider;

    public bool $sendInterimResults;
}
