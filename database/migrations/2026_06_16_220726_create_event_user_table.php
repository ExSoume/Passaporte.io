<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_event_user_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
{
    Schema::create('event_user', function (Blueprint $table) {
        $table->id();
        // Conecta com o participante
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        // Conecta com o evento
        $table->foreignId('event_id')->constrained()->onDelete('cascade');
        
        // Campos adicionais pedidos pelo seu controller (withPivot)
        $table->string('ticket_code')->nullable();
        $table->string('status')->default('pending'); 
        
        $table->timestamps();
   });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_user');
    }
};