<?php
namespace App\Http\Controllers;
use App\Models\Service; use App\Models\User; use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class UsersController extends Controller {
 public function index(Request $r){$users=User::with('service')->when($r->q,fn($q,$term)=>$q->where(fn($w)=>$w->where('nom','ilike',"%{$term}%")->orWhere('prenom','ilike',"%{$term}%")->orWhere('email','ilike',"%{$term}%")->orWhere('matricule','ilike',"%{$term}%")))->orderBy('nom')->paginate(12)->withQueryString();return view('users.index',compact('users'));}
 public function create(){$user=new User;$services=Service::orderBy('nom_service')->get();return view('users.form',compact('user','services'));}
 public function store(Request $r){$d=$this->validated($r);$d['password']=$r->validate(['password'=>['required','string','min:8','confirmed']])['password'];User::create($d);return redirect()->route('utilisateurs.index')->with('success','Utilisateur créé.');}
 public function edit(User $utilisateur){$user=$utilisateur;$services=Service::orderBy('nom_service')->get();return view('users.form',compact('user','services'));}
 public function update(Request $r,User $utilisateur){$d=$this->validated($r,$utilisateur);if($r->filled('password'))$d['password']=$r->validate(['password'=>['required','string','min:8','confirmed']])['password'];else unset($d['password']);$utilisateur->update($d);return redirect()->route('utilisateurs.index')->with('success','Utilisateur mis à jour.');}
 public function destroy(User $utilisateur){if($utilisateur->id===auth()->id())return back()->with('error','Vous ne pouvez pas supprimer votre propre compte.');if($utilisateur->assignments()->whereNull('date_retour')->exists())return back()->with('error','Cet utilisateur possède une affectation active.');$utilisateur->delete();return back()->with('success','Utilisateur supprimé.');}
 private function validated(Request $r,?User $user=null):array{return $r->validate(['matricule'=>['nullable','string','max:50',Rule::unique('users','matricule')->ignore($user?->id)],'nom'=>['required','string','max:100'],'prenom'=>['nullable','string','max:100'],'fonction'=>['nullable','string','max:100'],'email'=>['required','email','max:150',Rule::unique('users','email')->ignore($user?->id)],'role'=>['required',Rule::in(array_keys(User::ROLES))],'service_id'=>['nullable','exists:services,id'],'active'=>['required','boolean']]);}
}
