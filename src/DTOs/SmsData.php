<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Omni\Resource1\Advanced\Post\Language;
use \InfobipSDK\Enums\TransliterationCode;
use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\TimeUnit;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class SmsData extends DTO
{
    #[RequestOnly]
    public Language $language;

    public RegionalData $regional;

    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public TransliterationCode $transliteration;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public TimeUnit $validityPeriodTimeUnit;
}
