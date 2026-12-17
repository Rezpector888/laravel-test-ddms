<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class CategoriesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('categories.index'))->assertRedirectToRoute('login');
    }

    public function test_viewer_can_read_categories_in_name_order_without_soft_deleted_rows(): void
    {
        $this->withoutVite();

        DB::table('categories')->insert([
            ['id' => Str::uuid()->toString(), 'name' => 'Perkakas', 'description' => 'Alat kerja bengkel.', 'deleted_at' => null],
            ['id' => Str::uuid()->toString(), 'name' => 'Aksesori', 'description' => 'Perlengkapan pendukung.', 'deleted_at' => null],
            ['id' => Str::uuid()->toString(), 'name' => 'Kategori lama', 'description' => 'Arsip.', 'deleted_at' => now()],
        ]);

        $this->post(route('login.store'), [
            'email' => 'viewer@example.test',
            'password' => 'ViewerDemo123!',
        ])->assertRedirectToRoute('dashboard');

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSeeInOrder(['Aksesori', 'Perlengkapan pendukung.', 'Perkakas', 'Alat kerja bengkel.'])
            ->assertDontSee('Kategori lama')
            ->assertDontSee('Tambah kategori')
            ->assertDontSee('Edit kategori')
            ->assertDontSee('Hapus kategori');
    }

    public function test_admin_sees_an_empty_state_when_there_are_no_categories(): void
    {
        $this->withoutVite();

        $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'AdminDemo123!',
        ])->assertRedirectToRoute('dashboard');

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Belum ada kategori.')
            ->assertSee('Tambah kategori');
    }

    public function test_admin_can_create_a_category_from_the_list(): void
    {
        $this->withoutVite();

        $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'AdminDemo123!',
        ])->assertRedirectToRoute('dashboard');

        $category = [
            'name' => 'Perkakas listrik',
            'description' => 'Alat kerja dengan sumber daya listrik.',
        ];

        $this->post(route('categories.store'), $category)
            ->assertRedirectToRoute('categories.index')
            ->assertSessionHas('createdCategoryName', $category['name']);

        $this->assertDatabaseHas('categories', $category);

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('berhasil ditambahkan')
            ->assertSee($category['description']);
    }

    public function test_admin_can_create_categories_with_empty_or_missing_descriptions(): void
    {
        $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'AdminDemo123!',
        ])->assertRedirectToRoute('dashboard');

        $this->post(route('categories.store'), [
            'name' => 'Perkakas',
            'description' => '',
        ])->assertRedirectToRoute('categories.index');

        $this->post(route('categories.store'), [
            'name' => 'Aksesori',
        ])->assertRedirectToRoute('categories.index');

        $this->assertDatabaseHas('categories', ['name' => 'Perkakas', 'description' => '']);
        $this->assertDatabaseHas('categories', ['name' => 'Aksesori', 'description' => '']);
    }

    public function test_missing_name_reopens_the_dialog_with_errors_and_old_input(): void
    {
        $this->withoutVite();

        $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'AdminDemo123!',
        ])->assertRedirectToRoute('dashboard');

        $this->fromRoute('categories.index')->post(route('categories.store'), [
            'description' => 'Alat kerja bengkel.',
        ])->assertRedirectToRoute('categories.index');

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('data-open-on-load', false)
            ->assertSee('Alat kerja bengkel.')
            ->assertSee('Masukkan nama kategori.');

        $this->assertDatabaseCount('categories', 0);
    }

    public function test_viewer_cannot_create_a_category_by_posting_directly(): void
    {
        $this->post(route('login.store'), [
            'email' => 'viewer@example.test',
            'password' => 'ViewerDemo123!',
        ])->assertRedirectToRoute('dashboard');

        $this->post(route('categories.store'), [
            'name' => 'Perkakas',
            'description' => 'Alat kerja bengkel.',
        ])->assertForbidden();

        $this->assertDatabaseCount('categories', 0);
    }

    public function test_admin_can_edit_a_category_from_its_row(): void
    {
        $this->withoutVite();

        $categoryId = Str::uuid()->toString();
        DB::table('categories')->insert([
            'id' => $categoryId,
            'name' => 'Perkakas listrik',
            'description' => 'Alat kerja dengan sumber daya listrik.',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'AdminDemo123!',
        ])->assertRedirectToRoute('dashboard');

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('aria-label="Edit kategori Perkakas listrik"', false)
            ->assertSee('aria-label="Hapus kategori Perkakas listrik"', false)
            ->assertSee('value="Perkakas listrik"', false);

        $this->put(route('categories.update', $categoryId), [
            'name' => 'Perkakas bengkel',
            'description' => '',
        ])->assertRedirectToRoute('categories.index');

        $this->assertDatabaseHas('categories', [
            'id' => $categoryId,
            'name' => 'Perkakas bengkel',
            'description' => '',
        ]);

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('berhasil diperbarui')
            ->assertDontSee('Perkakas listrik');
    }

    public function test_invalid_edit_reopens_only_the_selected_category_dialog(): void
    {
        $this->withoutVite();

        $categoryId = Str::uuid()->toString();
        DB::table('categories')->insert([
            ['id' => $categoryId, 'name' => 'Aksesori', 'description' => 'Deskripsi awal.'],
            ['id' => Str::uuid()->toString(), 'name' => 'Perkakas', 'description' => 'Alat bengkel.'],
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'AdminDemo123!',
        ])->assertRedirectToRoute('dashboard');

        $this->fromRoute('categories.index')->put(route('categories.update', $categoryId), [
            'description' => 'Deskripsi yang belum disimpan.',
        ])->assertRedirectToRoute('categories.index');

        $response = $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Masukkan nama kategori.')
            ->assertSee('Deskripsi yang belum disimpan.');

        $this->assertMatchesRegularExpression(
            '/<dialog id="edit-category-'.preg_quote($categoryId, '/').'"[^>]*data-open-on-load/',
            $response->getContent(),
        );
        $this->assertSame(1, substr_count($response->getContent(), 'data-open-on-load'));
        $this->assertDatabaseHas('categories', ['id' => $categoryId, 'description' => 'Deskripsi awal.']);
    }

    public function test_admin_soft_deletes_a_category_without_deleting_its_tools(): void
    {
        $this->withoutVite();

        $categoryId = Str::uuid()->toString();
        DB::table('categories')->insert(['id' => $categoryId, 'name' => 'Perkakas', 'description' => 'Alat bengkel.']);
        DB::table('tools')->insert([
            'id' => Str::uuid()->toString(),
            'category_id' => $categoryId,
            'code' => 'TL-001',
            'name' => 'Palu',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'AdminDemo123!',
        ])->assertRedirectToRoute('dashboard');

        $this->delete(route('categories.destroy', $categoryId))->assertRedirectToRoute('categories.index');

        $this->assertSoftDeleted('categories', ['id' => $categoryId]);
        $this->assertDatabaseHas('tools', ['code' => 'TL-001', 'category_id' => $categoryId, 'deleted_at' => null]);

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('berhasil dihapus')
            ->assertSee('Belum ada kategori.')
            ->assertDontSee('aria-label="Edit kategori Perkakas"', false);
    }

    public function test_viewer_cannot_edit_or_delete_a_category_by_requesting_the_routes_directly(): void
    {
        $categoryId = Str::uuid()->toString();
        DB::table('categories')->insert(['id' => $categoryId, 'name' => 'Perkakas', 'description' => 'Alat bengkel.']);

        $this->post(route('login.store'), [
            'email' => 'viewer@example.test',
            'password' => 'ViewerDemo123!',
        ])->assertRedirectToRoute('dashboard');

        $this->put(route('categories.update', $categoryId), ['name' => 'Aksesori'])->assertForbidden();
        $this->delete(route('categories.destroy', $categoryId))->assertForbidden();

        $this->assertDatabaseHas('categories', ['id' => $categoryId, 'name' => 'Perkakas', 'deleted_at' => null]);
    }

    public function test_list_displays_all_categories_on_one_page(): void
    {
        $this->withoutVite();

        $categories = [];

        for ($number = 1; $number <= 16; $number++) {
            $categories[] = [
                'id' => Str::uuid()->toString(),
                'name' => sprintf('Kategori %02d', $number),
                'description' => 'Deskripsi kategori',
            ];
        }

        DB::table('categories')->insert($categories);

        $this->post(route('login.store'), [
            'email' => 'viewer@example.test',
            'password' => 'ViewerDemo123!',
        ])->assertRedirectToRoute('dashboard');

        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSeeInOrder(['Kategori 01', 'Kategori 15', 'Kategori 16'])
            ->assertDontSee('Berikutnya');
    }
}
