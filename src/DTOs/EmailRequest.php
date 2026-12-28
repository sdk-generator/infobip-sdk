<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Email\Resource4\Messages\Post\EmailMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class EmailRequest extends DTO
{
    #[Required, Length(min: 1)]
    public EmailMessageArray $messages;

    public EmailMessageRequestOptions $options;
}
