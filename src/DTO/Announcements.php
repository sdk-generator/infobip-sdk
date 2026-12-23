<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Announcements extends DTO
{
    public AnnouncementCallee $callee;

    public AnnouncementCaller $caller;
}
