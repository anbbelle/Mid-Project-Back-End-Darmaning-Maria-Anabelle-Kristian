<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MemberController extends Controller
{
    //tampilin daftar member
    public function index()
    {
        $members = Member::withCount('borrowings')->latest()->paginate(15);
        return view('members.index', compact('members'));
    }

    //tampilin form tambah member
    public function create()
    {
        return view('members.create');
    }

    //simpan member baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:members,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'join_date' => 'required|date'
        ]);

        //member code akan di-generate otomatis oleh model
        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil didaftarkan.');
    }

    //tampilin detail member
    public function show(Member $member)
    {
        $member->load(['borrowings.borrowingDetails.book']);
        return view('members.show', compact('member'));
    }

    //tampilin form edit member
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    //update detail member
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:members,email,' . $member->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'join_date' => 'required|date'
        ]);

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    //hapus member dari database
    public function destroy(Member $member)
    {
        //validasi apakah member masih punya peminjaman aktif
        if ($member->hasActiveBorrowings()) {
            return redirect()->route('members.index')
                ->with('error', 'Anggota tidak dapat dihapus karena masih memiliki peminjaman aktif.');
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}
