<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LanguageCode;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Language extends DTO
{
    #[RequestOnly]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LanguageCode $languageCode;
}
