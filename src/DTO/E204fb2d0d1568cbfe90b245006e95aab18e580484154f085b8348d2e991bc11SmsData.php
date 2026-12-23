<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11TimeUnit,
    N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630TransliterationCode
};
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11SmsData extends DTO
{
    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Language $language;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11RegionalData $regional;

    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630TransliterationCode $transliteration;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11TimeUnit $validityPeriodTimeUnit;
}
