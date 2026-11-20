<?php

namespace Tests\Feature;

use App\Models\CategoryProduct;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Modul10Test extends TestCase
{
    use RefreshDatabase;

    private function product(): Product
    {
        return Product::create([
            'name_product' => 'Burger Keju', 'stock_product' => 10,
            'price_product' => 25000, 'desc_product' => 'Saus keju', 'id_category' => 1,
        ]);
    }

    public function test_product_list_contains_actions_and_delete_confirmation(): void
    {
        $product = $this->product();
        $this->get('/product')->assertOk()->assertSee('Rp. 25.000')
            ->assertSee('/product/'.$product->id_product.'/edit')
            ->assertSee('data-bs-target="#hapus'.$product->id_product.'"', false)
            ->assertSee('name="_method" value="DELETE"', false);
        $this->get('/product/addProduct')->assertOk()->assertSee('Tambah Data Produk');
    }

    public function test_product_detail_and_edit_display_existing_data(): void
    {
        $product = $this->product();
        $this->get('/product/'.$product->id_product)->assertOk()->assertSee('Burger Keju')->assertSee('Rp. 25.000');
        $this->get('/product/'.$product->id_product.'/edit')->assertOk()
            ->assertSee('value="Burger Keju"', false)->assertSee('name="_method" value="PUT"', false);
    }

    public function test_product_can_be_updated_without_changing_category(): void
    {
        $product = $this->product();
        $this->put('/product/'.$product->id_product, [
            'name_product' => 'Burger Baru', 'stock_product' => 0,
            'price_product' => 30000, 'desc_product' => 'Saus tomat', 'id_category' => 99,
        ])->assertRedirect('/product')->assertSessionHas('message', 'Data Berhasil Diupdate');
        $this->assertDatabaseHas('products', [
            'id_product' => $product->id_product, 'name_product' => 'Burger Baru',
            'stock_product' => 0, 'price_product' => 30000, 'id_category' => 1,
        ]);
    }

    public function test_invalid_update_keeps_database_and_old_form_input(): void
    {
        $product = $this->product();
        $url = '/product/'.$product->id_product.'/edit';
        $this->from($url)->put('/product/'.$product->id_product, [
            'name_product' => 'AB', 'stock_product' => -1,
            'price_product' => 'bukan angka', 'desc_product' => '',
        ])->assertRedirect($url)->assertSessionHasErrors(['name_product', 'stock_product', 'price_product', 'desc_product']);
        $this->get($url)->assertOk()->assertSee('value="AB"', false)->assertSee('Nama produk minimal 4 karakter.');
        $this->assertDatabaseHas('products', ['id_product' => $product->id_product, 'name_product' => 'Burger Keju']);
    }

    public function test_product_can_be_deleted(): void
    {
        $product = $this->product();
        $this->delete('/product/'.$product->id_product)->assertRedirect('/product')
            ->assertSessionHas('message', 'Data Berhasil Dihapus');
        $this->assertDatabaseMissing('products', ['id_product' => $product->id_product]);
    }

    public function test_missing_product_returns_404(): void
    {
        $this->get('/product/99999')->assertNotFound();
        $this->get('/product/99999/edit')->assertNotFound();
        $this->put('/product/99999', [])->assertNotFound();
        $this->delete('/product/99999')->assertNotFound();
    }

    public function test_categories_use_database_values_and_five_rows_per_page(): void
    {
        for ($i = 1; $i <= 6; $i++) {
            CategoryProduct::create(['category_name' => 'Kategori '.$i, 'description' => 'Deskripsi '.$i]);
        }
        $this->get('/category')->assertOk()->assertSee('Kategori 1')->assertSee('Deskripsi 1')
            ->assertDontSee('Kategori 6')->assertSee('Data Per Halaman: 5');
        $this->get('/category?page=2')->assertOk()->assertSee('Kategori 6')->assertDontSee('Kategori 1');
    }

    public function test_empty_lists_render_successfully(): void
    {
        $this->get('/category')->assertOk()->assertSee('Data yang anda cari tidak ada');
        $this->get('/product')->assertOk()->assertSee('Belum ada data produk.');
    }
}
