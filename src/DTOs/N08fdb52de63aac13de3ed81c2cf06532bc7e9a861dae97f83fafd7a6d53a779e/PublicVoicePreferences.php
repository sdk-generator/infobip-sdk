<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779e;

/**
 * PublicVoicePreferences
 *
 * Voice preferences.
 */
final class PublicVoicePreferences extends \SDKGenerator\Runtime\DTO
{
    public \InfobipSDK\Enums\PushApiGenderEnum $voiceGender;
    /**
     * Voice name in which text would be synthesized. More info about available languages and voices can be found [here](https://www.infobip.com/docs/voice-and-video/getting-started#text-to-speech-add-ons-and-options).
     */
    public \InfobipSDK\Enums\VoiceNameEnum $voiceName;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'voiceGender' => is_string($value) ? $this->voiceGender = \InfobipSDK\Enums\PushApiGenderEnum::from($value) : parent::assignMember($name, $value),
            'voiceName' => is_string($value) ? $this->voiceName = \InfobipSDK\Enums\VoiceNameEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
