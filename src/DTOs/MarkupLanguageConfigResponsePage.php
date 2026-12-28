<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MarkupLanguageConfigResponseArray;
use \SDKRuntime\Models\DTO;

final class MarkupLanguageConfigResponsePage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public MarkupLanguageConfigResponseArray $results;
}
