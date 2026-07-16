<?php

$migrationsDir = __DIR__ . '/database/migrations';
$files = scandir($migrationsDir);

$schemas = [
    'warga_details' => "
            \$table->id();
            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            \$table->string('no_kk', 30);
            \$table->string('blok_rumah', 30)->nullable();
            \$table->enum('status_warga', ['aktif', 'pindah', 'menunggak'])->default('aktif');
            \$table->timestamps();",
            
    'rt_profiles' => "
            \$table->id();
            \$table->string('nama_rt');
            \$table->string('ketua_rt');
            \$table->text('alamat_rt');
            \$table->string('logo_rt')->nullable();
            \$table->timestamps();",
            
    'settings' => "
            \$table->id();
            \$table->string('setting_key')->unique();
            \$table->text('setting_value')->nullable();
            \$table->timestamps();",
            
    'jenis_iurans' => "
            \$table->id();
            \$table->string('nama_iuran');
            \$table->decimal('nominal', 15, 2);
            \$table->text('deskripsi')->nullable();
            \$table->boolean('is_default')->default(true);
            \$table->timestamps();",
            
    'periodes' => "
            \$table->id();
            \$table->integer('tahun');
            \$table->integer('bulan');
            \$table->enum('status', ['aktif', 'tutup'])->default('aktif');
            \$table->unique(['tahun', 'bulan']);
            \$table->timestamps();",
            
    'tagihans' => "
            \$table->id();
            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            \$table->foreignId('jenis_iuran_id')->constrained('jenis_iurans')->restrictOnDelete();
            \$table->foreignId('periode_id')->constrained('periodes')->restrictOnDelete();
            \$table->decimal('nominal', 15, 2);
            \$table->enum('status', ['belum_dibayar', 'lunas', 'menunggak'])->default('belum_dibayar');
            \$table->timestamps();",
            
    'pembayarans' => "
            \$table->id();
            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            \$table->foreignId('tagihan_id')->nullable()->constrained('tagihans')->nullOnDelete();
            \$table->foreignId('jenis_iuran_id')->constrained('jenis_iurans')->restrictOnDelete();
            \$table->foreignId('periode_id')->constrained('periodes')->restrictOnDelete();
            \$table->decimal('jumlah', 15, 2);
            \$table->string('bukti_file')->nullable();
            \$table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            \$table->dateTime('tanggal_pembayaran')->useCurrent();
            \$table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            \$table->text('catatan')->nullable();
            \$table->timestamps();",
            
    'pengeluarans' => "
            \$table->id();
            \$table->text('deskripsi');
            \$table->decimal('jumlah', 15, 2);
            \$table->date('tanggal');
            \$table->string('bukti_file')->nullable();
            \$table->foreignId('input_by')->constrained('users')->cascadeOnDelete();
            \$table->timestamps();",
            
    'kas_manuals' => "
            \$table->id();
            \$table->foreignId('jenis_iuran_id')->constrained('jenis_iurans');
            \$table->decimal('jumlah', 15, 2);
            \$table->text('keterangan');
            \$table->foreignId('input_by')->constrained('users');
            \$table->timestamps();",
            
    'transaksis' => "
            \$table->id();
            \$table->enum('jenis', ['pemasukan', 'pengeluaran']);
            \$table->decimal('jumlah', 15, 2);
            \$table->text('keterangan');
            \$table->date('tanggal');
            \$table->foreignId('user_id')->nullable()->constrained('users');
            \$table->timestamps();",
            
    'pengumumen' => " // Laravel might pluralize 'pengumuman' to 'pengumumen'
            \$table->id();
            \$table->string('judul');
            \$table->text('isi');
            \$table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            \$table->foreignId('target_role_id')->nullable()->constrained('roles')->nullOnDelete();
            \$table->timestamps();",
            
    'agendas' => "
            \$table->id();
            \$table->string('judul');
            \$table->date('tanggal');
            \$table->string('lokasi')->nullable();
            \$table->text('deskripsi')->nullable();
            \$table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            \$table->timestamps();",
            
    'surat_pengajuans' => "
            \$table->id();
            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            \$table->enum('jenis_surat', ['domisili', 'pengantar']);
            \$table->enum('status', ['pending', 'diproses', 'selesai', 'ditolak'])->default('pending');
            \$table->string('file_hasil')->nullable();
            \$table->timestamps();",
            
    'messages' => "
            \$table->id();
            \$table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            \$table->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();
            \$table->text('content');
            \$table->boolean('is_read')->default(false);
            \$table->timestamps();",
            
    'aspirasis' => "
            \$table->id();
            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            \$table->string('judul');
            \$table->text('isi');
            \$table->enum('status', ['pending', 'ditanggapi', 'selesai'])->default('pending');
            \$table->text('tanggapan')->nullable();
            \$table->timestamps();",
            
    'koperasis' => "
            \$table->id();
            \$table->string('nama_koperasi');
            \$table->text('deskripsi')->nullable();
            \$table->timestamps();",
            
    'bank_sampahs' => "
            \$table->id();
            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            \$table->string('jenis_sampah');
            \$table->decimal('berat', 8, 2);
            \$table->decimal('nilai_uang', 15, 2)->default(0);
            \$table->timestamps();",
            
    'umkms' => "
            \$table->id();
            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            \$table->string('nama_usaha');
            \$table->text('deskripsi')->nullable();
            \$table->string('no_wa', 20)->nullable();
            \$table->string('foto')->nullable();
            \$table->enum('status', ['pending', 'aktif', 'nonaktif'])->default('pending');
            \$table->timestamps();",
            
    'posyandus' => "
            \$table->id();
            \$table->string('nama_anak');
            \$table->foreignId('orang_tua_id')->constrained('users')->cascadeOnDelete();
            \$table->date('tanggal_lahir');
            \$table->decimal('berat_badan', 5, 2)->nullable();
            \$table->decimal('tinggi_badan', 5, 2)->nullable();
            \$table->timestamps();",
            
    'keamanans' => "
            \$table->id();
            \$table->date('tanggal');
            \$table->foreignId('petugas_id')->constrained('users')->cascadeOnDelete();
            \$table->text('laporan')->nullable();
            \$table->timestamps();",
            
    'kegiatans' => "
            \$table->id();
            \$table->string('nama_kegiatan');
            \$table->date('tanggal');
            \$table->text('deskripsi')->nullable();
            \$table->timestamps();",
            
    'asets' => "
            \$table->id();
            \$table->string('nama_barang');
            \$table->integer('jumlah');
            \$table->string('kondisi');
            \$table->text('keterangan')->nullable();
            \$table->timestamps();",
            
    'rukems' => "
            \$table->id();
            \$table->string('nama_ruang');
            \$table->text('fasilitas')->nullable();
            \$table->timestamps();",
            
    'log_aktivitas' => "
            \$table->id();
            \$table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            \$table->string('aksi');
            \$table->string('ip_address')->nullable();
            \$table->timestamps();",
            
    'notifikasis' => "
            \$table->id();
            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            \$table->string('judul');
            \$table->text('pesan');
            \$table->boolean('is_read')->default(false);
            \$table->timestamps();",
            
    'database_backups' => "
            \$table->id();
            \$table->string('file_name');
            \$table->string('file_path');
            \$table->timestamps();",
];

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) !== 'php') continue;
    
    $path = $migrationsDir . '/' . $file;
    $content = file_get_contents($path);
    
    foreach ($schemas as $tableName => $schemaBody) {
        if (strpos($file, "create_{$tableName}_table") !== false) {
            // Replace the default Schema::create block
            $pattern = "/Schema::create\('{$tableName}', function \(Blueprint \\\$table\) \{(.*?)\}\);/s";
            $replacement = "Schema::create('{$tableName}', function (Blueprint \$table) {\n" . $schemaBody . "\n        });";
            
            $newContent = preg_replace($pattern, $replacement, $content);
            if ($newContent !== null) {
                file_put_contents($path, $newContent);
                echo "Updated $file\n";
            }
            break;
        }
    }
}
echo "Migration update complete.\n";
