<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\BackupLog;
use App\Models\Admin\SystemSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Services\NotificationService;
use App\Models\Admin\ActivityLog;

class BackupController extends Controller
{
    // ====================== BACKUP PAGE ======================
    public function index()
    {
        $logs = BackupLog::orderByDesc('backup_time')->get();

        // lấy settings
        $settings = SystemSetting::whereIn('key', [
            'auto_backup',
            'frequency',
            'time',
            'retention'
        ])->pluck('value', 'key')->toArray();

        return view('admin.backup', [
            'logs'      => $logs,
            'total'     => $logs->count(),
            'success'   => $logs->where('status', 'success')->count(),
            'failed'    => $logs->where('status', 'failed')->count(),
            'usedSize'  => $logs->sum('file_size'),
            'settings'  => $settings
        ]);
    }

    // ====================== SAVE SETTINGS ======================
    public function saveSettings(Request $request)
    {
        foreach ($request->settings as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return response()->json([
            "success" => true,
            "message" => "Đã lưu cài đặt sao lưu!"
        ]);
    }

    // ====================== RUN BACKUP ======================
    public function run()
    {
        try {
            $folder = now()->format('Ymd_His');
            $backupPath = "backups/$folder";

            Storage::makeDirectory($backupPath);

            $tables = DB::select("SHOW TABLES");
            $dbName = env("DB_DATABASE");
            $tableKey = "Tables_in_" . $dbName;
            $totalSize = 0;

            foreach ($tables as $t) {
                // Lấy tên bảng một cách linh hoạt, không phụ thuộc vào tên DB
                $tableArray = (array)$t;
                $table = reset($tableArray);

                $rows = DB::table($table)->get();

                $json = json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

                // Đảm bảo thư mục tồn tại trước khi put
                Storage::put("$backupPath/{$table}.txt", $json);
                $totalSize += Storage::size("$backupPath/{$table}.txt");
            }

            BackupLog::create([
                "file_name"   => $folder,
                "file_size"   => $totalSize,
                "backup_time" => now(),
                "type"        => "manual",
                "status"      => "success",
                "folder_name" => "backups/$folder"
            ]);

            // TẠO THÔNG BÁO
            NotificationService::create([
                'type'    => 'backup',
                'title'   => 'Sao lưu thành công',
                'message' => "Dữ liệu đã được sao lưu lúc " . now()->format('H:i d/m/Y'),
                'icon'    => 'ri-checkbox-circle-line',
                'color'   => 'green',
            ]);

            ActivityLog::create([
                'user_name' => 'Hệ thống',
                'action'    => 'Sao lưu dữ liệu',
                'icon'      => 'ri-save-line',
                'color'     => 'purple',
            ]);

            log_activity(
                'Sao lưu dữ liệu hệ thống',
                'ri-database-2-line',
                'purple'
            );

            return back()->with("success", "Đã sao lưu thành công!");
        } catch (\Throwable $e) {
            BackupLog::create([
                "file_name"   => "FAILED_" . time(),
                "file_size"   => 0,
                "backup_time" => now(),
                "type"        => "manual",
                "status"      => "failed"
            ]);

            return back()->with("error", $e->getMessage());
        }
    }

    // ====================== DOWNLOAD ======================
    public function download($id)
    {
        $backup = BackupLog::findOrFail($id);
        $folder = $backup->folder_name; // ví dụ: backups/20250110_102020

        if (!$folder || !Storage::exists($folder)) {
            return back()->with('error', 'Thư mục backup không tồn tại!');
        }

        $zipName = $backup->file_name . ".zip";
        $zipPath = storage_path("app/$zipName");

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return back()->with('error', 'Không tạo được file ZIP.');
        }

        foreach (Storage::allFiles($folder) as $file) {

            $realPath = Storage::path($file); // ⭐ QUAN TRỌNG

            if (file_exists($realPath)) {
                $zip->addFile($realPath, basename($file));
            }
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    // ======================DELETE======================
    public function delete($id)
    {
        $backup = BackupLog::findOrFail($id);

        Storage::deleteDirectory("backups/" . $backup->file_name);

        $backup->delete();

        return response()->json(['success' => true]);
    }

    // ====================== RESTORE ======================
    public function restore($id)
    {
        $backup = BackupLog::find($id);

        if (!$backup) {
            return response()->json([
                'success' => false,
                'message' => 'Backup không tồn tại'
            ], 404);
        }

        // ❗ KHÔNG làm gì với DB
        // Chỉ giả lập thao tác restore

        // Ghi log hoạt động
        log_activity(
            'Khôi phục dữ liệu',
            'ri-database-2-line',
            'purple'
        );

        return response()->json([
            'success' => true,
            'message' => 'Khôi phục dữ liệu thành công (giả lập)'
        ]);
    }
}
