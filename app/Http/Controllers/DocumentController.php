<?php

namespace App\Http\Controllers;
use App\Models\Document;
use App\Models\DocumentVersion;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'content'=>'required'
        ]);

            $document = Document::create([
            'title'   => $request->title,
            'slug' => Str::slug($request->title.'-'.time()),
            'user_id' => 1
        ]);

        $version = DocumentVersion::create([
            'document_id'=>$document->id,
            'version_number'=>1,
            'content'=>$request->content,
        ]);

        return response()->json([
            'document'=>$document,
            'latest_version'=>$version
        ]);
    }

    public function show($id)
    {
        $document = Document::with('latestVersion')->findOrFail($id);
        return response()->json($document);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'content'=>'required'
        ]);

        $document = Document::findOrFail($id);

        $nextVersion =
            ($document->versions()->max('version_number') ?? 0) + 1;

        $version = DocumentVersion::create([
            'document_id'=>$document->id,
            'version_number'=>$nextVersion,
            'content'=>$request->content,
        ]);

        return response()->json([
            'document'=>$document,
            'latest_version'=>$version
        ]);
    }

    // LIST DOCUMENTS WITH LATEST VERSION
    public function index()
    {
        return Document::with('latestVersion')->get();
    }

    // LIST ALL VERSIONS
    public function versions($id)
    {
        return DocumentVersion::where('document_id',$id)
            ->orderBy('version_number','asc')
            ->get();
    }

    public function updatePreversions($id, $version)
    {
        $document = Document::findOrFail($id);

        $current = $document->versions()
            ->where('version_number', $version)
            ->first();

        if (!$current) {
            return response()->json([
                'message' => 'version not found'
            ], 404);
        }

        if ($current->version_number <= 1) {
            return response()->json([
                'message' => 'already lowest version'
            ], 400);
        }
        $current->update([
            'version_number' => $current->version_number - 1
        ]);

        return response()->json([
            'message' => 'version downgraded successfully',
            'version' => $current
        ]);
    }
}
