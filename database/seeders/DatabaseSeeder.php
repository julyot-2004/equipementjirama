<?php
namespace Database\Seeders;
use App\Models\Assignment; use App\Models\Category; use App\Models\Equipment; use App\Models\Localisation; use App\Models\Maintenance; use App\Models\Service; use App\Models\User; use Illuminate\Database\Seeder; use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run():void {
  $services=collect(['Informatique','Ressources humaines','Finance et comptabilité','Direction générale'])->mapWithKeys(fn($n)=>[$n=>Service::firstOrCreate(['nom_service'=>$n])]);
  $categories=collect(['Ordinateur','Imprimante','Serveur','Équipement réseau','Périphérique'])->mapWithKeys(fn($n)=>[$n=>Category::firstOrCreate(['nom_categorie'=>$n])]);
  $locations=collect([
   ['nom_localisation'=>'Siège - Salle informatique','adresse'=>'Antananarivo','batiment'=>'Bâtiment principal','salle'=>'Salle serveur'],
   ['nom_localisation'=>'Agence centrale','adresse'=>'Antananarivo','batiment'=>'Agence A','salle'=>'Bureau 1'],
   ['nom_localisation'=>'Atelier technique','adresse'=>'Antananarivo','batiment'=>'Atelier','salle'=>'Atelier réseau']
  ])->map(fn($d)=>Localisation::firstOrCreate(['nom_localisation'=>$d['nom_localisation']],$d));
  $accounts=[
   ['nom'=>'Administrateur','prenom'=>'Système','email'=>'admin@jirama.local','role'=>User::ROLE_ADMIN,'fonction'=>'Administrateur système','service_id'=>$services['Informatique']->id],
   ['nom'=>'Andry','prenom'=>'Responsable','email'=>'informatique@jirama.local','role'=>User::ROLE_RESP_INFO,'fonction'=>'Responsable informatique','service_id'=>$services['Informatique']->id],
   ['nom'=>'Hery','prenom'=>'Technicien','email'=>'technicien@jirama.local','role'=>User::ROLE_TECH,'fonction'=>'Technicien informatique','service_id'=>$services['Informatique']->id],
   ['nom'=>'Miora','prenom'=>'Responsable','email'=>'service@jirama.local','role'=>User::ROLE_SERVICE,'fonction'=>'Responsable de service','service_id'=>$services['Ressources humaines']->id]
  ];
  foreach($accounts as $a)User::updateOrCreate(['email'=>$a['email']],array_merge($a,['password'=>Hash::make('Jirama2026!'),'active'=>true]));
  $items=[
   ['JIR-PC-001','Ordinateur de bureau','Dell','OptiPlex 7090','SN-DELL-001','Fonctionnel','Ordinateur',0],
   ['JIR-PC-002','Ordinateur portable','HP','ProBook 450','SN-HP-002','Fonctionnel','Ordinateur',1],
   ['JIR-PR-001','Imprimante réseau','Canon','i-SENSYS','SN-CAN-003','En panne','Imprimante',2],
   ['JIR-SRV-001','Serveur applicatif','Dell','PowerEdge R650','SN-SRV-004','En maintenance','Serveur',0],
   ['JIR-NET-001','Switch réseau','Cisco','Catalyst 2960','SN-CIS-005','Fonctionnel','Équipement réseau',2]
  ];
  foreach($items as $s)Equipment::firstOrCreate(['code_inventaire'=>$s[0]],['designation'=>$s[1],'marque'=>$s[2],'modele'=>$s[3],'numero_serie'=>$s[4],'etat'=>$s[5],'id_categorie'=>$categories[$s[6]]->id,'id_localisation'=>$locations[$s[7]]->id,'date_acquisition'=>now()->subMonths(8)->toDateString(),'prix_acquisition'=>2500000]);
  $pc=Equipment::where('code_inventaire','JIR-PC-002')->first();$staff=User::where('email','service@jirama.local')->first();
  if($pc&&$staff&&!Assignment::where('id_equipement',$pc->id_equipement)->exists())Assignment::create(['id_equipement'=>$pc->id_equipement,'id_utilisateur'=>$staff->id,'date_affectation'=>now()->subDays(25)->toDateString(),'observation'=>'Affectation de démonstration']);
  $server=Equipment::where('code_inventaire','JIR-SRV-001')->first();
  if($server&&!Maintenance::where('id_equipement',$server->id_equipement)->exists())Maintenance::create(['id_equipement'=>$server->id_equipement,'date_maintenance'=>now()->subDays(2)->toDateString(),'type_maintenance'=>'Corrective','description'=>'Diagnostic et intervention de démonstration.','cout'=>150000,'statut'=>'En cours']);
 }
}
