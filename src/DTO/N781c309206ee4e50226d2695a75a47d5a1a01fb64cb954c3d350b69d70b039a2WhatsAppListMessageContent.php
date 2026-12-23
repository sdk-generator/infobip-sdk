<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppListMessageContentSections;
use \InfobipSDK\Enums\N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppMessageContentType;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppListMessageContent extends DTO
{
    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppMessageContentType $type;

    public string $body;

    public string $button;

    public string $footer;

    #[Discriminator('type', ['DOCUMENT' => N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppDocumentHeader::class, 'IMAGE' => N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppImageHeader::class, 'TEXT' => N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppTextHeader::class, 'VIDEO' => N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppVideoHeader::class])]
    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppDocumentHeader|N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppImageHeader|N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppTextHeader|N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppVideoHeader $header;

    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppListMessageContentSections $sections;
}
