<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Complaint;
use Illuminate\Http\Request;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
      Schema::create('complaints', function (Blueprint $table) {
    $table->id();
    $table->foreignId('client_id');
    $table->foreignId('order_id')->nullable();
    $table->text('message');
    $table->string('type');
    $table->timestamps();
});
    }


};
