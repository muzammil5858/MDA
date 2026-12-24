<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HeadingSector extends Model {
    protected $fillable = ['name'];
    public function sectors() { return $this->belongsToMany(Sector::class, 'heading_sector_sector'); }
}
