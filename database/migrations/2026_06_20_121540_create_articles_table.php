<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->text('descrizione');
            $table->decimal('prezzo', 8, 2)->nullable();
           
            $table->timestamps();
        });
    }

    /**
     * cancella- distrugge la tabella
     */
    public function down()
    {
        //  Schema::dropIfExists('articolos');
    }
};
