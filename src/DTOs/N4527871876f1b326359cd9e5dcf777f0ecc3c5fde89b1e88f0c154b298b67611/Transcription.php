<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611;

/**
 * Transcription
 */
final class Transcription extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'language',
    ];

    protected const array VALIDATION = [
        'provider' => [
            'pattern' => 'GOOGLE|AZURE|DEEPGRAM|SONIOX',
        ],
    ];

    /**
     * Toggles enhanced text formatting features like punctuation, proper casing, numeral normalization, and disfluency filtering. Defaults to `false`.
     */
    public bool $advancedFormatting;
    /**
     * Array of custom words used for more accurate transcription.
     */
    public \TypedArray\StringArray $customDictionary;
    public \InfobipSDK\Enums\Language\N61f95109c33ad36c729390593c474a655f9ca0e00403d6dbc107cf0f6c5cf04bEnum $language;
    /**
     * Speech-to-text provider to use. Defaults to `AZURE`.
     */
    public \InfobipSDK\Enums\ProviderEnum $provider {
        set {
            $this->assigning('provider', $value);
            $this->provider = $value;
        }
    }
    /**
     * Flag indicating whether interim transcription results should be sent.
     */
    public bool $sendInterimResults;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'advancedFormatting' => is_bool($value) ? $this->advancedFormatting = $value : parent::assignMember($name, $value),
            'customDictionary' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->customDictionary = $list : parent::assignMember($name, $value),
            'language' => is_string($value) ? $this->language = \InfobipSDK\Enums\Language\N61f95109c33ad36c729390593c474a655f9ca0e00403d6dbc107cf0f6c5cf04bEnum::from($value) : parent::assignMember($name, $value),
            'provider' => is_string($value) ? $this->provider = \InfobipSDK\Enums\ProviderEnum::from($value) : parent::assignMember($name, $value),
            'sendInterimResults' => is_bool($value) ? $this->sendInterimResults = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
