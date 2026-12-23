<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{TimeUnit2, TransliterationCode};
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class SmsData extends DTO
{
    #[RequestOnly]
    public Language3 $language;

    public RegionalData $regional;

    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public TransliterationCode $transliteration;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public TimeUnit2 $validityPeriodTimeUnit;
}
