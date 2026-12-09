@extends('layouts.dashboard')

@section('title', 'Pengguna & Role — Admin')
@section('header', 'Manajemen Pengguna & Hak Akses')

@section('content')
<div class="space-y-5">
    <div class="bg-white/25 backdrop-blur-md border border-white/30 rounded-3xl p-4 sm:p-5">
        <form action="{{ route('dashboard.pengguna.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." class="bg-white border border-white/40 rounded-full px-4 py-2 text-sm text-[#1F2033] placeholder-gray-400 focus:outline-none min-w-[200px] flex-1 max-w-xs">
            <select name="role" class="bg-white border border-white/40 rounded-full px-4 py-2 text-sm text-[#1F2033]">
                <option value="">Semua Role</option>
                @foreach ($roles as $r)
                    <option value="{{ $r->slug }}" @selected(request('role') === $r->slug)>{{ $r->nama_role }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-[#5B5BD6] hover:bg-[#4848B8] text-white text-sm font-semibold px-5 py-2 rounded-full shadow-sm transition cursor-pointer">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
        <div class="bg-[#8E8EB4] px-5 sm:px-6 py-3.5 flex items-center justify-between text-white">
            <h2 class="text-sm sm:text-base font-bold">Daftar Pengguna</h2>
            <span class="text-xs text-white/80">{{ $users->total() }} pengguna</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-[#EFEFF6] text-[11px] uppercase tracking-wider text-gray-500 bg-[#FAF9FD]">
                        <th class="py-3.5 px-4">Nama &amp; Email</th>
                        <th class="py-3.5 px-4">Telepon</th>
                        <th class="py-3.5 px-4">Role &amp; Status</th>
                        <th class="py-3.5 px-4 text-right">Simpan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F5F4FA]">
                    @foreach ($users as $u)
                        <tr class="align-middle hover:bg-[#FAF9FD] transition">
                            <td class="py-3.5 px-4">
                                <p class="font-bold text-[#1F2033]">{{ $u->name }}</p>
                                <p class="text-xs text-gray-500">{{ $u->email }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-gray-600 whitespace-nowrap">{{ $u->no_telepon ?? '-' }}</td>
                            <td class="py-3.5 px-4" colspan="2">
                                <form method="POST" action="{{ route('dashboard.pengguna.update', $u) }}" class="flex flex-wrap items-center justify-between gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <div class="flex flex-wrap items-center gap-3">
                                        <select name="role_id" class="bg-[#FAF9FD] border border-[#EFEFF6] rounded-full px-3 py-1.5 text-xs font-medium text-[#1F2033]">
                                            @foreach ($roles as $r)
                                                <option value="{{ $r->id }}" @selected($u->role_id === $r->id)>{{ $r->nama_role }}</option>
                                            @endforeach
                                        </select>
                                        <label class="inline-flex items-center gap-1.5 text-xs cursor-pointer font-medium">
                                            <input type="checkbox" name="is_active" value="1" @checked($u->is_active) class="accent-[#5B5BD6]">
                                            <span>Aktif</span>
                                        </label>
                                    </div>
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="submit" class="bg-[#5B5BD6] hover:bg-[#4848B8] text-white text-xs font-semibold px-4 py-1.5 rounded-full transition cursor-pointer">Update</button>
                                        @if (auth()->id() !== $u->id)
                                            <button type="submit" form="delete-user-{{ $u->id }}" class="px-3.5 py-1.5 rounded-full bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-semibold transition cursor-pointer">Hapus</button>
                                        @endif
                                    </div>
                                </form>
                                @if (auth()->id() !== $u->id)
                                    <form id="delete-user-{{ $u->id }}" method="POST" action="{{ route('dashboard.pengguna.destroy', $u) }}" class="hidden" onsubmit="return confirm('Yakin ingin menghapus pengguna {{ $u->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white/85 backdrop-blur rounded-2xl px-4 py-2.5">
        {{ $users->links() }}
    </div>
</div>
@endsection
