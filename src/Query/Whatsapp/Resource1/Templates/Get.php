<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Whatsapp\Resource1\Templates;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\Whatsapp\Resource1\Templates\Get\Query\{Category, Language, Status};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $applicationId;

    public Category $category;

    public string $entityId;

    public Language $language;

    public string $name;

    public string $orderBy;

    #[Format('int32')]
    public int $page;

    public Strings $sender;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public Status $status;
}
