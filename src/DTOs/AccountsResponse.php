<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AccountArray;
use \SDKRuntime\Models\DTO;

final class AccountsResponse extends DTO
{
    public AccountArray $accounts;
}
