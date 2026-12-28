<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FormApiResponseArray;
use \SDKRuntime\Models\DTO;

final class FormApiResultPage extends DTO
{
    public FormApiResponseArray $items;

    public Pagination $pagination;
}
