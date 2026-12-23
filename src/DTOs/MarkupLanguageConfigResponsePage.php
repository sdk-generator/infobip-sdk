<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MarkupLanguageConfigResponsePageResults;
use \SDKRuntime\Models\DTO;

final class MarkupLanguageConfigResponsePage extends DTO
{
    public PageInfo $paging;

    public MarkupLanguageConfigResponsePageResults $results;
}
