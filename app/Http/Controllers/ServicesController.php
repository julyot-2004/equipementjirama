<?php
namespace App\Http\Controllers;
use App\Models\Service; use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class ServicesController extends Controller {
 public function index(Request $r){$services=Service::withCount('users')->when($r->q,fn($q,$term)=>$q->where('nom_service','ilike',"%{$term}%"))->orderBy('nom_service')->paginate(10)->withQueryString();return view('services.index',compact('services'));}
 public function create(){return view('services.form',['service'=>new Service]);}
 public function store(Request $r){$d=$r->validate(['nom_service'=>['required','string','max:100','unique:services,nom_service'],'description'=>['nullable','string']]);Service::create($d);return redirect()->route('services.index')->with('success','Service ajouté avec succès.');}
 public function edit(Service $service){return view('services.form',compact('service'));}
 public function update(Request $r,Service $service){$d=$r->validate(['nom_service'=>['required','string','max:100',Rule::unique('services','nom_service')->ignore($service->id)],'description'=>['nullable','string']]);$service->update($d);return redirect()->route('services.index')->with('success','Service mis à jour.');}
 public function destroy(Service $service){if($service->users()->exists())return back()->with('error','Impossible de supprimer ce service : des utilisateurs y sont rattachés.');$service->delete();return back()->with('success','Service supprimé.');}
}
