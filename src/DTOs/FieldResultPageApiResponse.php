<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FieldApiResponseArray;
use \SDKRuntime\Models\DTO;

final class FieldResultPageApiResponse extends DTO
{
    public FieldApiResponseArray $items;

    public Pagination $pagination;
}
