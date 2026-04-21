<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite không enforce ENUM constraint, chỉ cần update ở application level.
        // Với MySQL: cần thay đổi ENUM definition.
        // Migration này dùng để ghi nhận thay đổi logic:
        // Status mới: pending, confirmed, delivering, completed, cancelled
        // Đây là no-op với SQLite.
    }

    public function down(): void
    {
        //
    }
};
