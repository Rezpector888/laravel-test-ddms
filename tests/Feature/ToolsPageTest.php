<?php

namespace Tests\Feature;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class ToolsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_receives_unauthorized_json_from_the_tools_api(): void
    {
        $this->get(route('tools.data'))
            ->assertUnauthorized()
            ->assertJsonStructure(['message']);
    }

    public function test_viewer_can_read_the_api_but_cannot_change_tools_through_the_backend(): void
    {
        $this->withoutVite();
        $tool = $this->toolData();
        $id = $this->insertTool($tool);
        $this->signInAs('viewer');

        $this->get(route('tools.index'))
            ->assertOk()
            ->assertSee(route('tools.data'))
            ->assertDontSee($tool['name'])
            ->assertDontSee('Tambah peralatan');

        $this->getJson(route('tools.data'))
            ->assertOk()
            ->assertJsonPath('data.0.id', $id)
            ->assertJsonPath('data.0.category.name', 'Elektronik')
            ->assertJsonPath('data.0.is_active', true);

        $this->postJson(route('tools.store'), $tool)->assertForbidden();
        $this->putJson(route('tools.update', $id), $tool)->assertForbidden();
        $this->deleteJson(route('tools.destroy', $id))->assertForbidden();

        $this->assertDatabaseHas('tools', ['id' => $id, 'deleted_at' => null]);
    }

    public function test_admin_cannot_create_another_tool_with_a_duplicate_code(): void
    {
        $tool = $this->toolData();
        $this->signInAs('admin');

        $this->postJson(route('tools.store'), $tool)->assertCreated();
        $this->postJson(route('tools.store'), [...$tool, 'name' => 'Monitor cadangan'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('code');

        $this->assertDatabaseCount('tools', 1);

        $this->expectException(UniqueConstraintViolationException::class);
        $this->insertTool($tool);
    }

    public function test_admin_can_update_a_tool_without_changing_its_code(): void
    {
        $tool = $this->toolData();
        $id = $this->insertTool($tool);
        $this->signInAs('admin');

        $this->putJson(route('tools.update', $id), [...$tool, 'name' => 'Monitor rapat', 'is_active' => false])
            ->assertOk();

        $this->getJson(route('tools.data'))
            ->assertJsonPath('data.0.code', $tool['code'])
            ->assertJsonPath('data.0.name', 'Monitor rapat')
            ->assertJsonPath('data.0.is_active', false);
    }

    public function test_admin_can_delete_a_tool_and_reuse_its_code(): void
    {
        $tool = $this->toolData();
        $id = $this->insertTool($tool);
        $this->signInAs('admin');

        $this->deleteJson(route('tools.destroy', $id))->assertOk();
        $this->assertSoftDeleted('tools', ['id' => $id]);
        $this->getJson(route('tools.data'))->assertJsonPath('data', []);
        $this->postJson(route('tools.store'), $tool)->assertCreated();
    }

    /**
     * @return array{code: string, name: string, category_id: string, is_active: bool}
     */
    private function toolData(): array
    {
        $category = Str::uuid()->toString();
        DB::table('categories')->insert(['id' => $category, 'name' => 'Elektronik', 'description' => '']);

        return [
            'code' => 'TL-001',
            'name' => 'Monitor kantor',
            'category_id' => $category,
            'is_active' => true,
        ];
    }

    /**
     * @param  array{code: string, name: string, category_id: string, is_active: bool}  $tool
     */
    private function insertTool(array $tool): string
    {
        $id = Str::uuid()->toString();
        DB::table('tools')->insert(['id' => $id, ...$tool]);

        return $id;
    }

    private function signInAs(string $role): void
    {
        $this->post(route('login.store'), [
            'email' => $role.'@example.test',
            'password' => ucfirst($role).'Demo123!',
        ])->assertRedirectToRoute('dashboard');
    }
}
