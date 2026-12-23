<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\FieldResultPageApiResponseItems;
use \SDKRuntime\Models\DTO;

final class FieldResultPageApiResponse extends DTO
{
    public FieldResultPageApiResponseItems $items;

    public Pagination $pagination;
}
