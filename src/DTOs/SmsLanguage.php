<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SmsLanguageLanguageCode;
use \SDKRuntime\Models\DTO;

final class SmsLanguage extends DTO
{
    public SmsLanguageLanguageCode $languageCode;

    public bool $lockingShift;

    public bool $singleShift;
}
