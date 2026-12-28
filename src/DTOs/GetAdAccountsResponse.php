<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AdAccountResponseArray;
use \SDKRuntime\Models\DTO;

final class GetAdAccountsResponse extends DTO
{
    public AdAccountResponseArray $adAccounts;
}
