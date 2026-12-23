<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ProfilePageResults;
use \SDKRuntime\Models\DTO;

final class ProfilePage extends DTO
{
    public PageInfo5 $paging;

    public ProfilePageResults $results;
}
