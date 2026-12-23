<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\GetAdAccountsResponseAdAccounts;
use \SDKRuntime\Models\DTO;

final class GetAdAccountsResponse extends DTO
{
    public GetAdAccountsResponseAdAccounts $adAccounts;
}
