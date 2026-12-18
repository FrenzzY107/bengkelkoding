
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obat', function (Blueprint $table) {
            $table->unsignedInteger('stok')->default(0);
        });

        Schema::table('detail_periksa', function (Blueprint $table) {
            $table->unsignedInteger('jumlah')->default(1);
        });
    }

    public function down(): void
    {
        Schema::table('detail_periksa', function (Blueprint $table) {
            $table->dropColumn('jumlah');
        });

        Schema::table('obat', function (Blueprint $table) {
            $table->dropColumn('stok');
        });
    }
};
