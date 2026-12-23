<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Collections\{
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateApiResponseAttachments,
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateApiResponseTags
};
use \InfobipSDK\Enums\{
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ContentType,
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187MessageChannel
};
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateApiResponse extends DTO
{
    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateApiResponseAttachments $attachments;

    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187MessageChannel $channel;

    public stdClass $content;

    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ContentType $contentType;

    public string $createdAt;

    public bool $external;

    public string $id;

    public string $language;

    public string $languageCode;

    public string $name;

    public string $sender;

    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TemplateApiResponseTags $tags;

    public string $updatedAt;
}
