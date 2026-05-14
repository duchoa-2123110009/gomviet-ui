<?php
// app/Models/InventoryLog.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLog extends Model
{
    protected $fillable = [
        'material_id','type','quantity','unit','workshop_id','reference','note'
    ];

    public function material() {
        return $this->belongsTo(Material::class);
    }

    public function workshop() {
        return $this->belongsTo(Workshop::class);
    }
}