<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Account;
use \TypedArray\TypedCollection;

final class AccountsResponseAccounts extends TypedCollection
{
    protected Account $type;
}
