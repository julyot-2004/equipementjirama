<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model { protected $fillable=['nom_categorie','description']; public function equipments(){return $this->hasMany(Equipment::class,'id_categorie');} }
