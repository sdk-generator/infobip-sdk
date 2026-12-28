<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicPhoneJobArray;
use \SDKRuntime\Models\DTO;

final class HiyaPhoneJobPage extends DTO
{
    public KnowledgeBasePageInfo $paging;

    public PublicPhoneJobArray $results;
}
