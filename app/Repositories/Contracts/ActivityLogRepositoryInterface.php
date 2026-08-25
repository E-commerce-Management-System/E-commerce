<?php

namespace App\Repositories\Contracts;

interface ActivityLogRepositoryInterface extends RepositoryInterface
{
    public function filtered(array $filters, int $perPage = 15);
}