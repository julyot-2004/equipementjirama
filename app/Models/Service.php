<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Service extends Model { protected $fillable=['nom_service','description']; public function users(){return $this->hasMany(User::class);} }
