<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2WebFormSubmissionApiRequest extends DTO
{
    public Strings $attachmentIds;

    public Strings $cc;

    #[Required, Length(min: 1)]
    public string $content;

    #[Required, Length(min: 1)]
    public string $from;

    public string $subject;
}
