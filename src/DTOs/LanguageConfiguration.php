<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Sms\Resource1\Preview\Post\Language;
use \SDKRuntime\Models\DTO;

final class LanguageConfiguration extends DTO
{
    public Language $language;

    public string $transliteration;
}
