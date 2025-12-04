<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
    Schema::create('dictionaries', function (Blueprint $table) {
        $table->id();
        $table->string('term'); // term
        $table->text('arti');   // arti
        $table->string('sumber')->nullable(); // sumber
        $table->timestamps();
    });
}
};
