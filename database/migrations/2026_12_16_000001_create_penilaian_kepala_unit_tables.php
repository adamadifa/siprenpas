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
        Schema::create('penilaian_kepala_unit', function (Blueprint $table) {
            $table->id();
            $table->string('npp', 30)->nullable();
            $table->string('nama_kepala', 150);
            $table->string('kode_unit', 10);
            $table->string('semester', 20);
            $table->string('kode_ta', 20)->nullable();
            $table->date('tanggal_penilaian');
            $table->integer('total_skor')->default(0);
            $table->integer('skor_maksimal')->default(160);
            $table->decimal('nilai_akhir', 5, 2)->default(0);
            $table->string('kategori_nilai', 50)->nullable();
            $table->text('catatan')->nullable();
            $table->unsignedBigInteger('penilai_id')->nullable();
            $table->string('sekretaris_pesantren', 100)->default('Edin Kholidin, M.Si');
            $table->string('kabid_pendidikan', 100)->default('Heru Pamungkas, S.Si');
            $table->string('kabid_msdm', 100)->default('Ani Iriani, S.Pd');
            $table->timestamps();

            $table->index(['kode_unit', 'semester', 'tanggal_penilaian'], 'idx_pku_unit_sem_tgl');
        });

        Schema::create('penilaian_kepala_unit_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penilaian_kepala_unit_id')
                ->constrained('penilaian_kepala_unit')
                ->onDelete('cascade');
            $table->unsignedTinyInteger('no_item');
            $table->string('nama_aspek', 255);
            $table->unsignedTinyInteger('skor');
            $table->timestamps();

            $table->unique(['penilaian_kepala_unit_id', 'no_item'], 'uniq_pku_detail_item');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_kepala_unit_detail');
        Schema::dropIfExists('penilaian_kepala_unit');
    }
};
