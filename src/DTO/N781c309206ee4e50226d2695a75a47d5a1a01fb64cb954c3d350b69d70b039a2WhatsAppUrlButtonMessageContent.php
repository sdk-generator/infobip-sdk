<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppMessageContentType;
use \SDKRuntime\Models\DTO;

final class N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppUrlButtonMessageContent extends DTO
{
    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppMessageContentType $type;

    public string $body;

    public string $displayText;

    public string $footer;

    public string $header;

    public string $url;
}
