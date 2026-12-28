<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Collections\{TemplateFileApiResponseArray, TemplateTagApiResponseArray};
use \InfobipSDK\Enums\MessageChannel;
use \InfobipSDK\Enums\Ccaas\Resource1\Conversations\ByConversationId\Messages\Get\ContentType;
use \SDKRuntime\Models\DTO;

final class TemplateApiResponse extends DTO
{
    public TemplateFileApiResponseArray $attachments;

    public MessageChannel $channel;

    public stdClass $content;

    public ContentType $contentType;

    public string $createdAt;

    public bool $external;

    public string $id;

    public string $language;

    public string $languageCode;

    public string $name;

    public string $sender;

    public TemplateTagApiResponseArray $tags;

    public string $updatedAt;
}
