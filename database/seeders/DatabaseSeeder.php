<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KategoriProgram;
use App\Models\KategoriBerita;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        $roles = ['Admin', 'Kepala Stasiun', 'Produser', 'Reporter', 'Editor', 'Arsiparis', 'Operator'];
        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }

        // Create Permissions
        $permissions = [
            'view_programs', 'create_programs', 'edit_programs', 'delete_programs',
            'view_berita', 'create_berita', 'edit_berita', 'delete_berita',
            'view_videos', 'create_videos', 'edit_videos', 'delete_videos',
            'view_dokumen', 'create_dokumen', 'edit_dokumen', 'delete_dokumen',
            'view_users', 'create_users', 'edit_users', 'delete_users',
            'view_laporan',
        ];
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign permissions to roles
        Role::findByName('Admin')->givePermissionTo(Permission::all());
        Role::findByName('Kepala Stasiun')->givePermissionTo(['view_programs', 'view_berita', 'view_videos', 'view_dokumen', 'view_laporan']);
        Role::findByName('Produser')->givePermissionTo(['view_programs', 'create_programs', 'edit_programs', 'view_videos', 'create_videos', 'view_dokumen', 'create_dokumen']);
        Role::findByName('Reporter')->givePermissionTo(['view_berita', 'create_berita', 'edit_berita', 'view_videos', 'create_videos']);
        Role::findByName('Editor')->givePermissionTo(['view_programs', 'edit_programs', 'view_berita', 'edit_berita', 'view_videos', 'edit_videos', 'view_dokumen', 'edit_dokumen']);
        Role::findByName('Arsiparis')->givePermissionTo(['view_programs', 'view_berita', 'view_videos', 'view_dokumen']);
        Role::findByName('Operator')->givePermissionTo(['view_programs', 'view_berita', 'view_videos', 'view_dokumen']);

        // Create Admin User
        $admin = User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@tvri.co.id',
            'password' => Hash::make('password'),
            'telepon' => '081234567890',
            'jabatan' => 'System Administrator',
            'is_active' => true,
        ]);
        $admin->assignRole('Admin');

        // Create Kepala Stasiun
        $kepala = User::create([
            'nama' => 'Kepala Stasiun',
            'username' => 'kepala',
            'email' => 'kepala@tvri.co.id',
            'password' => Hash::make('password'),
            'telepon' => '081234567891',
            'jabatan' => 'Kepala Stasiun',
            'is_active' => true,
        ]);
        $kepala->assignRole('Kepala Stasiun');

        // Create Produser
        $produser = User::create([
            'nama' => 'Produser Utama',
            'username' => 'produser',
            'email' => 'produser@tvri.co.id',
            'password' => Hash::make('password'),
            'telepon' => '081234567892',
            'jabatan' => 'Produser',
            'is_active' => true,
        ]);
        $produser->assignRole('Produser');

        // Create Reporter
        $reporter = User::create([
            'nama' => 'Reporter 1',
            'username' => 'reporter',
            'email' => 'reporter@tvri.co.id',
            'password' => Hash::make('password'),
            'telepon' => '081234567893',
            'jabatan' => 'Reporter',
            'is_active' => true,
        ]);
        $reporter->assignRole('Reporter');

        // Create Kategori Program
        $kategoriProgram = [
            ['nama' => 'Berita', 'slug' => 'berita', 'warna' => '#EF4444', 'urutan' => 1],
            ['nama' => 'Olahraga', 'slug' => 'olahraga', 'warna' => '#10B981', 'urutan' => 2],
            ['nama' => 'Hiburan', 'slug' => 'hiburan', 'warna' => '#8B5CF6', 'urutan' => 3],
            ['nama' => 'Pendidikan', 'slug' => 'pendidikan', 'warna' => '#3B82F6', 'urutan' => 4],
            ['nama' => 'Budaya', 'slug' => 'budaya', 'warna' => '#F59E0B', 'urutan' => 5],
            ['nama' => 'Dokumenter', 'slug' => 'dokumenter', 'warna' => '#6B7280', 'urutan' => 6],
            ['nama' => 'Talk Show', 'slug' => 'talk-show', 'warna' => '#EC4899', 'urutan' => 7],
        ];
        foreach ($kategoriProgram as $kategori) {
            KategoriProgram::create($kategori);
        }

        // Create Kategori Berita
        $kategoriBerita = [
            ['nama' => 'Politik', 'slug' => 'politik', 'warna' => '#EF4444', 'urutan' => 1],
            ['nama' => 'Ekonomi', 'slug' => 'ekonomi', 'warna' => '#10B981', 'urutan' => 2],
            ['nama' => 'Sosial', 'slug' => 'sosial', 'warna' => '#3B82F6', 'urutan' => 3],
            ['nama' => 'Budaya', 'slug' => 'budaya', 'warna' => '#F59E0B', 'urutan' => 4],
            ['nama' => 'Olahraga', 'slug' => 'olahraga', 'warna' => '#8B5CF6', 'urutan' => 5],
            ['nama' => 'Teknologi', 'slug' => 'teknologi', 'warna' => '#06B6D4', 'urutan' => 6],
            ['nama' => 'Kriminal', 'slug' => 'kriminal', 'warna' => '#DC2626', 'urutan' => 7],
        ];
        foreach ($kategoriBerita as $kategori) {
            KategoriBerita::create($kategori);
        }
    }
}
