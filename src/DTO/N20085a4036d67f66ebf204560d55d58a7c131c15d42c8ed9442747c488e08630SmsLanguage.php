<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LanguageCode;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsLanguage extends DTO
{
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LanguageCode $languageCode;

    public bool $lockingShift;

    public bool $singleShift;
}
