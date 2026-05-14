<?php
// app/Models/Material.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = ['name','sku','unit','stock','min_stock'];

    public function inventoryLogs() {
        return $this->hasMany(InventoryLog::class);
    }
}