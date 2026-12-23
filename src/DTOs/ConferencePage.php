<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConferencePageResults;
use \SDKRuntime\Models\DTO;

final class ConferencePage extends DTO
{
    public PageInfo $paging;

    public ConferencePageResults $results;
}
