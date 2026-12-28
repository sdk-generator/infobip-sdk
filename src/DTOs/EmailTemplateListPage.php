<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EmailTemplateListItemArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailTemplateListPage extends DTO
{
    #[Required]
    public PageApplicationPageInfo $paging;

    #[Required]
    public EmailTemplateListItemArray $results;
}
