<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Equipment extends Model {
 protected $table='equipements'; protected $primaryKey='id_equipement';
 protected $fillable=['code_inventaire','designation','marque','modele','numero_serie','date_acquisition','prix_acquisition','etat','id_categorie','id_localisation','archived_at'];
 protected function casts():array{return ['date_acquisition'=>'date','prix_acquisition'=>'decimal:2','archived_at'=>'datetime'];}
 public function category(){return $this->belongsTo(Category::class,'id_categorie');}
 public function localisation(){return $this->belongsTo(Localisation::class,'id_localisation');}
 public function assignments(){return $this->hasMany(Assignment::class,'id_equipement');}
 public function maintenances(){return $this->hasMany(Maintenance::class,'id_equipement');}
 public function currentAssignment(){return $this->hasOne(Assignment::class,'id_equipement')->whereNull('date_retour')->latestOfMany('date_affectation');}
}
