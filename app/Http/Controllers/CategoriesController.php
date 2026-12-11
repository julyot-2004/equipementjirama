<?php
namespace App\Http\Controllers;
use App\Models\Category; use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class CategoriesController extends Controller {
 public function index(Request $r){$categories=Category::withCount('equipments')->when($r->q,fn($q,$term)=>$q->where('nom_categorie','ilike',"%{$term}%"))->orderBy('nom_categorie')->paginate(10)->withQueryString();return view('categories.index',compact('categories'));}
 public function create(){return view('categories.form',['category'=>new Category]);}
 public function store(Request $r){$d=$r->validate(['nom_categorie'=>['required','string','max:100','unique:categories,nom_categorie'],'description'=>['nullable','string']]);Category::create($d);return redirect()->route('categories.index')->with('success','Catégorie ajoutée.');}
 public function edit(Category $category){return view('categories.form',compact('category'));}
 public function update(Request $r,Category $category){$d=$r->validate(['nom_categorie'=>['required','string','max:100',Rule::unique('categories','nom_categorie')->ignore($category->id)],'description'=>['nullable','string']]);$category->update($d);return redirect()->route('categories.index')->with('success','Catégorie mise à jour.');}
 public function destroy(Category $category){if($category->equipments()->exists())return back()->with('error','Cette catégorie est utilisée par des équipements.');$category->delete();return back()->with('success','Catégorie supprimée.');}
}
