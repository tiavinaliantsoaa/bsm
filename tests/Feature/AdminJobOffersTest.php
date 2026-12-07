<?php

namespace Tests\Feature;

use App\Repositories\AdminRepository;
use App\Repositories\JobOfferRepository;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AdminJobOffersTest extends TestCase
{
    private const PASSWORD = 'Secret-pass-2026';

    public function test_admin_pages_require_login(): void
    {
        $this->get('/admin/offres')->assertRedirect(route('admin.login'));
        $this->post('/admin/offres', $this->offer())->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_log_in_and_out(): void
    {
        $this->admin();

        $this->post('/admin/connexion', ['email' => 'RH@bsm-services.com', 'password' => self::PASSWORD])
            ->assertRedirect(route('admin.jobs.index'));
        $this->assertAuthenticated('admin');

        $this->post('/admin/deconnexion')->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->admin();

        $this->from('/admin/connexion')
            ->post('/admin/connexion', ['email' => 'rh@bsm-services.com', 'password' => 'wrong-password-1'])
            ->assertRedirect('/admin/connexion')
            ->assertSessionHasErrors('email');
        $this->assertGuest('admin');
    }

    public function test_login_is_rate_limited(): void
    {
        $this->admin();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/connexion', ['email' => 'rh@bsm-services.com', 'password' => 'wrong-password-1']);
        }

        $this->post('/admin/connexion', ['email' => 'rh@bsm-services.com', 'password' => self::PASSWORD])
            ->assertStatus(429);
    }

    public function test_bootstrap_admin_from_env_only_when_store_is_empty(): void
    {
        config(['admin.bootstrap.email' => 'boss@bsm-services.com', 'admin.bootstrap.password' => self::PASSWORD]);

        $this->post('/admin/connexion', ['email' => 'boss@bsm-services.com', 'password' => self::PASSWORD])
            ->assertRedirect(route('admin.jobs.index'));
        $this->assertSame(1, app(AdminRepository::class)->count());
    }

    public function test_legacy_offers_are_imported_once_and_listed_publicly(): void
    {
        $this->get('/recrutement')->assertOk()->assertSee('Chargé(e) d’affaires commercial');

        $jobs = app(JobOfferRepository::class);
        $this->assertCount(5, $jobs->all());

        $jobs->delete($jobs->all()[0]['id']);
        $this->assertCount(4, $jobs->all());
    }

    public function test_admin_can_create_edit_unpublish_and_delete_an_offer(): void
    {
        $this->actingAs($this->admin(), 'admin');

        $this->post('/admin/offres', $this->offer())->assertRedirect(route('admin.jobs.index'));

        $jobs = app(JobOfferRepository::class);
        $job = $jobs->findOpenBySlug('developpeur-web-laravel');
        $this->assertNotNull($job);
        $this->assertSame(['Développer des API.', 'Maintenir le site.'], $job['missions']);
        $this->get('/recrutement')->assertSee('Développeur web Laravel');
        $this->get('/contact?motif=candidature&poste=developpeur-web-laravel')->assertSee('Candidature — Développeur web Laravel');

        $this->put("/admin/offres/{$job['id']}", $this->offer(['title' => 'Développeur PHP senior']))
            ->assertRedirect(route('admin.jobs.index'));
        $this->assertSame('Développeur PHP senior', $jobs->find($job['id'])['title']);
        $this->assertSame('developpeur-web-laravel', $jobs->find($job['id'])['slug']);

        $this->patch("/admin/offres/{$job['id']}/publication")->assertRedirect();
        $this->assertFalse($jobs->find($job['id'])['open']);
        $this->get('/recrutement')->assertDontSee('Développeur PHP senior');

        $this->delete("/admin/offres/{$job['id']}")->assertRedirect(route('admin.jobs.index'));
        $this->assertNull($jobs->find($job['id']));
    }

    public function test_offer_validation(): void
    {
        $this->actingAs($this->admin(), 'admin');

        $this->from('/admin/offres/nouvelle')
            ->post('/admin/offres', $this->offer(['title' => '', 'missions' => '']))
            ->assertRedirect('/admin/offres/nouvelle')
            ->assertSessionHasErrors(['title', 'missions']);
    }

    public function test_offer_content_is_escaped_on_the_public_page(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $this->post('/admin/offres', $this->offer(['lead' => '<script>alert(1)</script>']));

        $this->get('/recrutement')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_admin_can_add_another_admin_but_not_delete_itself(): void
    {
        $me = $this->admin();
        $this->actingAs($me, 'admin');

        $this->post('/admin/administrateurs', [
            'name' => 'Recrutement',
            'email' => 'recrutement@bsm-services.com',
            'password' => 'Another-pass-2026',
            'password_confirmation' => 'Another-pass-2026',
        ])->assertRedirect(route('admin.admins.index'));
        $this->assertSame(2, app(AdminRepository::class)->count());

        $this->from('/admin/administrateurs')
            ->delete('/admin/administrateurs/'.$me->getAuthIdentifier())
            ->assertSessionHasErrors('admin');
        $this->assertSame(2, app(AdminRepository::class)->count());
    }

    private function admin(): Authenticatable
    {
        $doc = app(AdminRepository::class)->create('RH', 'rh@bsm-services.com', self::PASSWORD);

        return Auth::guard('admin')->getProvider()->retrieveById($doc['_id']);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function offer(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Développeur web Laravel',
            'pole' => 'Développement web',
            'contract' => 'CDI',
            'schedule' => 'Temps plein',
            'location' => 'Antananarivo',
            'lead' => 'Rejoignez une équipe technique dédiée.',
            'missions' => "Développer des API.\n\n  Maintenir le site.  ",
            'profile' => "Bac+4/5 en informatique.\nLaravel.",
            'open' => '1',
        ], $overrides);
    }
}
