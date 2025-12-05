<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products'; // Opsional, tapi bagus untuk memastikan

    protected $fillable = [
        'kode_product', // Ganti 'sku' menjadi ini
        'name',
        'description',
        'stock',
        'price',
        'kategori', // store category properly (was misspelled before)
        'barcode',
    ];

    // Casts (optional) - ensure numeric values are numeric
    protected $casts = [
        'stock' => 'integer',
        'price' => 'decimal:2',
    ];

    /**
     * Computed attribute: nilai_stock = stock * price
     * Usage: $product->nilai_stock
     */
    public function getNilaiStockAttribute()
    {
        $stock = (int) ($this->stock ?? 0);
        $price = (float) ($this->price ?? 0);

        return $stock * $price;
    }
    
    
    public function checkIns()
    {
        return $this->hasMany(CheckIn::class);
    }

    public function checkOuts()
    {
        return $this->hasMany(CheckOut::class);
    }
    

}