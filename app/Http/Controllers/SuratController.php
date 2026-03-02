<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\LogSurat;
use App\Models\User;
use App\Http\Requests\StoreSuratRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class SuratController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Surat::with('bagians');

        // RBAC filtering
        if (!$user->hasRole('Super Admin')) {
            $query->whereHas('bagians', function($q) use ($user) {
                $q->where('bagians.id', $user->bagian_id);
            });
        }

        if ($request->has('tanggal') && $request->tanggal != '') {
            $query->whereDate('created_at', $request->tanggal);
        }

        // Search by perihal or nomor_surat
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('perihal', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%");
            });
        }

        // Filter by Bagian
        if ($request->has('bagian_id') && $request->bagian_id != '') {
            $query->whereHas('bagians', function($q) use ($request) {
                $q->where('bagians.id', $request->bagian_id);
            });
        }

        $perPage = $request->input('per_page', 10);
        $surats = $query->latest()->paginate($perPage)->withQueryString();
        $bagians = \App\Models\Bagian::all();

        return view('surat.index', compact('surats', 'bagians'));
    }

    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        $query = Surat::with('bagians');

        if (!$user->hasRole('Super Admin')) {
            $query->whereHas('bagians', function($q) use ($user) {
                $q->where('bagians.id', $user->bagian_id);
            });
        }

        if ($request->has('tanggal') && $request->tanggal != '') {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->has('bagian_id') && $request->bagian_id != '') {
            $query->whereHas('bagians', function($q) use ($request) {
                $q->where('bagians.id', $request->bagian_id);
            });
        }

        $surats = $query->latest()->get();

        $fileName = 'Arsip_Surat_' . date('Ymd_His') . '.csv';
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = array('NO', 'Bagian', 'No. Surat', 'Perihal', 'Tanggal Kirim', 'Status');

        $callback = function() use($surats, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            $no = 1;
            foreach ($surats as $s) {
                // Determine Bagian names
                $bagianNames = $s->bagians->count() > 0 ? $s->bagians->pluck('name')->implode(', ') : 'Belum Distribusi';
                
                // Determine Status Based on Role Context
                if (Auth::user()->hasRole('Super Admin')) {
                    $overallStatus = 'Menunggu';
                    if ($s->bagians->count() > 0) {
                        $allDone = true; $anyProcess = false;
                        foreach($s->bagians as $b) {
                            if ($b->pivot->status !== 'selesai') $allDone = false;
                            if (in_array($b->pivot->status, ['diterima', 'diproses', 'menunggu_disposisi', 'didisposisikan'])) $anyProcess = true;
                        }
                        if ($allDone) $overallStatus = 'Selesai';
                        elseif ($anyProcess) $overallStatus = 'Diproses Dept';
                        else $overallStatus = 'Terdistribusi';
                    }
                    $status = $overallStatus;
                } else {
                    $myBagian = $s->bagians->where('id', Auth::user()->bagian_id)->first();
                    $status = ucfirst(str_replace('_', ' ', $myBagian ? $myBagian->pivot->status : 'menunggu'));
                }

                $row = array(
                    $no++,
                    $bagianNames,
                    $s->nomor_surat,
                    $s->perihal,
                    $s->bagians->count() > 0 ? $s->created_at->format('d M Y') : '-',
                    $status
                );

                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function cetakPdf(Request $request)
    {
        $user = Auth::user();
        $query = Surat::with('bagians');

        if (!$user->hasRole('Super Admin')) {
            $query->whereHas('bagians', function($q) use ($user) {
                $q->where('bagians.id', $user->bagian_id);
            });
        }

        if ($request->has('tanggal') && $request->tanggal != '') {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->has('bagian_id') && $request->bagian_id != '') {
            $query->whereHas('bagians', function($q) use ($request) {
                $q->where('bagians.id', $request->bagian_id);
            });
        }

        $surats = $query->latest()->get();

        return view('surat.pdf', compact('surats'));
    }

    public function create()
    {
        $bagians = \App\Models\Bagian::all();
        return view('surat.create', compact('bagians'));
    }

    public function store(StoreSuratRequest $request)
    {
        $filePath = $request->file('file_surat')->store('surat_files', 'public');

        $surat = Surat::create([
            'nomor_surat' => $request->nomor_surat,
            'tgl_surat' => now(),
            'perihal' => $request->perihal,
            'jenis' => $request->jenis,
            'file_path' => $filePath,
            'status' => 'diterima', // overall status
        ]);

        // If not super admin, assign to their own department immediately
        if (!Auth::user()->hasRole('Super Admin')) {
            $surat->bagians()->attach(Auth::user()->bagian_id, ['status' => 'diterima']);
        } // Super admin will distribute it later

        LogSurat::create([
            'surat_id' => $surat->id,
            'user_id' => Auth::id(),
            'aktivitas' => 'Input surat baru: ' . $surat->nomor_surat,
        ]);

        return redirect()->route('surat.index')->with('success', 'Surat berhasil disimpan.');
    }

    public function edit(Surat $surat)
    {
        $bagians = \App\Models\Bagian::all();
        return view('surat.edit', compact('surat', 'bagians'));
    }

    public function update(Request $request, Surat $surat)
    {
        $request->validate([
            'nomor_surat' => 'required|unique:surats,nomor_surat,' . $surat->id,
            'perihal' => 'required|string|max:255',
            'jenis' => 'required|in:masuk,keluar',
            'file_surat' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $data = [
            'nomor_surat' => $request->nomor_surat,
            'perihal' => $request->perihal,
            'jenis' => $request->jenis,
        ];

        if ($request->hasFile('file_surat')) {
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($surat->file_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($surat->file_path);
            }
            $data['file_path'] = $request->file('file_surat')->store('surat_files', 'public');
        }

        $surat->update($data);

        LogSurat::create([
            'surat_id' => $surat->id,
            'user_id' => Auth::id(),
            'aktivitas' => 'Memperbarui data surat',
        ]);

        return redirect()->route('surat.index')->with('success', 'Surat berhasil diperbarui.');
    }

    public function show(Surat $surat)
    {
        $bagians = \App\Models\Bagian::all();
        // Load bagians to see distribution status
        $surat->load('bagians');
        
        $userStatus = null;
        if (!Auth::user()->hasRole('Super Admin')) {
            $pivot = $surat->bagians()->where('bagian_id', Auth::user()->bagian_id)->first();
            $userStatus = $pivot ? $pivot->pivot->status : null;
        }

        // For disposition inside the department
        $users = User::where('id', '!=', Auth::id())
                     ->where('bagian_id', Auth::user()->bagian_id)
                     ->get();

        return view('surat.show', compact('surat', 'users', 'bagians', 'userStatus'));
    }

    // --- New Workflow Methods --- //

    public function distribusiBatch(Request $request, Surat $surat)
    {
        $request->validate([
            'bagian_ids' => 'required|array',
            'bagian_ids.*' => 'exists:bagians,id',
        ]);

        foreach ($request->bagian_ids as $bagianId) {
            // Check if already distributed
            if (!$surat->bagians->contains($bagianId)) {
                $surat->bagians()->attach($bagianId, ['status' => 'dikirim']);
                
                $bagian = \App\Models\Bagian::find($bagianId);
                LogSurat::create([
                    'surat_id' => $surat->id,
                    'user_id' => Auth::id(),
                    'aktivitas' => 'Surat didistribusikan ke bagian: ' . $bagian->name,
                ]);
            }
        }

        return back()->with('success', 'Surat berhasil didistribusikan ke bagian terpilih.');
    }

    public function terimaSurat(Surat $surat)
    {
        $surat->bagians()->updateExistingPivot(Auth::user()->bagian_id, ['status' => 'diterima']);

        LogSurat::create([
            'surat_id' => $surat->id,
            'user_id' => Auth::id(),
            'aktivitas' => 'Surat diterima oleh Admin Bagian',
        ]);

        return back()->with('success', 'Surat berhasil diterima.');
    }

    public function naikkanKeKabag(Surat $surat)
    {
        $surat->bagians()->updateExistingPivot(Auth::user()->bagian_id, ['status' => 'menunggu_disposisi']);

        LogSurat::create([
            'surat_id' => $surat->id,
            'user_id' => Auth::id(),
            'aktivitas' => 'Surat dinaikkan ke Kepala Bagian untuk disposisi',
        ]);

        return back()->with('success', 'Surat dinaikkan ke Kabag.');
    }

    public function storeDisposisi(Request $request, Surat $surat)
    {
        $request->validate([
            'untuk_id' => 'required|exists:users,id',
            'instruksi' => 'required|string',
        ]);

        \App\Models\Disposisi::create([
            'surat_id' => $surat->id,
            'dari_id' => Auth::id(),
            'untuk_id' => $request->untuk_id,
            'instruksi' => $request->instruksi,
            'catatan_kabag' => $request->catatan_kabag,
        ]);

        $surat->bagians()->updateExistingPivot(Auth::user()->bagian_id, ['status' => 'didisposisikan']);

        LogSurat::create([
            'surat_id' => $surat->id,
            'user_id' => Auth::id(),
            'aktivitas' => 'Kepala Bagian memberikan disposisi',
        ]);

        return back()->with('success', 'Disposisi berhasil dikirim.');
    }

    public function prosesDiBagian(Surat $surat)
    {
        $surat->bagians()->updateExistingPivot(Auth::user()->bagian_id, ['status' => 'diproses']);

        LogSurat::create([
            'surat_id' => $surat->id,
            'user_id' => Auth::id(),
            'aktivitas' => 'Surat mulai diproses oleh Admin Bagian',
        ]);

        return back()->with('success', 'Status surat diperbarui menjadi sedang diproses.');
    }

    public function selesaiDiBagian(Surat $surat)
    {
        $surat->bagians()->updateExistingPivot(Auth::user()->bagian_id, ['status' => 'selesai']);

        LogSurat::create([
            'surat_id' => $surat->id,
            'user_id' => Auth::id(),
            'aktivitas' => 'Surat diselesaikan oleh bagian terkait',
        ]);

        // Optional: Check if ALL bagians have finished, and update global status
        $allFinished = true;
        foreach($surat->bagians as $b) {
            $pivotStatus = $surat->bagians()->where('bagian_id', $b->id)->first()->pivot->status;
            if ($pivotStatus !== 'selesai') {
                $allFinished = false;
                break;
            }
        }
        if ($allFinished) {
            $surat->update(['status' => 'selesai']);
        }

        return back()->with('success', 'Status surat diperbarui menjadi selesai.');
    }

    public function destroy(Surat $surat)
    {
        if (!Auth::user()->hasRole('Super Admin') && !Auth::user()->can('input surat')) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus surat ini.');
        }

        if ($surat->bagians()->count() == 0) {
            // Delete the file from storage
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($surat->file_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($surat->file_path);
            }
            \App\Models\LogSurat::where('surat_id', $surat->id)->delete();
            \App\Models\Disposisi::where('surat_id', $surat->id)->delete();
            $surat->bagians()->detach();
            $surat->delete();

            return back()->with('success', 'Surat berhasil dihapus.');
        } else {
            $surat->update(['is_delete_requested' => true]);
            
            LogSurat::create([
                'surat_id' => $surat->id,
                'user_id' => Auth::id(),
                'aktivitas' => 'Meminta persetujuan hapus surat',
            ]);

            return back()->with('success', 'Permintaan hapus telah diajukan kepada penerima.');
        }
    }

    public function approveDelete(Surat $surat)
    {
        if (!Auth::user()->hasRole('Super Admin')) {
             if (!$surat->bagians->contains(Auth::user()->bagian_id)) {
                 abort(403, 'Anda tidak berwenang menyetujui penghapusan surat ini.');
             }
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($surat->file_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($surat->file_path);
        }
        \App\Models\LogSurat::where('surat_id', $surat->id)->delete();
        \App\Models\Disposisi::where('surat_id', $surat->id)->delete();
        $surat->bagians()->detach();
        $surat->delete();

        return back()->with('success', 'Surat berhasil dihapus permanen.');
    }

    public function rejectDelete(Surat $surat)
    {
        if (!Auth::user()->hasRole('Super Admin')) {
             if (!$surat->bagians->contains(Auth::user()->bagian_id)) {
                 abort(403, 'Anda tidak berwenang.');
             }
        }

        $surat->update(['is_delete_requested' => false]);

        LogSurat::create([
            'surat_id' => $surat->id,
            'user_id' => Auth::id(),
            'aktivitas' => 'Penerima menolak permintaan hapus surat',
        ]);

        return back()->with('success', 'Permintaan hapus telah ditolak, surat tidak jadi dihapus.');
    }

}
