<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Staff;
use App\Models\Jawatankuasa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UsersImport implements ToModel, WithHeadingRow, WithValidation, WithBatchInserts, WithChunkReading
{
    use Importable;
    
    public $imported = 0;
    public $duplicates = 0;
    public $staffCreated = 0;
    public $jkAssigned = 0;
    
    private $existingEmails = [];
    private $startTime;
    private $defaultJK;

    public function __construct()
    {
        set_time_limit(300);
        
        $this->startTime = microtime(true);
        
        Log::info('Loading existing emails...');
        $this->existingEmails = User::pluck('email')->toArray();
        $this->existingEmails = array_flip($this->existingEmails);
        Log::info('Loaded ' . count($this->existingEmails) . ' existing emails.');
        
        $this->defaultJK = Jawatankuasa::first();
        
        if (!$this->defaultJK) {
            Log::warning('No default jawatankuasa found! Creating one...');
            $this->defaultJK = Jawatankuasa::create([
                'nama_jawatankuasa' => 'Jawatankuasa Akademik',
                'tahun' => date('Y'),
                'status' => 'aktif'
            ]);
        }
    }

    public function model(array $row)
    {
        // 🔥 Support 2 column: nama, email
        $name = trim($row['nama'] ?? $row['name'] ?? '');
        $email = trim($row['email'] ?? '');
        
        // 🔥 Support column lain (optional)
        $password = $row['password'] ?? 'password123';
        $role = $row['role'] ?? 'user';
        $staffId = $row['staff_id'] ?? 'STF' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $jawatan = $row['jawatan'] ?? '';
        $departmentId = $row['department_id'] ?? 4;
        $jkName = $row['jawatankuasa'] ?? null;
        $perananDalamJK = $row['peranan_dalam_jk'] ?? 'Ahli Jawatankuasa';
        $tahunJK = $row['tahun_jk'] ?? date('Y');
        
        // Validate basic
        if (empty($email) || empty($name)) {
            Log::warning('Skipping row: empty email or name');
            $this->duplicates++;
            return null;
        }
        
        // Check duplicate
        if (isset($this->existingEmails[$email])) {
            Log::debug('Duplicate email skipped: ' . $email);
            $this->duplicates++;
            return null;
        }

        // 🔥 Create User
        $user = new User([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
        ]);

        // 🔥 Create Staff (auto)
        $staff = new Staff([
            'user_id' => $user->id,
            'nama_staff' => $name,
            'email' => $email,
            'staff_id' => $staffId,
            'jawatan' => $jawatan,
            'department_id' => $departmentId,
            'status' => 'aktif',
        ]);
        $this->staffCreated++;
        
        // 🔥 Assign Jawatankuasa (auto)
        $this->assignJawatankuasa($staff, $jkName, $perananDalamJK, $tahunJK);

        $this->existingEmails[$email] = true;
        $this->imported++;

        if ($this->imported % 50 == 0) {
            Log::info("Processed {$this->imported} users. Staff: {$this->staffCreated}, JK: {$this->jkAssigned}");
        }

        return $user;
    }

    private function assignJawatankuasa($staff, $jkName = null, $peranan = 'Ahli Jawatankuasa', $tahun = null)
    {
        try {
            if (!empty($jkName)) {
                $jk = Jawatankuasa::firstOrCreate(
                    ['nama_jawatankuasa' => $jkName],
                    ['tahun' => $tahun ?? date('Y'), 'status' => 'aktif']
                );
            } else {
                $jk = $this->defaultJK;
            }
            
            if (!$jk) return;
            
            $exists = DB::table('jawatankuasa_staff')
                ->where('staff_id', $staff->id)
                ->where('jawatankuasa_id', $jk->id)
                ->exists();
            
            if (!$exists) {
                DB::table('jawatankuasa_staff')->insert([
                    'staff_id' => $staff->id,
                    'jawatankuasa_id' => $jk->id,
                    'peranan' => strtolower($peranan),
                    'peranan_dalam_jk' => $peranan,
                    'status' => 'aktif',
                    'pemberat' => $this->getPemberatByPeranan($peranan),
                    'tarikh_mula' => date('Y-01-01'),
                    'tarikh_tamat' => date('Y-12-31'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->jkAssigned++;
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to assign jawatankuasa: ' . $e->getMessage());
        }
    }

    private function getPemberatByPeranan($peranan)
    {
        $peranan = strtolower($peranan);
        $map = [
            'pengerusi' => 5,
            'timbalan pengerusi' => 4,
            'penyelaras' => 4,
            'setiausaha' => 3,
            'naib pengerusi' => 3,
            'ahli jawatankuasa' => 2,
            'ahli' => 1,
            'urus setia' => 1,
        ];
        return $map[$peranan] ?? 1;
    }

    public function headingRow(): int
    {
        return 1;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'nama' => 'required|string|max:255',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak sah',
            'nama.required' => 'Nama wajib diisi',
        ];
    }

    public function batchSize(): int
    {
        return 50;
    }

    public function chunkSize(): int
    {
        return 50;
    }

    public function __destruct()
    {
        $timeTaken = round(microtime(true) - $this->startTime, 2);
        Log::info("=== IMPORT COMPLETED ===");
        Log::info("Users: {$this->imported}, Duplicates: {$this->duplicates}");
        Log::info("Staff created: {$this->staffCreated}, JK assigned: {$this->jkAssigned}");
        Log::info("Time: {$timeTaken}s");
    }

    public function getStatistics()
    {
        return [
            'imported' => $this->imported,
            'duplicates' => $this->duplicates,
            'staff_created' => $this->staffCreated,
            'jk_assigned' => $this->jkAssigned,
        ];
    }
}