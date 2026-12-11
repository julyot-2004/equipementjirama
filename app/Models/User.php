<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
 use HasFactory, Notifiable;
 public const ROLE_ADMIN='admin', ROLE_RESP_INFO='responsable_informatique', ROLE_TECH='technicien_informatique', ROLE_SERVICE='responsable_service';
 public const ROLES=[self::ROLE_ADMIN=>'Administrateur',self::ROLE_RESP_INFO=>'Responsable informatique',self::ROLE_TECH=>'Technicien informatique',self::ROLE_SERVICE=>'Responsable de service'];
 protected $fillable=['matricule','nom','prenom','fonction','email','password','role','service_id','active'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array { return ['password'=>'hashed','active'=>'boolean','email_verified_at'=>'datetime']; }
 public function service(){return $this->belongsTo(Service::class);}
 public function assignments(){return $this->hasMany(Assignment::class,'id_utilisateur');}
 public function hasRole(string $role):bool{return $this->role===$role;}
 public function hasAnyRole(array $roles):bool{return in_array($this->role,$roles,true);}
 public function getFullNameAttribute():string{return trim(($this->prenom??'').' '.$this->nom);}
 public function getRoleLabelAttribute():string{return self::ROLES[$this->role]??$this->role;}
}
