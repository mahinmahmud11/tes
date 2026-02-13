<?php

namespace App\Http\Controllers;

use App\Services\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function __construct(
        protected SiteSettings $siteSettings
    ) {}

    /**
     * Halaman pengaturan (logo). Hanya Admin.
     */
    public function index()
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $logoUrl = $this->siteSettings->getLogoUrl();
        $companyAddress = $this->siteSettings->getCompanyAddress();

        return view('settings.index', compact('logoUrl', 'companyAddress'));
    }

    /**
     * Upload logo. Hanya Admin.
     */
    public function updateLogo(Request $request)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
        ]);

        $this->siteSettings->setLogo($request->file('logo'));

        return redirect()->route('settings.index')->with('success', __('Logo berhasil diperbarui.'));
    }

    /**
     * Hapus logo (kembali ke teks default). Hanya Admin.
     */
    public function removeLogo()
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $this->siteSettings->removeLogo();

        return redirect()->route('settings.index')->with('success', __('Logo dihapus. Tampilan kembali ke teks default.'));
    }

    /**
     * Update company address. Hanya Admin.
     */
    public function updateAddress(Request $request)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'company_address' => 'nullable|string|max:500',
        ]);

        $this->siteSettings->setCompanyAddress($request->company_address ?? '');

        return redirect()->route('settings.index')->with('success', __('Alamat perusahaan berhasil diperbarui.'));
    }
}
