<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {


        Schema::create('donors', function(Blueprint $table){

            $table->id();

            $table->foreignId('user_id')
    ->nullable()
    ->constrained()
    ->nullOnDelete();

$table->string('nama', 255);
$table->string('nik', 20)->unique();
$table->enum('jenis_kelamin', ['L', 'P']);
$table->enum('golongan_darah', ['A', 'B', 'AB', 'O']);
$table->enum('rhesus', ['+', '-'])->default('+');
$table->date('tanggal_lahir');
$table->string('no_hp', 20);
$table->text('alamat');

$table->timestamps();

$table->index('user_id');
$table->index('golongan_darah');


        });


    }



    public function down(): void
    {

        Schema::dropIfExists('donors');

    }

};