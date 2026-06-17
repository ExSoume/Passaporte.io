<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_events_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
{
    Schema::create('events', function (Blueprint $table) {
        $table->id();
        // Esta linha cria a coluna user_id e a conecta com a tabela users
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        
        // Outros campos do seu enunciado:
        $table->foreignId('category_id')->constrained();
        $table->string('title');
        $table->text('description');
        $table->dateTime('date_time');
        $table->string('location');
        $table->integer('capacity');
        $table->string('banner_path')->nullable();
        $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};