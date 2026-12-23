<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TagsApiResponseTags;
use \SDKRuntime\Models\DTO;

final class TagsApiResponse extends DTO
{
    public Pagination $pagination;

    public TagsApiResponseTags $tags;
}
