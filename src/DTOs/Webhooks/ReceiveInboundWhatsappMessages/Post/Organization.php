<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post;

use \SDKRuntime\Models\DTO;

final class Organization extends DTO
{
    public string $company;

    public string $department;

    public string $title;
}
