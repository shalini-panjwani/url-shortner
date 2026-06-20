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

    public function test_admin_cannot_create_short_urls(): void
    {
        $response = $this->actingAs($this->admin)->post(route('short-urls.store'), [
            'long_url' => 'https://example.com/admin-test',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('short_urls', [
            'long_url' => 'https://example.com/admin-test',
        ]);
    }

    public function test_member_cannot_create_short_urls(): void
    {
        $response = $this->actingAs($this->member)->post(route('short-urls.store'), [
            'long_url' => 'https://example.com/member-test',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('short_urls', [
            'long_url' => 'https://example.com/member-test',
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

    public function test_admin_only_sees_short_urls_not_created_in_own_company(): void
    {
        $ownCompanyUrl = ShortUrl::factory()->create([
            'user_id' => $this->sales->id,
            'company_id' => $this->companyA->id,
            'long_url' => 'https://example.com/own-company',
            'code' => 'owncomp1',
        ]);

        $otherCompanySales = User::factory()->sales()->create([
            'company_id' => $this->companyB->id,
        ]);

        $otherCompanyUrl = ShortUrl::factory()->create([
            'user_id' => $otherCompanySales->id,
            'company_id' => $this->companyB->id,
            'long_url' => 'https://example.com/other-company',
            'code' => 'otherco1',
        ]);

        $response = $this->actingAs($this->admin)->get(route('team.index'));

        $response->assertOk();
        $response->assertSee($otherCompanyUrl->long_url);
        $response->assertDontSee($ownCompanyUrl->long_url);
    }

    public function test_member_only_sees_short_urls_not_created_by_themselves(): void
    {
        $memberUrl = ShortUrl::factory()->create([
            'user_id' => $this->member->id,
            'company_id' => $this->companyA->id,
            'long_url' => 'https://example.com/member-own',
            'code' => 'member01',
        ]);

        $otherUserUrl = ShortUrl::factory()->create([
            'user_id' => $this->sales->id,
            'company_id' => $this->companyA->id,
            'long_url' => 'https://example.com/sales-created',
            'code' => 'sales001',
        ]);

        $response = $this->actingAs($this->member)->get(route('short-urls.index'));

        $response->assertOk();
        $response->assertSee($otherUserUrl->long_url);
        $response->assertDontSee($memberUrl->long_url);
    }

    public function test_short_urls_are_not_publicly_resolvable(): void
    {
        $shortUrl = ShortUrl::factory()->create([
            'user_id' => $this->sales->id,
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
            'user_id' => $this->sales->id,
            'company_id' => $this->companyA->id,
            'long_url' => 'https://example.com/target',
            'code' => 'redirect',
        ]);

        $response = $this->actingAs($this->member)->get(route('short-urls.redirect', $shortUrl->code));

        $response->assertRedirect('https://example.com/target');
        $this->assertEquals(1, $shortUrl->fresh()->hits);
    }

    public function test_super_admin_cannot_see_global_short_url_list(): void
    {
        ShortUrl::factory()->create([
            'user_id' => $this->sales->id,
            'company_id' => $this->companyA->id,
            'long_url' => 'https://example.com/hidden-from-superadmin',
            'code' => 'hidden001',
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('short-urls.index'));

        $response->assertForbidden();
    }

    public function test_super_admin_invites_new_client_as_admin(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('clients.store'), [
            'company_name' => 'New Client Co',
            'name' => 'New Admin',
            'email' => 'newadmin@example.com',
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
        ]);

        $response->assertRedirect(route('team.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'newmember@example.com',
            'role' => UserRole::Member->value,
            'company_id' => $this->companyA->id,
        ]);
    }

    public function test_admin_cannot_invite_admin(): void
    {
        $response = $this->actingAs($this->admin)->post(route('team.store'), [
            'name' => 'Another Admin',
            'email' => 'another-admin@example.com',
            'role' => UserRole::Admin->value,
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'another-admin@example.com']);
    }

    public function test_sales_can_create_short_urls(): void
    {
        $response = $this->actingAs($this->sales)->post(route('short-urls.store'), [
            'long_url' => 'https://example.com/sales-created-url',
        ]);

        $response->assertRedirect(route('short-urls.index'));
        $this->assertDatabaseHas('short_urls', [
            'long_url' => 'https://example.com/sales-created-url',
            'user_id' => $this->sales->id,
            'company_id' => $this->companyA->id,
        ]);
    }
}
