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
        Schema::create('organizations', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->text('vision');
            $t->text('mission');
            $t->text('about')->nullable();
            // alamat/sekretariat
            $t->string('address_line')->nullable();
            $t->string('district')->nullable();
            $t->string('city')->nullable();
            $t->string('province')->nullable();
            $t->string('postal_code')->nullable();
            // kontak
            $t->string('contact_phone')->nullable();
            $t->string('contact_email')->nullable();
            $t->string('whatsapp_link')->nullable();
            $t->string('website_url')->nullable();
            // media
            $t->string('logo_path')->nullable();
            $t->string('masjid_photo_path')->nullable();
            // sosial & preferensi
            $t->jsonb('social_links')->nullable(); // {"instagram":"...","facebook":"..."}
            $t->string('locale_default')->default('id');
            // meta tambahan (SEO dsb.)
            $t->jsonb('meta')->nullable();
            $t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
