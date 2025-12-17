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
        Schema::create('lkp', function (Blueprint $table) {
            $table->id();

            $table->string('ticket')->unique();
            $table->string('dibuat_oleh')->nullable();
            $table->date('tanggal_kasus')->nullable();   
            $table->string('status')->nullable();        
            $table->string('direspon')->nullable();        
            $table->string('tempat')->nullable(); 
            $table->string('jenis')->nullable();       
            $table->string('kategori')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->string('unit_pic')->nullable();      
            $table->string('daop')->nullable();    
            $table->string('stasiun')->nullable();       
            $table->string('kereta_api')->nullable();    
            $table->string('no_sarana')->nullable(); 


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lkp');
    }
};
