<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EmailTemplateListPageResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailTemplateListPage extends DTO
{
    #[Required]
    public PageInfo4 $paging;

    #[Required]
    public EmailTemplateListPageResults $results;
}
