<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719STTModelProvider,
    N61f95109c33ad36c729390593c474a655f9ca0e00403d6dbc107cf0f6c5cf04bLanguage
};
use \SDKRuntime\Attributes\{Format, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"keyPhrases":{"uniqueItems":true}}}')]
final class N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779eSpeechCaptureRequest extends DTO
{
    public bool $advancedFormatting;

    public Strings $customDictionary;

    public Strings $keyPhrases;

    #[Required]
    public N61f95109c33ad36c729390593c474a655f9ca0e00403d6dbc107cf0f6c5cf04bLanguage $language;

    #[Format('int32'), Range(min: 1, max: 5)]
    public int $maxSilence;

    #[Pattern('GOOGLE|AZURE')]
    public N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719STTModelProvider $provider;

    public bool $terminateOnKeyPhrase;

    #[Required, Format('int32'), Range(min: 1, max: 30)]
    public int $timeout;
}
