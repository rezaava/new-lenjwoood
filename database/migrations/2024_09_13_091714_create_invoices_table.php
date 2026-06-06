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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->text('fullname');
            $table->text('type');
            $table->text('vdm');
            $table->text('hvdm');
            $table->text('hkvdm');
            $table->text('vb');
            $table->text('hvb');
            $table->text('hkvb');
            $table->text('f');
            $table->text('hf');
            $table->text('hkf');
            $table->text('s3c');
            $table->text('hs3c');
            $table->text('hks3c');
            $table->text('gh');
            $table->text('hgh');
            $table->text('hkgh');
            $table->text('bt');
            $table->text('hbt');
            $table->text('hkbt');
            $table->text('pm');
            $table->text('hpm');
            $table->text('hkpm');
            $table->text('n');
            $table->text('hn');
            $table->text('hkn');
            $table->text('d');
            $table->text('hd');
            $table->text('hkd');
            $table->text('lm');
            $table->text('hlm');
            $table->text('hklm');
            $table->text('p');
            $table->text('hp');
            $table->text('hkp');
            $table->text('j');
            $table->text('ht25d');
            $table->text('hht25d');
            $table->text('jbya');
            $table->text('s20d');
            $table->text('hs20d');
            $table->text('jk');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
