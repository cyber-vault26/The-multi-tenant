Schema::create('ledgers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('organization_id')->constrained()->onDelete('cascade');
    $table->string('name');
    $table->integer('submain_id'); // 1=Assets, 8=Expenses, etc.
    $table->enum('status', ['active', 'deleted'])->default('active');
    
    // Audit columns
    $table->unsignedBigInteger('created_by')->nullable();
    $table->unsignedBigInteger('updated_by')->nullable();
    $table->unsignedBigInteger('deleted_by')->nullable();
    $table->timestamps();
    $table->softDeletes();
});