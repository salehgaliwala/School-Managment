<?php

namespace App\Services;

use App\Repositories\BaseRepository;
use App\Repositories\AcademicYearRepository;
use App\Models\AcademicYear;

class AcademicYearService extends BaseService
{
    /** @var AcademicYearRepository */
    protected BaseRepository $repository;

    public function __construct(AcademicYearRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getActiveYear(): ?AcademicYear
    {
        return $this->repository->getActive();
    }

    public function setActiveYear(string $id): void
    {
        $this->repository->all()->each(function ($year) {
            $year->update(['is_active' => false]);
        });

        $this->repository->update($id, ['is_active' => true]);
    }
}
