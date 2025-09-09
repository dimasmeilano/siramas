<script setup>
import { computed } from 'vue'
import { usePage, Link } from '@inertiajs/vue3'
const page = usePage()
const auth = computed(() => page.props.auth?.user ?? null)

const can = (perm) => auth.value?.permissions?.includes(perm)
const hasRole = (role) => auth.value?.roles?.includes(role)
</script>

<template>
  <div class="min-h-screen grid grid-cols-[240px_1fr]">
    <aside class="bg-gray-100 p-4">
      <div class="font-bold mb-4">SIRM Admin</div>
      <nav class="space-y-2 text-sm">
        <Link href="/admin/dashboard" class="block">Dashboard</Link>
        <Link href="/admin/settings/organization" class="block">Profil Organisasi</Link>
        <!-- Contoh: menu Anggota hanya muncul jika punya permission -->
        <Link v-if="can('member.view')" href="/admin/members" class="block">Anggota</Link>

        <!-- Menu Keuangan khusus bendahara/superadmin -->
        <Link v-if="hasRole('bendahara') || hasRole('superadmin')" href="/admin/finance" class="block">Keuangan</Link>

        <!-- Menu Program (perlu permission program.view) -->
        <Link v-if="can('program.view')" href="/admin/programs" class="block">Program Kerja</Link>
      </nav>
    </aside>
    <main class="p-6">
      <slot />
    </main>
  </div>
</template>