<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Voucher extends DTO
{
    #[Required, Length(min: 1, max: 40)]
    public string $condition;

    #[Required, Length(min: 0, max: 30)]
    public string $endDate;

    #[Required, Length(min: 1, max: 30)]
    public string $name;

    #[Required, Length(min: 0, max: 30)]
    public string $startDate;

    #[Required, Length(min: 1, max: 25)]
    public string $voucherCode;
}
