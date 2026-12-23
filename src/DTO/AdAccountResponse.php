<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AdAccountStatus;
use \SDKRuntime\Models\DTO;

final class AdAccountResponse extends DTO
{
    public string $currency;

    public string $id;

    public AdAccountStatus $status;

    public int $totalSpent;
}
