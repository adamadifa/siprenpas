@php
    $isOrangTua = $user->hasRole('orang tua');
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp

<form action="{{ route('users.update', Crypt::encrypt($user->id)) }}" id="formeditUser" method="POST" novalidate class="space-y-3">
    @csrf
    @method('PUT')

    <!-- Callout Info -->
    <div class="rounded-lg border border-emerald-200/80 bg-emerald-50/70 px-3 py-2 text-[11px] text-emerald-900 flex items-center gap-2">
        <i class="ti ti-pencil text-sm shrink-0 text-emerald-700"></i>
        <span>Kosongkan kolom kata sandi jika tidak ingin mengganti password pengguna ini.</span>
    </div>

    <!-- Nama Lengkap -->
    <div class="field-group">
        <label for="edit_name" class="block text-[11px] font-bold text-slate-700 mb-1">
            Nama Lengkap <span class="text-rose-500">*</span>
        </label>
        <div class="relative">
            <i class="ti ti-id text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text"
                   name="name"
                   id="edit_name"
                   value="{{ $user->name }}"
                   placeholder="Contoh: Ahmad Fauzi, S.Pd"
                   autocomplete="off"
                   class="w-full h-[36px] pl-9 pr-3 text-xs font-bold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-600 transition-colors placeholder:font-normal placeholder:text-slate-400">
        </div>
    </div>

    <!-- Grid: Username & Email -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <!-- Username -->
        <div class="field-group">
            <label for="edit_username" class="block text-[11px] font-bold text-slate-700 mb-1">
                Username <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-user-circle text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text"
                       name="username"
                       id="edit_username"
                       value="{{ $user->username }}"
                       placeholder="ahmadfauzi"
                       autocomplete="off"
                       class="w-full h-[36px] pl-9 pr-3 text-xs font-mono font-bold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-600 transition-colors placeholder:font-normal placeholder:text-slate-400">
            </div>
        </div>

        <!-- Email -->
        <div class="field-group">
            <label for="edit_email" class="block text-[11px] font-bold text-slate-700 mb-1">
                Alamat Email <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-mail text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="email"
                       name="email"
                       id="edit_email"
                       value="{{ $user->email }}"
                       placeholder="ahmad@alamin.sch.id"
                       autocomplete="off"
                       class="w-full h-[36px] pl-9 pr-3 text-xs font-mono text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-600 transition-colors placeholder:font-normal placeholder:text-slate-400">
            </div>
        </div>
    </div>

    <!-- Password & Status Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <!-- Password (Optional on Edit) -->
        <div class="field-group">
            <label for="edit_password" class="block text-[11px] font-bold text-slate-700 mb-1">
                Ganti Password <span class="text-[10px] font-normal text-slate-400">(Opsional)</span>
            </label>
            <div class="relative">
                <i class="ti ti-lock text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="password"
                       name="password"
                       id="edit_password"
                       placeholder="Biarkan kosong jika tidak diubah"
                       autocomplete="new-password"
                       class="w-full h-[36px] pl-9 pr-3 text-xs font-mono text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-600 transition-colors placeholder:font-normal placeholder:text-slate-400">
            </div>
        </div>

        <!-- Status -->
        <div class="field-group">
            <label for="edit_status" class="block text-[11px] font-bold text-slate-700 mb-1">
                Status Akun <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-toggle-right text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="status" id="edit_status"
                    class="w-full h-[36px] pl-9 pr-8 text-xs font-bold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-none focus:border-emerald-600 transition-colors cursor-pointer">
                    <option value="1" {{ $user->status == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ $user->status == 0 ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>
    </div>

    <!-- Role & Department Details -->
    @if ($isOrangTua)
        <div class="field-group">
            <label class="block text-[11px] font-bold text-slate-700 mb-1">Role Pengguna</label>
            <input type="text" class="w-full h-[36px] px-3 text-xs font-bold text-slate-500 bg-slate-100 border border-slate-200 rounded-lg cursor-not-allowed" value="Orang Tua" readonly disabled>
            <input type="hidden" name="role" value="orang tua">
        </div>
    @else
        <!-- Role -->
        <div class="field-group">
            <label for="edit_role" class="block text-[11px] font-bold text-slate-700 mb-1">
                Role Pengguna <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <i class="ti ti-shield text-slate-400 text-sm absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <select name="role" id="edit_role"
                    class="w-full h-[36px] pl-9 pr-8 text-xs font-bold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-none focus:border-emerald-600 transition-colors cursor-pointer">
                    <option value="">-- Pilih Role --</option>
                    @foreach ($roles as $r)
                        <option value="{{ $r->name }}" {{ ($user->roles->first()->name ?? '') == $r->name ? 'selected' : '' }}>
                            {{ ucwords($r->name) }}
                        </option>
                    @endforeach
                </select>
                <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            </div>
        </div>

        <!-- Unit, Departemen, Jabatan Grid (Opsional) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <!-- Unit -->
            <div class="field-group">
                <label for="edit_kode_unit" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Unit Utama <span class="text-[10px] font-normal text-slate-400">(Opsional)</span>
                </label>
                <div class="relative">
                    <select name="kode_unit" id="edit_kode_unit"
                        class="w-full h-[36px] pl-3 pr-7 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-none focus:border-emerald-600 transition-colors cursor-pointer">
                        <option value="">-- Pilih Unit --</option>
                        @foreach ($unit as $u)
                            <option value="{{ $u->kode_unit }}" {{ $user->kode_unit == $u->kode_unit ? 'selected' : '' }}>
                                {{ strtoupper($u->nama_unit) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <!-- Departemen -->
            <div class="field-group">
                <label for="edit_kode_dept" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Departemen <span class="text-[10px] font-normal text-slate-400">(Opsional)</span>
                </label>
                <div class="relative">
                    <select name="kode_dept" id="edit_kode_dept"
                        class="w-full h-[36px] pl-3 pr-7 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-none focus:border-emerald-600 transition-colors cursor-pointer">
                        <option value="">-- Pilih Dept --</option>
                        @foreach ($dept as $d)
                            <option value="{{ $d->kode_dept }}" {{ $user->kode_dept == $d->kode_dept ? 'selected' : '' }}>
                                {{ strtoupper($d->nama_dept) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <!-- Jabatan -->
            <div class="field-group">
                <label for="edit_kode_jabatan" class="block text-[11px] font-bold text-slate-700 mb-1">
                    Jabatan <span class="text-[10px] font-normal text-slate-400">(Opsional)</span>
                </label>
                <div class="relative">
                    <select name="kode_jabatan" id="edit_kode_jabatan"
                        class="w-full h-[36px] pl-3 pr-7 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg appearance-none focus:outline-none focus:border-emerald-600 transition-colors cursor-pointer">
                        <option value="">-- Pilih Jabatan --</option>
                        @foreach ($jabatan as $j)
                            <option value="{{ $j->kode_jabatan }}" {{ $user->kode_jabatan == $j->kode_jabatan ? 'selected' : '' }}>
                                {{ strtoupper($j->nama_jabatan) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down text-slate-400 text-xs absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Footer Actions -->
    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button" data-bs-dismiss="modal"
            class="h-[34px] px-4 bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 font-bold rounded-lg text-xs transition cursor-pointer active:scale-95">
            Batal
        </button>
        <button type="submit" id="btnSubmitEditUser"
            class="h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95"
            style="background-color: {{ $themeColor1 }};">
            <i class="ti ti-device-floppy text-sm"></i>
            <span>Simpan Perubahan</span>
        </button>
    </div>
</form>

<script>
    $(function() {
        const $form = $('#formeditUser');

        function clearErr(el) {
            $(el).removeClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $(el).closest('.relative').find('i, svg').first().removeClass('text-rose-500').addClass('text-slate-400');
            $(el).closest('.field-group').find('.field-error-msg').remove();
        }

        function setErr(el, msg) {
            $(el).addClass('border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20');
            $(el).closest('.relative').find('i, svg').first().removeClass('text-slate-400').addClass('text-rose-500');
            const $g = $(el).closest('.field-group');
            $g.find('.field-error-msg').remove();
            $g.append(`
                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1 mb-0">
                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span>${msg}</span>
                </p>
            `);
        }

        $form.on('input change', 'input, select', function() {
            clearErr(this);
        });

        $form.on('submit', function(e) {
            const $name = $form.find('#edit_name');
            const $username = $form.find('#edit_username');
            const $email = $form.find('#edit_email');
            const $role = $form.find('#edit_role');

            clearErr($name); clearErr($username); clearErr($email);
            if ($role.length) clearErr($role);

            let hasErr = false;
            if (!$name.val().trim()) { setErr($name, 'Nama lengkap wajib diisi.'); hasErr = true; }
            if (!$username.val().trim()) { setErr($username, 'Username wajib diisi.'); hasErr = true; }
            if (!$email.val().trim()) { setErr($email, 'Alamat email wajib diisi.'); hasErr = true; }
            if ($role.length && !$role.val().trim()) { setErr($role, 'Role pengguna wajib dipilih.'); hasErr = true; }

            if (hasErr) {
                e.preventDefault();
                $form.find('.border-rose-500').first().focus();
                return false;
            }

            const $btn = $form.find('#btnSubmitEditUser');
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed pointer-events-none').html(`
                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Menyimpan...</span>
            `);
        });
    });
</script>

