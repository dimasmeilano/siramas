<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'

// ✅ agar cookie sesi & XSRF ikut terkirim (wajib untuk auth:sanctum)
axios.defaults.withCredentials = true

const form = ref({
  name: '', vision: '', mission: '', about: '',
  address_line: '', district: '', city: '', province: '', postal_code: '',
  contact_phone: '', contact_email: '', whatsapp_link: '', website_url: '',
  social_links: { instagram: '', facebook: '' }, locale_default: 'id'
})
const logoUrl = ref('')
const masjidPhotoUrl = ref('')
const loading = ref(false)
const saved = ref(false)
const errorMsg = ref('')

// (opsional) panggil sekali untuk set cookie CSRF; GET biasanya tidak perlu,
// tapi aman untuk dipanggil di bootstrap saat pertama kali.
async function bootstrapSanctum () {
  try { await axios.get('/sanctum/csrf-cookie') } catch (_) {}
}

async function load () {
  try {
    await bootstrapSanctum()

    // ❗ gunakan nama variabel 'response' / 'resp' (bukan 'res' yang belum dideklarasikan)
    const response = await axios.get('/api/organization')

    // Resource Laravel default membungkus payload di 'data'
    const payload = response.data?.data ?? response.data

    // Jika API mengembalikan null (misal tabel kosong), pakai objek kosong
    Object.assign(form.value, payload ?? {})

    logoUrl.value = payload?.logo_url || ''
    masjidPhotoUrl.value = payload?.masjid_photo_url || ''
  } catch (e) {
    console.error(e)
    errorMsg.value = e?.response?.data?.message || e.message || 'Gagal memuat profil'
  }
}

async function save () {
  loading.value = true
  saved.value = false
  try {
    await bootstrapSanctum()
    await axios.put('/api/organization', form.value)
    saved.value = true
  } catch (e) {
    console.error(e)
    errorMsg.value = e?.response?.data?.message || e.message || 'Gagal menyimpan'
  } finally {
    loading.value = false
  }
}

async function uploadLogo (e) {
  const fd = new FormData()
  fd.append('logo', e.target.files[0])
  try {
    await bootstrapSanctum()
    const response = await axios.post('/api/organization/logo', fd, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })
    logoUrl.value = response.data?.logo_url || ''
  } catch (e) {
    console.error(e)
    errorMsg.value = e?.response?.data?.message || e.message || 'Upload logo gagal'
  }
}

async function uploadMasjid (e) {
  const fd = new FormData()
  fd.append('photo', e.target.files[0])
  try {
    await bootstrapSanctum()
    const response = await axios.post('/api/organization/masjid-photo', fd, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })
    masjidPhotoUrl.value = response.data?.masjid_photo_url || ''
  } catch (e) {
    console.error(e)
    errorMsg.value = e?.response?.data?.message || e.message || 'Upload foto gagal'
  }
}

onMounted(load)
</script>
<template>
    <AdminLayout>
    <div class="p-6 space-y-6">
        <h1 class="text-2xl font-semibold">Profil Organisasi</h1>
            <!-- ✅ Alert Sukses -->
            <div v-if="saved" class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-300">
            Profil berhasil tersimpan.
            </div>

            <!-- ⚠️ Alert Error -->
            <div v-if="errorMsg" class="mb-4 p-3 rounded bg-red-100 text-red-800 border border-red-300">
                {{ errorMsg }}
            </div>    
            <div class="grid md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <label class="block">
                        <span class="text-sm font-medium">Nama Organisasi</span>
                        <input v-model="form.name" class="mt-1 w-full border rounded p-2" />
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Visi</span>
                        <textarea v-model="form.vision" rows="3" class="mt-1 w-full border rounded p-2"></textarea>
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Misi</span>
                        <textarea v-model="form.mission" rows="3" class="mt-1 w-full border rounded p-2"></textarea>
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Tentang</span>
                        <textarea v-model="form.about" rows="4" class="mt-1 w-full border rounded p-2"></textarea>
                    </label>
                    <div class="grid md:grid-cols-2 gap-4">
                        <label class="block"><span class="text-sm font-medium">Alamat</span><input v-model="form.address_line" class="mt-1 w-full border rounded p-2"/></label>
                        <label class="block"><span class="text-sm font-medium">Kecamatan</span><input v-model="form.district" class="mt-1 w-full border rounded p-2"/></label>
                        <label class="block"><span class="text-sm font-medium">Kota</span><input v-model="form.city" class="mt-1 w-full border rounded p-2"/></label>
                        <label class="block"><span class="text-sm font-medium">Provinsi</span><input v-model="form.province" class="mt-1 w-full border rounded p-2"/></label>
                        <label class="block"><span class="text-sm font-medium">Kode Pos</span><input v-model="form.postal_code" class="mt-1 w-full border rounded p-2"/></label>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <label class="block">
                            <span class="text-sm font-medium">Telepon</span>
                            <input v-model="form.contact_phone" class="mt-1 w-full border rounded p-2"/>
                        </label>
                        <label class="block">
                            <span class="text-sm font-medium">Email</span>
                            <input v-model="form.contact_email" type="email" class="mt-1 w-full border rounded p-2"/>
                        </label>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="block"><span class="text-sm font-medium">WhatsApp Link</span><input v-model="form.whatsapp_link" class="mt-1 w-full border rounded p-2"/></label>
                        <label class="block"><span class="text-sm font-medium">Website</span><input v-model="form.website_url" class="mt-1 w-full border rounded p-2"/></label>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="block"><span class="text-sm font-medium">Instagram</span><input v-model="form.social_links.instagram" class="mt-1 w-full border rounded p-2"/></label>
                        <label class="block"><span class="text-sm font-medium">Facebook</span><input v-model="form.social_links.facebook" class="mt-1 w-full border rounded p-2"/></label>
                    </div>
                    <label class="block">
                        <span class="text-sm font-medium">Bahasa Default</span>
                        <select v-model="form.locale_default" class="mt-1 w-full border rounded p-2">
                            <option value="id">Indonesia</option>
                            <option value="en">English</option>
                        </select>
                    </label>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <span class="text-sm font-medium">Logo Organisasi</span>
                            <div class="mt-2">
                            <img v-if="logoUrl" :src="logoUrl" class="w-32 h-32 object-contain border rounded"/>
                        </div>
                        <input type="file" accept="image/*" class="mt-2" @change="uploadLogo" />
                    </div>
                    <div>
                        <span class="text-sm font-medium">Foto Halaman Masjid</span>
                            <div class="mt-2">
                                <img v-if="masjidPhotoUrl" :src="masjidPhotoUrl" class="w-full max-w-xs h-32 object-cover border rounded"/>
                            </div>
                        <input type="file" accept="image/*" class="mt-2" @change="uploadMasjid" />
                    </div>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button :disabled="loading" @click="save" class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
        </div>
    </div>
    </AdminLayout>
</template>