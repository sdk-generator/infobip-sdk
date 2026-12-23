<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MediaStreamConfigPageResults;
use \SDKRuntime\Models\DTO;

final class MediaStreamConfigPage extends DTO
{
    public PageInfo $paging;

    public MediaStreamConfigPageResults $results;
}
