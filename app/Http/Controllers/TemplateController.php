<?php

namespace App\Http\Controllers;

use App\Models\DocumentTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TemplateController extends Controller
{
    private $services = [
        'Transfer domain',
        'Permohonan domain Baru',
        'Permintaan SIDEKA-NG',
        'Permintaan SID',
        'Perpanjangan Domain',
        'Update NS',
        'Umum',
    ];

    public function index()
    {
        return view('admin.templates', [
            'templates' => DocumentTemplate::latest()->paginate(10),
            'services' => $this->services,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'service' => ['required', 'in:'.implode(',', $this->services)],
            'document' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
        ]);

        $file = $request->file('document');
        $path = $file->store('document-templates');
        abort_unless($path, 500, 'Template gagal disimpan.');

        DocumentTemplate::create([
            'name' => $data['name'],
            'service' => $data['service'],
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('admin.templates.index')->with('status', 'Template dokumen berhasil disimpan.');
    }

    public function download(DocumentTemplate $template)
    {
        abort_unless(Storage::disk('local')->exists($template->file_path), 404);

        return Storage::disk('local')->download($template->file_path, $template->original_name);
    }

    public function destroy(DocumentTemplate $template)
    {
        $disk = Storage::disk('local');
        abort_unless($disk->exists($template->file_path), 404, 'File template tidak ditemukan.');
        abort_unless($disk->delete($template->file_path), 500, 'File template gagal dihapus.');
        $template->delete();

        return redirect()->route('admin.templates.index')->with('status', 'Template dokumen berhasil dihapus.');
    }
}
