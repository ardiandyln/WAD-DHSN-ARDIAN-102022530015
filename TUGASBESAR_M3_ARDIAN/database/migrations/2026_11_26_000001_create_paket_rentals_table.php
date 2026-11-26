<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('paket_rentals', function (Blueprint $table) {
            $table->id();                                              
            $table->string('nama_paket', 100)->unique();               
            $table->enum('jenis_paket', ['Lepas Kunci', 'All-in', 'Luar Kota']);
            $table->unsignedTinyInteger('durasi');                     
            $table->unsignedInteger('harga');                          
            $table->json('fasilitas')->nullable();                     
            $table->text('ketentuan');
            $table->timestamps();                                      
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_rentals');
    }
};
