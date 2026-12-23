<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AccountsResponseAccounts;
use \SDKRuntime\Models\DTO;

final class AccountsResponse extends DTO
{
    public AccountsResponseAccounts $accounts;
}
