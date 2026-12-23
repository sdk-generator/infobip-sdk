<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EmailRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class EmailRequest extends DTO
{
    #[Required, Items(min: 1)]
    public EmailRequestMessages $messages;

    public EmailMessageRequestOptions $options;
}
