<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::table('books', function (Blueprint $table) {
        // Tambahkan kolom views dengan default 0 setelah kolom stock
        $table->integer('views')->default(0)->after('stock');
    });
}

public function down(): void
{
    Schema::table('books', function (Blueprint $table) {
        $table->dropColumn('views');
    });
}
};
