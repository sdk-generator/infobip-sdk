<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5Payment extends DTO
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
