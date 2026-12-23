<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5Voucher extends DTO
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
