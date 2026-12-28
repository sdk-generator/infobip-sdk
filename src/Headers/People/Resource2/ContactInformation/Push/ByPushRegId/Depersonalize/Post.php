<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\People\Resource2\ContactInformation\Push\ByPushRegId\Depersonalize;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Required]
    public string $AppCode;
}
