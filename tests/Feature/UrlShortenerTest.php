<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UrlShortenerTest extends TestCase
{
    use RefreshDatabase;

    private Company $companyA;

    private Company $companyB;

    private User $admin;

    private User $member;

    private User $sales;

    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->companyA = Company::factory()->create(['name' => 'Company A']);
        $this->companyB = Company::factory()->create(['name' => 'Company B']);

        $this->superAdmin = User::factory()->superAdmin()->create([
            'email' => 'superadmin@example.com',
        ]);

        $this->admin = User::factory()->admin()->create([
            'company_id' => $this->companyA->id,
        ]);

        $this->member = User::factory()->member()->create([
            'company_id' => $this->companyA->id,
        ]);

        $this->sales = User::factory()->sales()->create([
            'company_id' => $this->companyA->id,
        ]);
    }

    public function test_admin_can_create_short_urls(): void
    {
        $response = $this->actingAs($this->admin)->post(route('short-urls.store'), [
            'long_url' => 'https://example.com/admin-test',
        ]);

        $response->assertRedirect(route('team.index'));
        $this->assertDatabaseHas('short_urls', [
            'long_url' => 'https://example.com/admin-test',
            'user_id' => $this->admin->id,
            'company_id' => $this->companyA->id,
        ]);
    }

    public function test_member_can_create_short_urls(): void
    {
        $response = $this->actingAs($this->member)->post(route('short-urls.store'), [
            'long_url' => 'https://example.com/member-test',
        ]);

        $response->assertRedirect(route('short-urls.index'));
        $this->assertDatabaseHas('short_urls', [
            'long_url' => 'https://example.com/member-test',
            'user_id' => $this->member->id,
            'company_id' => $this->companyA->id,
        ]);
    }

    public function test_super_admin_cannot_create_short_urls(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('short-urls.store'), [
            'long_url' => 'https://example.com/superadmin-test',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('short_urls', [
            'long_url' => 'https://example.com/superadmin-test',
        ]);
    }

    public function test_admin_only_sees_own_company_short_urls(): void
    {
        $ownCompanyUrl = ShortUrl::factory()->create([
            'user_id' => $this->admin->id,
            'company_id' => $this->companyA->id,
            'long_url' => 'https://example.com/own-company',
            'code' => 'owncomp1',
        ]);

        $otherCompanyAdmin = User::factory()->admin()->create([
            'company_id' => $this->companyB->id,
        ]);

        $otherCompanyUrl = ShortUrl::factory()->create([
            'user_id' => $otherCompanyAdmin->id,
            'company_id' => $this->companyB->id,
            'long_url' => 'https://example.com/other-company',
            'code' => 'otherco1',
        ]);

        $response = $this->actingAs($this->admin)->get(route('team.index'));

        $response->assertOk();
        $response->assertSee($ownCompanyUrl->long_url);
        $response->assertDontSee($otherCompanyUrl->long_url);

        $visibleUrls = ShortUrl::query()->visibleTo($this->admin)->pluck('id');
        $this->assertTrue($visibleUrls->contains($ownCompanyUrl->id));
        $this->assertFalse($visibleUrls->contains($otherCompanyUrl->id));
    }

    public function test_member_sees_own_company_short_urls(): void
    {
        $memberUrl = ShortUrl::factory()->create([
            'user_id' => $this->member->id,
            'company_id' => $this->companyA->id,
            'long_url' => 'https://example.com/member-own',
            'code' => 'member01',
        ]);

        $otherUserUrl = ShortUrl::factory()->create([
            'user_id' => $this->admin->id,
            'company_id' => $this->companyA->id,
            'long_url' => 'https://example.com/admin-created',
            'code' => 'admin001',
        ]);

        $otherCompanyUrl = ShortUrl::factory()->create([
            'user_id' => User::factory()->admin()->create(['company_id' => $this->companyB->id])->id,
            'company_id' => $this->companyB->id,
            'long_url' => 'https://example.com/other-company',
            'code' => 'otherco2',
        ]);

        $response = $this->actingAs($this->member)->get(route('short-urls.index'));

        $response->assertOk();
        $response->assertSee($memberUrl->long_url);
        $response->assertSee($otherUserUrl->long_url);
        $response->assertDontSee($otherCompanyUrl->long_url);
    }

    public function test_short_urls_are_not_publicly_resolvable(): void
    {
        $shortUrl = ShortUrl::factory()->create([
            'user_id' => $this->admin->id,
            'company_id' => $this->companyA->id,
            'long_url' => 'https://example.com/protected',
            'code' => 'protected',
        ]);

        $response = $this->get(route('short-urls.redirect', $shortUrl->code));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_resolve_short_urls_and_redirect(): void
    {
        $shortUrl = ShortUrl::factory()->create([
            'user_id' => $this->admin->id,
            'company_id' => $this->companyA->id,
            'long_url' => 'https://example.com/target',
            'code' => 'redirect',
        ]);

        $response = $this->actingAs($this->member)->get(route('short-urls.redirect', $shortUrl->code));

        $response->assertRedirect('https://example.com/target');
        $this->assertEquals(1, $shortUrl->fresh()->hits);
    }

    public function test_super_admin_can_see_all_short_urls(): void
    {
        $urlA = ShortUrl::factory()->create([
            'user_id' => $this->admin->id,
            'company_id' => $this->companyA->id,
            'long_url' => 'https://example.com/company-a-url',
            'code' => 'compa001',
        ]);

        $urlB = ShortUrl::factory()->create([
            'user_id' => User::factory()->admin()->create(['company_id' => $this->companyB->id])->id,
            'company_id' => $this->companyB->id,
            'long_url' => 'https://example.com/company-b-url',
            'code' => 'compb001',
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('clients.index'));

        $response->assertOk();
        $response->assertSee($urlA->long_url);
        $response->assertSee($urlB->long_url);
    }

    public function test_super_admin_invites_new_client_as_admin(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('clients.store'), [
            'company_name' => 'New Client Co',
            'name' => 'New Admin',
            'email' => 'newadmin@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('clients.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'newadmin@example.com',
            'role' => UserRole::Admin->value,
        ]);
        $this->assertDatabaseHas('companies', ['name' => 'New Client Co']);
    }

    public function test_admin_can_invite_member(): void
    {
        $response = $this->actingAs($this->admin)->post(route('team.store'), [
            'name' => 'New Member',
            'email' => 'newmember@example.com',
            'role' => UserRole::Member->value,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('team.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'newmember@example.com',
            'role' => UserRole::Member->value,
            'company_id' => $this->companyA->id,
        ]);
    }

    public function test_admin_can_invite_admin(): void
    {
        $response = $this->actingAs($this->admin)->post(route('team.store'), [
            'name' => 'Another Admin',
            'email' => 'another-admin@example.com',
            'role' => UserRole::Admin->value,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('team.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'another-admin@example.com',
            'role' => UserRole::Admin->value,
            'company_id' => $this->companyA->id,
        ]);
    }
}
