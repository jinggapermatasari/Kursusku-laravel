<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditObserver
{
    // Mencatat data baru
    public function created(Model $model): void
    {
        $this->record(
            $model,
            'CREATE',
            'Menambahkan data ' . class_basename($model) .
            ' dengan ID ' . $model->getKey()
        );
    }

    // Mencatat perubahan data
    public function updated(Model $model): void
    {
        $changes = $model->getChanges();

        unset(
            $changes['updated_at'],
            $changes['created_at']
        );

        if (empty($changes)) {
            return;
        }

        $fields = implode(', ', array_keys($changes));

        $this->record(
            $model,
            'UPDATE',
            'Mengubah data ' . class_basename($model) .
            ' dengan ID ' . $model->getKey() .
            '. Kolom yang diubah: ' . $fields
        );
    }

    // Mencatat penghapusan data
    public function deleted(Model $model): void
    {
        $this->record(
            $model,
            'DELETE',
            'Menghapus data ' . class_basename($model) .
            ' dengan ID ' . $model->getKey()
        );
    }

    // Menyimpan aktivitas ke tabel audit_logs
    private function record(
        Model $model,
        string $action,
        string $description
    ): void {
        $user = Auth::user();

        AuditLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'System',
            'role' => $user?->role ?? 'System',
            'action' => $action,
            'module' => class_basename($model),
            'record_id' => $model->getKey(),
            'description' => $description,
            'ip_address' => Request::ip(),
        ]);
    }
}
