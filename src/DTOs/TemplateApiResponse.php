<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Collections\{TemplateApiResponseAttachments, TemplateApiResponseTags};
use \InfobipSDK\Enums\{ContentType2, MessageChannel};
use \SDKRuntime\Models\DTO;

final class TemplateApiResponse extends DTO
{
    public TemplateApiResponseAttachments $attachments;

    public MessageChannel $channel;

    public stdClass $content;

    public ContentType2 $contentType;

    public string $createdAt;

    public bool $external;

    public string $id;

    public string $language;

    public string $languageCode;

    public string $name;

    public string $sender;

    public TemplateApiResponseTags $tags;

    public string $updatedAt;
}
