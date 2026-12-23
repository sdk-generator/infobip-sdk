<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchCriteria extends DTO
{
    public StringMap $filter;

    #[Required]
    public string $searchExp;
}
