<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\TranscriptionProvider;
use \InfobipSDK\Enums\Calls\Resource1\Calls\ByCallId\Capture\Speech\Post\Language;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Transcription extends DTO
{
    public bool $advancedFormatting;

    public Strings $customDictionary;

    #[Required]
    public Language $language;

    #[Pattern('GOOGLE|AZURE|DEEPGRAM|SONIOX')]
    public TranscriptionProvider $provider;

    public bool $sendInterimResults;
}
