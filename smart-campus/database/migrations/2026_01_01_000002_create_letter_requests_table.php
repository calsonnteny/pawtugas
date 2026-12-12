<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('letter_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('dosen_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('type');
            $t->text('purpose');
            $t->string('status')->default('diajukan');
            $t->text('admin_note')->nullable();
            $t->string('reference_no')->nullable();
            $t->unsignedInteger('fee')->default(0);
            $t->timestamp('paid_at')->nullable();
            $t->string('payment_ref')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('letter_requests'); }
};
