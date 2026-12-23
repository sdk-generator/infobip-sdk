<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchCreateResponseResults;
use \SDKRuntime\Models\DTO;

final class CreateCompaniesResponse2002 extends DTO
{
    public BatchCreateResponseResults $results;
}
