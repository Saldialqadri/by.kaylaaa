@extends('layouts.dashboard')

@section('title', 'Pengguna & Role — Admin')
@section('header', 'Manajemen Pengguna & Hak Akses')

@section('content')
<div class="space-y-5">
    <form action="{{ route('dashboard.pengguna.index') }}" method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." class="bg-white border border-[#E2DDD0] rounded-xl px-4 py-2 text-sm">
        <select name="role" class="bg-white border border-[#E2DDD0] rounded-xl px-3 py-2 text-sm">
            <option value="">Semua Role</option>
            @foreach ($roles as $r)
                <option value="{{ $r->slug }}" @selected(request('role') === $r->slug)>{{ $r->nama_role }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-[#0F3325] text-white text-sm font-semibold px-4 py-2 rounded-xl cursor-pointer">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-[#ECE8DE] overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-[#ECE8DE] text-xs uppercase text-gray-400 bg-[#FAF8F2]">
                    <th class="py-3 px-4">Nama &amp; Email</th>
                    <th class="py-3 px-4">Telepon</th>
                    <th class="py-3 px-4">Role &amp; Status</th>
                    <th class="py-3 px-4 text-right">Simpan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F0ECE1]">
                @foreach ($users as $u)
                    <tr>
                        <td class="py-3 px-4">
                            <p class="font-semibold text-[#0F3325]">{{ $u->name }}</p>
                            <p class="text-xs text-gray-500">{{ $u->email }}</p>
                        </td>
                        <td class="py-3 px-4 text-xs">{{ $u->no_telepon ?? '-' }}</td>
                        <td class="py-3 px-4" colspan="2">
                            <form method="POST" action="{{ route('dashboard.pengguna.update', $u) }}" class="flex flex-wrap items-center justify-between gap-2">
                                @csrf
                                @method('PATCH')
                                <div class="flex flex-wrap items-center gap-3">
                                    <select name="role_id" class="bg-[#F6F4EE] border border-[#E2DDD0] rounded-lg px-2.5 py-1.5 text-xs">
                                        @foreach ($roles as $r)
                                            <option value="{{ $r->id }}" @selected($u->role_id === $r->id)>{{ $r->nama_role }}</option>
                                        @endforeach
                                    </select>
                                    <label class="inline-flex items-center gap-1.5 text-xs cursor-pointer">
                                        <input type="checkbox" name="is_active" value="1" @checked($u->is_active) class="accent-[#0F3325]">
                                        <span>Aktif</span>
                                    </label>
                                </div>
                                <button type="submit" class="bg-[#0F3325] text-white text-xs font-semibold px-3.5 py-1.5 rounded-full cursor-pointer">Update</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
</div>
@endsection
