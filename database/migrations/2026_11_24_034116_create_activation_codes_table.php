<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activation_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->index();
            $table->string('note')->nullable(); // Catatan internal tim (contoh: "Farhan - Tim Penulis")
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Berikan kode awal aktif untuk pengguna non-admin yang sudah ada agar tidak langsung terblokir
        $now = now();
        $admin = DB::table('users')->where('email', 'admin@genautopress.com')->first();
        $adminId = $admin ? $admin->id : null;

        $existingUsers = DB::table('users')
            ->where('email', '!=', 'admin@genautopress.com')
            ->get();

        foreach ($existingUsers as $user) {
            DB::table('activation_codes')->insert([
                'code' => 'GAP-' . strtoupper(substr(md5($user->email . 'seed_salt'), 0, 8)),
                'note' => $user->name . ' (Migrasi Awal Tim Internal)',
                'user_id' => $user->id,
                'is_active' => true,
                'activated_at' => $now,
                'revoked_at' => null,
                'created_by' => $adminId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activation_codes');
    }
};
