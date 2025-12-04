<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
    Schema::create('literary_works', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->string('pengarang')->nullable();
        $table->year('tahun_terbit')->nullable();
        $table->string('kategori')->nullable();
        $table->text('ringkasan')->nullable();
        $table->timestamps();
    });
}
};
