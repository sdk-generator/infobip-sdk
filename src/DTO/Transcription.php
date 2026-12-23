<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{Language, Provider};
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Transcription extends DTO
{
    public bool $advancedFormatting;

    public Strings $customDictionary;

    #[Required]
    public Language $language;

    #[Pattern('GOOGLE|AZURE|DEEPGRAM|SONIOX')]
    public Provider $provider;

    public bool $sendInterimResults;
}
