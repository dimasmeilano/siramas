<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        // Definisikan permission inti (ringkas; tambah sesuai modul nanti)
        $perms = [
            // organisasi
            'organization.view','organization.update','organization.update_media',
            // anggota
            'member.view','member.create','member.update','member.delete','member.import','member.export',
            // program & subtugas
            'program.view','program.create','program.update','program.delete','subtask.manage','attachment.manage',
            // kegiatan & absensi
            'event.manage','attendance.manage','attendance.export',
            // keuangan & LPJ
            'ledger.view','ledger.create','ledger.update','ledger.delete','ledger.export','budget.manage','lpj.generate','lpj.view','lpj.sign',
            // konten
            'article.manage','category.manage','menu.manage','widget.manage','banner.manage','comment.moderate','social.post',
            // event publik
            'public_event.manage','payment.verify',
            // sertifikat
            'certificate.generate','certificate.verify',
            // integrasi & monitoring
            'integration.manage','monitoring.view','backup.manage',
            // RBAC
            'role.manage','permission.manage','settings.manage',
        ];

        foreach ($perms as $p) Permission::firstOrCreate(['name' => $p]);

        // Role inti
        $roles = ['superadmin','admin','sekretaris','bendahara','kontributor'];
        foreach ($roles as $r) Role::firstOrCreate(['name' => $r]);

        // Berikan hak minimal per role (dapat disesuaikan)
        Role::findByName('superadmin')->givePermissionTo(Permission::all());

        Role::findByName('admin')->givePermissionTo([
            'organization.view','organization.update','organization.update_media',
            'member.view','member.create','member.update','member.delete','member.import','member.export',
            'program.view','program.create','program.update','program.delete','subtask.manage','attachment.manage',
            'event.manage','attendance.manage','attendance.export',
            'article.manage','category.manage','menu.manage','widget.manage','banner.manage','comment.moderate',
            'integration.manage','monitoring.view','settings.manage'
        ]);

        Role::findByName('sekretaris')->givePermissionTo([
            'organization.view',
            'member.view','member.create','member.update','member.import','member.export',
            'program.view','program.create','program.update','program.delete','subtask.manage','attachment.manage',
            'event.manage','attendance.manage','attendance.export',
            'category.manage','menu.manage','widget.manage','banner.manage','comment.moderate'
        ]);

        Role::findByName('bendahara')->givePermissionTo([
            'organization.view',
            'ledger.view','ledger.create','ledger.update','ledger.delete','ledger.export',
            'budget.manage','lpj.generate','lpj.view','lpj.sign',
            'certificate.generate','certificate.verify'
        ]);

        Role::findByName('kontributor')->givePermissionTo([
            'article.manage','comment.moderate','social.post'
        ]);
    }
}
