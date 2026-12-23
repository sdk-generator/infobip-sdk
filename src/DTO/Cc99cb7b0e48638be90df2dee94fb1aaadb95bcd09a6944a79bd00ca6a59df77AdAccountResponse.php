<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77AdAccountStatus;
use \SDKRuntime\Models\DTO;

final class Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77AdAccountResponse extends DTO
{
    public string $currency;

    public string $id;

    public Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77AdAccountStatus $status;

    public int $totalSpent;
}
