<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Assignment extends Model { protected $table='affectations'; protected $primaryKey='id_affectation'; protected $fillable=['id_equipement','id_utilisateur','date_affectation','date_retour','observation']; protected function casts():array{return ['date_affectation'=>'date','date_retour'=>'date'];} public function equipment(){return $this->belongsTo(Equipment::class,'id_equipement','id_equipement');} public function user(){return $this->belongsTo(User::class,'id_utilisateur');} }
