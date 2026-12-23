<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FormApiResultPageItems;
use \SDKRuntime\Models\DTO;

final class FormApiResultPage extends DTO
{
    public FormApiResultPageItems $items;

    public Pagination $pagination;
}
