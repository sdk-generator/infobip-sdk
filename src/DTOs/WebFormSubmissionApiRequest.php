<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WebFormSubmissionApiRequest extends DTO
{
    public Strings $attachmentIds;

    public Strings $cc;

    #[Required, Length(min: 1)]
    public string $content;

    #[Required, Length(min: 1)]
    public string $from;

    public string $subject;
}
