<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_category_list(): void
    {
        $response = $this->get(route('categories.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_category_list_renders_categories_in_a_data_table(): void
    {
        Category::factory()->create(['name' => 'Akses Akun']);

        $response = $this->actingAs(User::factory()->superAdmin()->create())
            ->get(route('categories.index'));

        $response->assertOk()
            ->assertSee('id="categoryTable"', false)
            ->assertSeeInOrder(['No.', 'Nama Kategori', 'Jumlah Tiket', 'Aksi'])
            ->assertSee('Nama Kategori')
            ->assertSee('Jumlah Tiket')
            ->assertSee('Akses Akun')
            ->assertSee("jQuery('#categoryTable').DataTable", false);
    }

    public function test_super_admin_can_create_a_category(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create());

        $response = $this->post(route('categories.store'), [
            'name' => 'Hardware Baru',
            'modal' => 'createCategoryModal',
        ]);

        $response->assertRedirect(route('categories.index'))
            ->assertSessionHas('status', 'Kategori berhasil ditambahkan.');
        $this->assertDatabaseHas('categories', ['name' => 'Hardware Baru']);
    }

    public function test_category_name_is_required_and_unique(): void
    {
        $user = User::factory()->superAdmin()->create();
        $category = Category::factory()->create(['name' => 'Kategori Existing']);
        $this->actingAs($user);

        $this->from(route('categories.index'))
            ->post(route('categories.store'), ['name' => '', 'modal' => 'createCategoryModal'])
            ->assertRedirect(route('categories.index'))
            ->assertSessionHasErrors(['name']);

        $this->from(route('categories.index'))
            ->post(route('categories.store'), ['name' => $category->name, 'modal' => 'createCategoryModal'])
            ->assertRedirect(route('categories.index'))
            ->assertSessionHasErrors(['name' => 'Nama kategori sudah digunakan.']);
    }

    public function test_updating_a_category_also_updates_its_tickets(): void
    {
        $user = User::factory()->superAdmin()->create();
        $category = Category::factory()->create(['name' => 'Nama Sebelum']);
        $user->tickets()->create([
            'subject' => 'Category rename behavior',
            'description' => 'This ticket should keep its category.',
            'category' => $category->name,
            'priority' => 'medium',
            'status' => 'open',
        ]);
        $this->actingAs($user);

        $response = $this->put(route('categories.update', $category), [
            'name' => 'Nama Sesudah',
            'modal' => 'editCategoryModal-'.$category->id,
        ]);

        $response->assertRedirect(route('categories.index'))
            ->assertSessionHas('status', 'Kategori berhasil diperbarui.');
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Nama Sesudah']);
        $this->assertDatabaseHas('tickets', [
            'subject' => 'Category rename behavior',
            'category' => 'Nama Sesudah',
        ]);
    }

    public function test_category_can_be_updated_without_changing_its_existing_name(): void
    {
        $category = Category::factory()->create(['name' => 'Kategori Tetap']);
        $this->actingAs(User::factory()->superAdmin()->create());

        $response = $this->put(route('categories.update', $category), [
            'name' => 'Kategori Tetap',
            'modal' => 'editCategoryModal-'.$category->id,
        ]);

        $response->assertRedirect(route('categories.index'))
            ->assertSessionHas('status', 'Kategori berhasil diperbarui.');
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Kategori Tetap']);
    }

    public function test_category_in_use_by_any_user_cannot_be_deleted(): void
    {
        $category = Category::factory()->create(['name' => 'Kategori Dipakai']);
        User::factory()->create()->tickets()->create([
            'subject' => 'Ticket using category',
            'description' => 'This category is in use.',
            'category' => $category->name,
            'priority' => 'low',
            'status' => 'open',
        ]);
        $this->actingAs(User::factory()->superAdmin()->create());

        $response = $this->delete(route('categories.destroy', $category));

        $response->assertRedirect()
            ->assertSessionHasErrors([
                'category' => 'Kategori tidak dapat dihapus karena masih digunakan oleh tiket.',
            ]);
        $this->assertModelExists($category);
    }

    public function test_super_admin_can_delete_an_unused_category(): void
    {
        $category = Category::factory()->create(['name' => 'Kategori Tidak Dipakai']);
        $this->actingAs(User::factory()->superAdmin()->create());

        $response = $this->delete(route('categories.destroy', $category));

        $response->assertRedirect(route('categories.index'))
            ->assertSessionHas('status', 'Kategori berhasil dihapus.');
        $this->assertModelMissing($category);
    }

    public function test_category_delete_action_uses_a_confirmation_modal(): void
    {
        $category = Category::factory()->create(['name' => 'Kategori Konfirmasi']);

        $response = $this->actingAs(User::factory()->superAdmin()->create())
            ->get(route('categories.index'));

        $response->assertOk()
            ->assertSee('data-bs-target="#deleteCategoryModal-'.$category->id.'"', false)
            ->assertSee('id="deleteCategoryModal-'.$category->id.'"', false)
            ->assertSee('action="'.route('categories.destroy', $category).'"', false);
    }

    public function test_category_names_are_escaped_in_the_category_page(): void
    {
        $user = User::factory()->superAdmin()->create();
        Category::factory()->create(['name' => '<script>alert("x")</script>']);

        $response = $this->actingAs($user)->get(route('categories.index'));

        $response->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert("x")</script>', false);
    }
}
