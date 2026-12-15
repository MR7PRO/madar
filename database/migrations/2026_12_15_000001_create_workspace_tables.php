<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('phone', 15)->unique();
            $t->string('email')->nullable();
            $t->timestamps();
        });
        Schema::create('plans', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->unsignedSmallInteger('days');
            $t->unsignedInteger('fee');
            $t->timestamps();
        });
        Schema::create('subscriptions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('member_id')->unique()->constrained();
            $t->foreignId('plan_id')->constrained();
            $t->date('ends_on')->index();
            $t->date('frozen_until')->nullable()->index();
            $t->unsignedInteger('balance')->index();
            $t->unsignedInteger('version')->default(1);
            $t->timestamps();
        });
        Schema::create('cycles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('subscription_id')->constrained();
            $t->date('starts_on');
            $t->date('ends_on');
            $t->unsignedInteger('fee');
            $t->timestamps();
            $t->index(['subscription_id', 'starts_on']);
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('cycle_id')->constrained();
            $t->foreignId('user_id')->constrained();
            $t->string('payer_name');
            $t->string('plan_name');
            $t->string('cashier_name');
            $t->enum('purpose', ['settle', 'renew']);
            $t->enum('method', ['cash', 'transfer']);
            $t->unsignedInteger('amount');
            $t->unsignedInteger('balance_after');
            $t->date('coverage_until');
            $t->timestamps();
            $t->index('created_at');
        });
        Schema::create('freezes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('subscription_id')->constrained();
            $t->foreignId('user_id')->constrained();
            $t->date('starts_on');
            $t->date('until');
            $t->date('resumed_on')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['freezes', 'payments', 'cycles', 'subscriptions', 'plans', 'members'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
