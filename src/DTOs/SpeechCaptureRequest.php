<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{Language, SpeechCaptureRequestProvider};
use \SDKRuntime\Attributes\{Format, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"keyPhrases":{"uniqueItems":true}}}')]
final class SpeechCaptureRequest extends DTO
{
    public bool $advancedFormatting;

    public Strings $customDictionary;

    public Strings $keyPhrases;

    #[Required]
    public Language $language;

    #[Format('int32'), Range(min: 1, max: 5)]
    public int $maxSilence;

    #[Pattern('GOOGLE|AZURE')]
    public SpeechCaptureRequestProvider $provider;

    public bool $terminateOnKeyPhrase;

    #[Required, Format('int32'), Range(min: 1, max: 30)]
    public int $timeout;
}
