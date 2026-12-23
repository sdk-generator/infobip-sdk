<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{Language, Provider2};
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Transcription extends DTO
{
    public bool $advancedFormatting;

    public Strings $customDictionary;

    #[Required]
    public Language $language;

    #[Pattern('GOOGLE|AZURE|DEEPGRAM|SONIOX')]
    public Provider2 $provider;

    public bool $sendInterimResults;
}
