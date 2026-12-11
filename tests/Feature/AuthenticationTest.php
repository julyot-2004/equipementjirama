<?php
namespace Tests\Feature;
use App\Models\User; use Illuminate\Foundation\Testing\RefreshDatabase; use Tests\TestCase;
class AuthenticationTest extends TestCase {
 use RefreshDatabase;
 public function test_login_page_is_accessible():void{$this->get('/login')->assertOk()->assertSee('Bienvenue');}
 public function test_user_can_log_in():void{$u=User::create(['nom'=>'Admin','prenom'=>'Test','email'=>'admin@test.local','password'=>'secret-password','role'=>User::ROLE_ADMIN,'active'=>true]);$this->post('/login',['email'=>$u->email,'password'=>'secret-password'])->assertRedirect('/dashboard');$this->assertAuthenticatedAs($u);}
}
