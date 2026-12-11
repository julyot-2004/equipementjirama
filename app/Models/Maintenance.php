<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Maintenance extends Model { protected $table='maintenances'; protected $primaryKey='id_maintenance'; protected $fillable=['id_equipement','date_maintenance','type_maintenance','description','cout','statut']; protected function casts():array{return ['date_maintenance'=>'date','cout'=>'decimal:2'];} public function equipment(){return $this->belongsTo(Equipment::class,'id_equipement','id_equipement');} }
