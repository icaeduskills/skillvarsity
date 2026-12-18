<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['name', 'machine_name', 'status'];

    public function items()
    {
        return $this->hasMany(MenuItem::class)->orderBy('order');
    }

    public function parent_items()
    {
        return $this->hasMany(MenuItem::class)->whereNull('parent_id')->orderBy('order');
    }
}
