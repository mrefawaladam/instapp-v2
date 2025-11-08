<?php

namespace App\Domain\Contracts\Repositories;

interface BaseRepositoryInterface
{
    /**
     * Get all records
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all();

    /**
     * Find a record by ID
     *
     * @param int|string $id
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function find($id);

    /**
     * Create a new record
     *
     * @param array $data
     * @return \Illuminate\Database\Eloquent\Model
     */
    public function create(array $data);

    /**
     * Update a record
     *
     * @param int|string $id
     * @param array $data
     * @return bool
     */
    public function update($id, array $data);

    /**
     * Delete a record
     *
     * @param int|string $id
     * @return bool
     */
    public function delete($id);
}

