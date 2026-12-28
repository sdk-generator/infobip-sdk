<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Resource2\Conversations\ByConversationId\Form\Assign;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Required]
    public string $formId;
}
