<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Email\Resource1\Templates\ByTemplateId\Attachments;

use \SDKRuntime\Request\UriParams;

final class ByAttachmentId extends UriParams
{
    public string $attachmentId;

    public int $templateId;
}
