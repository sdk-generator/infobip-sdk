<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Enums\{Channel2, E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ContentType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2CreateMessageApiRequest extends DTO
{
    #[Required]
    public Channel2 $channel;

    #[Required]
    public stdClass $content;

    #[Required]
    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ContentType $contentType;

    #[Required]
    public string $from;

    public string $replyToMessageId;

    #[Required]
    public string $to;
}
