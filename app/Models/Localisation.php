<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Localisation extends Model { protected $fillable=['nom_localisation','adresse','batiment','salle']; public function equipments(){return $this->hasMany(Equipment::class,'id_localisation');} }
