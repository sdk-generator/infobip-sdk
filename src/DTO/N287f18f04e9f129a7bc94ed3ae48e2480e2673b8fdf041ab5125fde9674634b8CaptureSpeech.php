<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Length, Range, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"keyPhrases":{"uniqueItems":true}}}')]
final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CaptureSpeech extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'captureSpeech';

    public bool $advancedFormatting;

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallbackUrl $callback;

    public Strings $customDictionary;

    public Strings $keyPhrases;

    #[Required, Length(min: 1)]
    public string $language;

    #[Format('int32'), Range(min: 1, max: 5)]
    public int $maxSilence;

    public bool $terminateOnKeyPhrase;

    #[Format('int32'), Range(min: 1, max: 30)]
    public int $timeout;
}
