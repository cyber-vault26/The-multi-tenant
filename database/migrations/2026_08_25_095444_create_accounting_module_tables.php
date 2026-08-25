<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Category (Assets, Liabilities, etc.)
        Schema::create('accounting_masters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->string('name'); 
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Submain (Current Assets, Non-current, etc.)
        Schema::create('accounting_submains', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->foreignId('master_id')->constrained('accounting_masters');
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });

        // 3. Ledgers (Bank Accounts, Cash, etc.)
        Schema::create('ledgers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->foreignId('submain_id')->constrained('accounting_submains');
            $table->string('name');
            $table->enum('status', ['active', 'deleted'])->default('active');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 4. Subsidiaries (The actual accounts)
        Schema::create('subsidiaries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->foreignId('ledger_id')->constrained('ledgers');
            $table->string('name');
            $table->enum('type', ['supplier','customer','staff','stock','asset','others','saving','loan']);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 5. Transaction Vouchers (The entries)
        Schema::create('transaction_vouchers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->string('reference_no');
            $table->enum('voucher_type', ['receipt','payment','journal','purchases','sales']);
            $table->unsignedBigInteger('dr_account'); 
            $table->unsignedBigInteger('cr_account'); 
            $table->decimal('amount', 18, 2);
            $table->date('date_');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_vouchers');
        Schema::dropIfExists('subsidiaries');
        Schema::dropIfExists('ledgers');
        Schema::dropIfExists('accounting_submains');
        Schema::dropIfExists('accounting_masters');
    }
};
