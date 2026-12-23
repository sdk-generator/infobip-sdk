<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\AdAccountResponse;
use \TypedArray\TypedCollection;

final class GetAdAccountsResponseAdAccounts extends TypedCollection
{
    protected AdAccountResponse $type;
}
