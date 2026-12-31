@extends('layouts.app')

@section('title', 'Pengaturan Akun · PromoPas')
@section('page-heading', 'Pengaturan Akun')

@section('content')
    <div class="mb-7 border-[3px] border-ink bg-promo p-5 md:p-7" style="box-shadow: 8px 8px 0 #171717;">
        <h1 class="text-3xl font-black tracking-[-0.055em] sm:text-5xl">Pengaturan Akun</h1>
        <p class="mt-3 max-w-2xl text-sm font-semibold leading-6 text-ink sm:text-base">Perbarui nama, email, atau kata sandi yang digunakan untuk masuk ke PromoPas.</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 border-[3px] border-ink bg-rose-100 p-4 text-sm font-semibold text-rose-950" role="alert">
            <p>Periksa kembali data yang dimasukkan.</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_18rem]">
        <section class="surface-card p-5 sm:p-7" aria-labelledby="profil-heading">
            <h2 id="profil-heading" class="text-2xl font-black tracking-[-0.04em]">Profil akun</h2>

            <form method="post" action="{{ route('akun.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('patch')

                <div>
                    <label for="name" class="mb-2 block text-sm font-black">Nama atau kode pengguna</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" maxlength="100" autocomplete="name" required
                           class="min-h-12 w-full border-[2px] border-ink bg-white px-3 text-base">
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-black">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" maxlength="255" autocomplete="email" required
                           class="min-h-12 w-full border-[2px] border-ink bg-white px-3 text-base">
                </div>

                <div class="border-t-[3px] border-ink pt-5">
                    <h3 class="text-lg font-black">Ganti kata sandi</h3>
                    <p class="mt-1 text-sm leading-6 text-slate-600">Kosongkan bagian ini jika tidak ingin mengganti kata sandi.</p>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="current_password" class="mb-2 block text-sm font-black">Kata sandi saat ini</label>
                            <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                                   class="min-h-12 w-full border-[2px] border-ink bg-white px-3 text-base">
                        </div>
                        <div>
                            <label for="password" class="mb-2 block text-sm font-black">Kata sandi baru</label>
                            <input id="password" name="password" type="password" minlength="8" autocomplete="new-password"
                                   class="min-h-12 w-full border-[2px] border-ink bg-white px-3 text-base">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="password_confirmation" class="mb-2 block text-sm font-black">Ulangi kata sandi baru</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password"
                                   class="min-h-12 w-full border-[2px] border-ink bg-white px-3 text-base sm:max-w-[calc(50%-0.5rem)]">
                        </div>
                    </div>
                </div>

                <button type="submit" class="neo-button min-h-12 border-[3px] border-ink bg-accent px-5 text-sm font-black text-white">
                    Simpan pengaturan
                </button>
            </form>
        </section>

        <aside class="border-[3px] border-ink bg-accent p-5 text-white" style="box-shadow: 7px 7px 0 #171717;" aria-label="Ringkasan akun">
            <div class="grid h-16 w-16 place-items-center border-[3px] border-ink bg-promo text-2xl font-black text-ink" aria-hidden="true">
                {{ $user->inisial() }}
            </div>
            <p class="mt-5 text-xs font-black uppercase text-white/75">Akun aktif</p>
            <p class="mt-1 break-words text-lg font-black">{{ $user->name }}</p>
            <p class="mt-2 break-words text-sm text-white/80">{{ $user->email }}</p>
            @if ($user->isAdmin())
                <p class="mt-5 inline-flex border-2 border-ink bg-promo px-3 py-2 text-xs font-black text-ink">Administrator</p>
            @endif
        </aside>
    </div>
@endsection
