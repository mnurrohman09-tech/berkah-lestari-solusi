<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\RecruitedCandidate;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CandidateController extends Controller
{
    private function buildStats(): array
    {
        $articles = class_exists(Article::class) ? Article::latest()->get() : collect();
        $services = class_exists(Service::class) ? Service::latest()->get() : collect();

        return [
            'candidates' => RecruitedCandidate::count(),
            'gallery'    => RecruitedCandidate::whereNotNull('foto')->count()
                            + $articles->whereNotNull('gambar')->count(),
            'articles'   => $articles->count(),
            'services'   => $services->count(),
        ];
    }

    private function supabaseBaseUrl(): string
    {
        $url = trim((string) (env('SUPABASE_URL') ?: env('AWS_ENDPOINT') ?: 'https://ajctwohkscsopgyyzdmw.supabase.co'));
        $url = preg_replace('#/storage/v1/s3/?$#', '', rtrim($url, '/'));
        $url = preg_replace('#/storage/v1/?$#', '', rtrim((string) $url, '/'));

        if ($url === '') {
            throw new \RuntimeException('SUPABASE_URL atau AWS_ENDPOINT belum diatur.');
        }

        return $url;
    }

    private function supabaseProjectRef(): string
    {
        $baseUrl = $this->supabaseBaseUrl();
        $host = (string) parse_url($baseUrl, PHP_URL_HOST);

        if ($host !== '' && preg_match('/^([a-z0-9-]+)\.supabase\.co$/i', $host, $matches)) {
            return $matches[1];
        }

        return 'ajctwohkscsopgyyzdmw';
    }

    private function supabaseBucket(): string
    {
        return trim((string) (env('SUPABASE_BUCKET') ?: env('AWS_BUCKET') ?: 'test'));
    }

    private function supabaseKey(): string
    {
        $key = trim((string) (
            env('SUPABASE_SERVICE_ROLE_KEY')
            ?: env('SUPABASE_KEY')
            ?: env('SUPABASE_ANON_KEY')
        ));

        if ($key === '') {
            throw new \RuntimeException('SUPABASE_KEY belum diatur di Environment Variables.');
        }

        return $key;
    }

    private function uploadToS3($file, string $folder): string
    {
        $baseUrl    = $this->supabaseBaseUrl();
        $bucket     = $this->supabaseBucket();
        $apiKey     = $this->supabaseKey();
        $projectRef = $this->supabaseProjectRef();
        $filename   = $file->hashName();
        $objectPath = trim($folder, '/') . '/' . $filename;
        $mimeType   = $file->getMimeType() ?: 'application/octet-stream';
        $contents   = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new \RuntimeException('Gagal membaca file yang diunggah.');
        }

        $uploadUrl = $baseUrl . '/storage/v1/object/' . $bucket . '/' . $objectPath;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'apikey'        => $apiKey,
            'x-project-ref' => $projectRef,
            'Content-Type'  => $mimeType,
            'x-upsert'      => 'true',
        ])->withBody($contents, $mimeType)->post($uploadUrl);

        if (! $response->successful()) {
            throw new \RuntimeException(
                'Gagal mengunggah ke Supabase Storage (' . $response->status() . '): ' . $response->body()
            );
        }

        return $baseUrl . '/storage/v1/object/public/' . $bucket . '/' . $objectPath;
    }

    private function deleteFromS3(?string $fileOrUrl): void
    {
        if (! $fileOrUrl) {
            return;
        }

        try {
            $baseUrl    = $this->supabaseBaseUrl();
            $bucket     = $this->supabaseBucket();
            $apiKey     = $this->supabaseKey();
            $projectRef = $this->supabaseProjectRef();
        } catch (\Throwable) {
            return;
        }

        $objectPath = null;

        if (Str::startsWith($fileOrUrl, ['http://', 'https://'])) {
            $publicPrefix = $baseUrl . '/storage/v1/object/public/' . $bucket . '/';
            if (Str::startsWith($fileOrUrl, $publicPrefix)) {
                $objectPath = ltrim(Str::after($fileOrUrl, $publicPrefix), '/');
            }
        } else {
            $objectPath = ltrim($fileOrUrl, '/');
        }

        if (! $objectPath) {
            return;
        }

        $deleteUrl = $baseUrl . '/storage/v1/object/' . $bucket . '/' . $objectPath;

        Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'apikey'        => $apiKey,
            'x-project-ref' => $projectRef,
        ])->delete($deleteUrl);
    }

    public function index(Request $request)
    {
        $query = RecruitedCandidate::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('posisi', 'like', "%{$search}%")
                  ->orWhere('departemen', 'like', "%{$search}%");
            });
        }

        $candidates = $query->paginate(10)->withQueryString();
        $galleryCandidates = RecruitedCandidate::whereNotNull('foto')->latest()->get();

        $articles = class_exists(Article::class) ? Article::latest()->get() : collect();
        $services = class_exists(Service::class) ? Service::latest()->get() : collect();
        $profile  = class_exists(CompanyProfile::class) ? CompanyProfile::first() : null;
        $stats    = $this->buildStats();

        return view('admin.dashboard', compact(
            'candidates',
            'galleryCandidates',
            'articles',
            'services',
            'profile',
            'stats'
        ));
    }

    public function candidatesIndex(Request $request)
    {
        $query = RecruitedCandidate::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('posisi', 'like', "%{$search}%")
                  ->orWhere('departemen', 'like', "%{$search}%");
            });
        }

        $candidates = $query->paginate(10)->withQueryString();
        $galleryCandidates = RecruitedCandidate::whereNotNull('foto')->latest()->get();
        $stats = $this->buildStats();

        return view('admin.candidates', compact('candidates', 'galleryCandidates', 'stats'));
    }

    public function articlesIndex()
    {
        $articles = class_exists(Article::class) ? Article::latest()->get() : collect();
        $stats    = $this->buildStats();

        return view('admin.articles', compact('articles', 'stats'));
    }

    public function servicesIndex()
    {
        $services = class_exists(Service::class) ? Service::latest()->get() : collect();
        $stats    = $this->buildStats();

        return view('admin.services', compact('services', 'stats'));
    }

    public function profileIndex()
    {
        $profile = class_exists(CompanyProfile::class) ? CompanyProfile::first() : null;
        $stats   = $this->buildStats();

        return view('admin.profile', compact('profile', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'     => ['required', 'string', 'max:255'],
            'posisi'           => ['required', 'string', 'max:255'],
            'departemen'       => ['nullable', 'string', 'max:255'],
            'tanggal_direkrut' => ['required', 'date'],
            'status'           => ['required', 'string', 'max:100'],
            'catatan'          => ['nullable', 'string'],
            'foto'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->uploadToS3($request->file('foto'), 'candidates');
        }

        RecruitedCandidate::create($validated);

        return redirect()->route('admin.candidates.index')->with('success', 'Data kandidat berhasil ditambahkan.');
    }

    public function update(Request $request, RecruitedCandidate $candidate)
    {
        $validated = $request->validate([
            'nama_lengkap'     => ['required', 'string', 'max:255'],
            'posisi'           => ['required', 'string', 'max:255'],
            'departemen'       => ['nullable', 'string', 'max:255'],
            'tanggal_direkrut' => ['required', 'date'],
            'status'           => ['required', 'string', 'max:100'],
            'catatan'          => ['nullable', 'string'],
            'foto'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $this->deleteFromS3($candidate->foto);
            $validated['foto'] = $this->uploadToS3($request->file('foto'), 'candidates');
        }

        $candidate->update($validated);

        return redirect()->route('admin.candidates.index')->with('success', 'Data kandidat berhasil diperbarui.');
    }

    public function destroy(RecruitedCandidate $candidate)
    {
        $this->deleteFromS3($candidate->foto);
        $candidate->delete();

        return redirect()->route('admin.candidates.index')->with('success', 'Data kandidat berhasil dihapus.');
    }

    public function exportPdf()
    {
        $candidates = RecruitedCandidate::orderBy('tanggal_direkrut', 'desc')->get();

        $pdf = Pdf::setOptions(['isRemoteEnabled' => true])
            ->loadView('admin.candidates-pdf', compact('candidates'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('kandidat-direkrut-' . now()->format('Y-m-d') . '.pdf');
    }

    // ===== TAMBAHAN CRUD ARTIKEL / BERITA =====
    public function storeArticle(Request $request)
    {
        $validated = $request->validate([
            'judul'          => ['required', 'string', 'max:255'],
            'ringkasan'      => ['nullable', 'string', 'max:500'],
            'konten'         => ['required', 'string'],
            'tanggal_terbit' => ['required', 'date'],
            'gambar'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->uploadToS3($request->file('gambar'), 'articles');
        }

        Article::create($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel/berita berhasil ditambahkan.');
    }

    public function updateArticle(Request $request, Article $article)
    {
        $validated = $request->validate([
            'judul'          => ['required', 'string', 'max:255'],
            'ringkasan'      => ['nullable', 'string', 'max:500'],
            'konten'         => ['required', 'string'],
            'tanggal_terbit' => ['required', 'date'],
            'gambar'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $this->deleteFromS3($article->gambar);
            $validated['gambar'] = $this->uploadToS3($request->file('gambar'), 'articles');
        }

        $article->update($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel/berita berhasil diperbarui.');
    }

    public function destroyArticle(Article $article)
    {
        $this->deleteFromS3($article->gambar);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel/berita berhasil dihapus.');
    }

    // ===== TAMBAHAN CRUD PRODUK / LAYANAN =====
    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:255'],
            'deskripsi'    => ['required', 'string'],
            'status'       => ['required', 'string', 'max:100'],
            'gambar'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->uploadToS3($request->file('gambar'), 'services');
        }

        Service::create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Produk/layanan berhasil ditambahkan.');
    }

    public function updateService(Request $request, Service $service)
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:255'],
            'deskripsi'    => ['required', 'string'],
            'status'       => ['required', 'string', 'max:100'],
            'gambar'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $this->deleteFromS3($service->gambar);
            $validated['gambar'] = $this->uploadToS3($request->file('gambar'), 'services');
        }

        $service->update($validated);

        return redirect()->route('admin.services.index')->with('success', 'Produk/layanan berhasil diperbarui.');
    }

    public function destroyService(Service $service)
    {
        $this->deleteFromS3($service->gambar);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Produk/layanan berhasil dihapus.');
    }

    // ===== TAMBAHAN SIMPAN / UPDATE PROFIL PERUSAHAAN =====
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'tagline'         => ['nullable', 'string', 'max:255'],
            'tentang'         => ['required', 'string'],
            'visi'            => ['nullable', 'string'],
            'misi'            => ['nullable', 'string'],
            'alamat'          => ['nullable', 'string', 'max:500'],
            'email'           => ['nullable', 'email', 'max:255'],
            'telepon'         => ['nullable', 'string', 'max:50'],
        ]);

        $profile = CompanyProfile::first();
        if ($profile) {
            $profile->update($validated);
        } else {
            CompanyProfile::create($validated);
        }

        return redirect()->route('admin.profile.index')->with('success', 'Profil perusahaan berhasil disimpan.');
    }
}