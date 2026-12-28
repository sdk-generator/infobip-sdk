<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TagApiResponseArray;
use \SDKRuntime\Models\DTO;

final class TagsApiResponse extends DTO
{
    public Pagination $pagination;

    public TagApiResponseArray $tags;
}
