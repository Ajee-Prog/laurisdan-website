<?php

namespace App\Repositories;

use App\Models\Cclass;
use App\Repositories\BaseRepository;

/**
 * Class CclassRepository
 * @package App\Repositories
 * @version July 25, 2025, 10:24 am UTC
*/

class CclassRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'class_name',
        'class_code'
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Cclass::class;
    }
}
