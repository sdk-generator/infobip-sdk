<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConferenceLogPageResults;
use \SDKRuntime\Models\DTO;

final class ConferenceLogPage extends DTO
{
    public PageInfo $paging;

    public ConferenceLogPageResults $results;
}
