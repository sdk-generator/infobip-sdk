<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Enums\{
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2AuthorType,
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ContentType,
    N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection,
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187MessageChannel
};
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2MessageApiResponse extends DTO
{
    public string $authorId;

    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2AuthorType $authorType;

    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187MessageChannel $channel;

    public stdClass $content;

    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ContentType $contentType;

    public string $conversationId;

    public string $createdAt;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection $direction;

    public string $from;

    public string $id;

    public string $to;

    public string $updatedAt;
}
