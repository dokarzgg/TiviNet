<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CompanyProfileRequest;
use App\Models\CompanyProfile;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    /**
     * Menampilkan profil perusahaan yang aktif (atau tombol buat jika belum ada).
     */
    public function index(): View
    {
        $profile = CompanyProfile::query()->first();

        return view('admin.company-profile.index', compact('profile'));
    }

    /**
     * Menampilkan form pembuatan profil perusahaan baru.
     */
    public function create(): View|RedirectResponse
    {
        if ($existing = CompanyProfile::query()->first()) {
            return redirect()->route('admin.company-profile.edit', $existing)
                ->with('success', 'Profil perusahaan sudah tersedia, silakan ubah datanya di sini.');
        }

        $defaults = CompanyProfile::current();

        return view('admin.company-profile.create', compact('defaults'));
    }

    /**
     * Menyimpan profil perusahaan baru ke database.
     */
    public function store(CompanyProfileRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = ImageStorage::store($request->file('logo'), 'company');
        }

        CompanyProfile::create($data);

        return redirect()->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan berhasil dibuat.');
    }

    /**
     * Menampilkan form ubah profil perusahaan.
     */
    public function edit(CompanyProfile $companyProfile): View
    {
        return view('admin.company-profile.edit', compact('companyProfile'));
    }

    /**
     * Memperbarui data profil perusahaan dan mengganti logo lama bila ada file baru.
     */
    public function update(CompanyProfileRequest $request, CompanyProfile $companyProfile): RedirectResponse
    {
        $data = $request->validated();

        if ($request->boolean('remove_logo') && ! $request->hasFile('logo')) {
            ImageStorage::delete($companyProfile->logo);
            $data['logo'] = null;
        } else {
            $data['logo'] = ImageStorage::replace(
                $companyProfile->logo,
                $request->file('logo'),
                'company'
            );
        }

        $companyProfile->update($data);

        return redirect()->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    /**
     * Menghapus record profil perusahaan beserta file logonya.
     */
    public function destroy(CompanyProfile $companyProfile): RedirectResponse
    {
        ImageStorage::delete($companyProfile->logo);
        $companyProfile->delete();

        return redirect()->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
