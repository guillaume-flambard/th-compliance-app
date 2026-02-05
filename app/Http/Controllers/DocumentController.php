<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Models\Company;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class DocumentController extends Controller
{
    /**
     * Display a listing of documents.
     */
    public function index(Request $request): Response
    {
        // All user's documents across all companies
        $documents = Document::whereHasMorph(
            'documentable',
            [Company::class],
            function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            }
        )
            ->latest()
            ->get()
            ->map(fn($doc) => [
                'id' => $doc->id,
                'title' => $doc->title,
                'type' => $doc->type,
                'file_name' => $doc->file_name,
                'file_path' => $doc->file_path,
                'file_size' => $doc->file_size,
                'mime_type' => $doc->mime_type,
                'documentable_type' => class_basename($doc->documentable_type),
                'documentable_id' => $doc->documentable_id,
                'created_at' => $doc->created_at->toDateString(),
            ]);

        return Inertia::render('documents/index', [
            'documents' => $documents,
        ]);
    }

    /**
     * Show the form for creating a new document for a company.
     */
    public function create(Request $request, Company $company): Response
    {
        $this->authorize('view', $company);

        return Inertia::render('documents/create', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
            ],
        ]);
    }

    /**
     * Store a newly created document.
     */
    public function store(StoreDocumentRequest $request, Company $company)
    {
        $this->authorize('update', $company);

        $validated = $request->validated();

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('documents/companies/' . $company->id, 'public');

            $validated['file_path'] = $path;
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['file_size'] = $file->getSize();
            $validated['mime_type'] = $file->getMimeType();
        }

        $document = $company->documents()->create($validated);

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'Document uploaded successfully.');
    }

    /**
     * Display the specified document.
     */
    public function show(Request $request, Company $company, Document $document): Response
    {
        $this->authorize('view', $company);

        if ($document->documentable_id !== $company->id) {
            abort(404);
        }

        // Generate temporary download URL
        $downloadUrl = $document->file_path
            ? Storage::disk('public')->url($document->file_path)
            : null;

        return Inertia::render('documents/show', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
            ],
            'document' => [
                'id' => $document->id,
                'title' => $document->title,
                'type' => $document->type,
                'file_name' => $document->file_name,
                'file_path' => $document->file_path,
                'file_size' => $document->file_size,
                'mime_type' => $document->mime_type,
                'metadata' => $document->metadata,
                'created_at' => $document->created_at->toDateString(),
                'download_url' => $downloadUrl,
            ],
        ]);
    }

    /**
     * Download the document file.
     */
    public function download(Request $request, Company $company, Document $document)
    {
        $this->authorize('view', $company);

        if ($document->documentable_id !== $company->id) {
            abort(404);
        }

        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'File not found');
        }

        return Storage::disk('public')->download(
            $document->file_path,
            $document->file_name
        );
    }

    /**
     * Show the form for editing the specified document.
     */
    public function edit(Request $request, Company $company, Document $document): Response
    {
        $this->authorize('update', $company);

        if ($document->documentable_id !== $company->id) {
            abort(404);
        }

        return Inertia::render('documents/edit', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
            ],
            'document' => [
                'id' => $document->id,
                'title' => $document->title,
                'type' => $document->type,
                'file_name' => $document->file_name,
                'metadata' => $document->metadata,
            ],
        ]);
    }

    /**
     * Update the specified document.
     */
    public function update(UpdateDocumentRequest $request, Company $company, Document $document)
    {
        $this->authorize('update', $company);

        if ($document->documentable_id !== $company->id) {
            abort(404);
        }

        $validated = $request->validated();

        // Handle file replacement if new file uploaded
        if ($request->hasFile('file')) {
            // Delete old file
            if ($document->file_path) {
                Storage::disk('public')->delete($document->file_path);
            }

            $file = $request->file('file');
            $path = $file->store('documents/companies/' . $company->id, 'public');

            $validated['file_path'] = $path;
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['file_size'] = $file->getSize();
            $validated['mime_type'] = $file->getMimeType();
        }

        $document->update($validated);

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'Document updated successfully.');
    }

    /**
     * Remove the specified document.
     */
    public function destroy(Request $request, Company $company, Document $document)
    {
        $this->authorize('update', $company);

        if ($document->documentable_id !== $company->id) {
            abort(404);
        }

        // Delete file from storage
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'Document deleted successfully.');
    }
}
