<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Zalo\Resource1\Sender\BySender\Templates\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Payment extends DTO
{
    #[Required, Length(min: 1, max: 100)]
    public string $accountName;

    #[Required, Length(min: 1)]
    public string $amount;

    #[Required, Length(min: 1, max: 100)]
    public string $bankAccount;

    #[Required, Pattern('\\d{6}'), Length(min: 1)]
    public string $bankCode;

    #[Required, Length(min: 0, max: 90)]
    public string $note;
}
