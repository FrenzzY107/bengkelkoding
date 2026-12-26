<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daftar_poli', function (Blueprint $table) {

            // Tanggal kunjungan pasien
            $table->date('tanggal_periksa')
                ->nullable()
                ->after('no_antrian');

            // Status antrian pasien
            $table->enum('status_antrian', [
                'menunggu',
                'dipanggil',
                'diperiksa',
                'selesai'
            ])
                ->default('menunggu')
                ->after('tanggal_periksa');

            // Waktu pasien dipanggil
            $table->dateTime('waktu_panggil')
                ->nullable()
                ->after('status_antrian');

            // Waktu pemeriksaan dimulai
            $table->dateTime('waktu_mulai')
                ->nullable()
                ->after('waktu_panggil');

            // Mencegah nomor antrian ganda pada jadwal
            // dan tanggal kunjungan yang sama
            $table->unique(
                ['id_jadwal', 'tanggal_periksa', 'no_antrian'],
                'daftar_poli_antrian_harian_unique'
            );

        });

        // Menyesuaikan data lama yang sudah diperiksa
        DB::table('daftar_poli')
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('periksa')
                    ->whereColumn(
                        'periksa.id_daftar_poli',
                        'daftar_poli.id'
                    );
            })
            ->update([
                'status_antrian' => 'selesai'
            ]);
    }

    public function down(): void
    {
        Schema::table('daftar_poli', function (Blueprint $table) {

            $table->dropUnique(
                'daftar_poli_antrian_harian_unique'
            );

            $table->dropColumn([
                'tanggal_periksa',
                'status_antrian',
                'waktu_panggil',
                'waktu_mulai'
            ]);

        });
    }
};