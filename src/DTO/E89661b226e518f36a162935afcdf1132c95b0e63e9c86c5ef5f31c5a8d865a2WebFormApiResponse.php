<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationChannel;
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2WebFormApiResponse extends DTO
{
    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationChannel $channel;

    public string $createdAt;

    public string $destination;

    public bool $enabled;

    public string $id;

    public string $name;

    public Strings $tagIds;

    public string $updatedAt;

    public string $url;
}
