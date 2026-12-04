<?php

namespace App\Http\Controllers;
use App\Imports\KeywordsImport;
use App\Models\Keyword;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class KeywordController extends Controller
{
public function index()
    {
$keywords = Keyword::orderByDesc('cpc')
    ->orderBy('id')
    ->paginate(10);

return view('keywords.index', compact('keywords'));
    }

public function create()
    {
return view('keywords.create');
    }

public function store(Request $request)
    {
$validated = $request->validate([
'keyword' => ['required', 'string', 'max:255'],
'search_volume' => ['nullable', 'integer', 'min:0'],
'competition' => ['nullable', 'string', 'max:100'],
'cpc' => ['nullable', 'numeric', 'min:0'],
        ]);

$validated['status'] = 'baru';

Keyword::create($validated);

return redirect()
->route('keywords.index')
->with('success', 'Keyword berhasil disimpan.');
    }

public function edit(Keyword $keyword)
    {
return view('keywords.edit', compact('keyword'));
    }

public function update(Request $request, Keyword $keyword)
    {
$validated = $request->validate([
'keyword' => ['required', 'string', 'max:255'],
'search_volume' => ['nullable', 'integer', 'min:0'],
'competition' => ['nullable', 'string', 'max:100'],
'cpc' => ['nullable', 'numeric', 'min:0'],
'status' => ['required', 'string', 'max:50'],
        ]);

$keyword->update($validated);

return redirect()
->route('keywords.index')
->with('success', 'Keyword berhasil diperbarui.');
    }

    public function destroy(Keyword $keyword)
    {
        $keyword->delete();

        return redirect()
            ->route('keywords.index')
            ->with('success', 'Keyword berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $import = new KeywordsImport;
        Excel::import($import, $request->file('file'));

        return redirect()
            ->route('keywords.index')
            ->with('success', $import->imported . ' keyword berhasil diimpor.');
    }
}