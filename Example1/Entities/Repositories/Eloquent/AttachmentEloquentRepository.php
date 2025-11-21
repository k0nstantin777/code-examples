<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Repositories\Eloquent;

use App\Services\Example1\Entities\Models\Attachment;
use App\Services\Example1\Entities\Repositories\AttachmentRepository;
use Illuminate\Database\Eloquent\Model;
use RootCode\StorageRepository\Database\Eloquent\BaseEloquentRepository;

class AttachmentEloquentRepository extends BaseEloquentRepository implements AttachmentRepository
{
    protected function getModel(): Model
    {
        return Attachment::make();
    }
}
