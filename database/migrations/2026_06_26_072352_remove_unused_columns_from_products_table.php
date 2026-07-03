<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            // HAPUS FOREIGN KEY DULU
            $table->dropForeign(['rack_id']);
            $table->dropForeign(['supplier_id']);

            // BARU HAPUS KOLOM
            $table->dropColumn([
                'kode_barang',
                'stok_minimum',
                'harga_beli',
                'supplier_id',
                'rack_id',
                'deskripsi'
            ]);
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('kode_barang')->nullable();
            $table->integer('stok_minimum')->nullable();
            $table->decimal('harga_beli', 10, 2)->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->unsignedBigInteger('rack_id')->nullable();
            $table->text('deskripsi')->nullable();

            // BALIKIN FOREIGN KEY
            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('cascade');
            $table->foreign('rack_id')->references('id')->on('racks')->onDelete('cascade');
        });
    }
};