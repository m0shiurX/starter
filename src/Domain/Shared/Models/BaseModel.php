<?php

declare(strict_types=1);

namespace Domain\Shared\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

abstract class BaseModel extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        $namespace = str_replace('Domain', 'Database\\Factories', get_called_class());
        $factory = $namespace.'Factory';

        return $factory::new();
    }
}
