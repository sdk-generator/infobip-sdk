<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ImagePageResults;
use \SDKRuntime\Models\DTO;

final class ImagePage extends DTO
{
    public PageInfo $paging;

    public ImagePageResults $results;
}
