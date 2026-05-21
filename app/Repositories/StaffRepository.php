<?php

namespace App\Repositories;

use App\Models\Staff;
use App\Repositories\Contracts\StaffRepositoryInterface;

class StaffRepository extends BaseRepository implements StaffRepositoryInterface
{
    public function __construct(Staff $model) { parent::__construct($model); }
}
