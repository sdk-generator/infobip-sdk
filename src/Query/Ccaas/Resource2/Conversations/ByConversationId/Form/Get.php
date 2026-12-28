<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Resource2\Conversations\ByConversationId\Form;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $formId;
}
