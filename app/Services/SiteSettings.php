<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class SiteSettings
{
    protected string $settingsPath = 'app/site.json';

    protected function getSettingsPath(): string
    {
        return storage_path($this->settingsPath);
    }

    /**
     * Baca file settings JSON.
     */
    public function getSettings(): array
    {
        $path = $this->getSettingsPath();
        if (! is_file($path)) {
            return [];
        }
        $content = file_get_contents($path);
        $decoded = json_decode($content, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Tulis settings ke file JSON.
     */
    public function setSettings(array $data): void
    {
        $path = $this->getSettingsPath();
        $dir = dirname($path);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Nama file logo yang tersimpan (misal: logo.png), atau null jika belum ada.
     */
    public function getLogoFilename(): ?string
    {
        $settings = $this->getSettings();
        $filename = $settings['logo'] ?? null;
        if (! $filename || ! Storage::disk('public')->exists($filename)) {
            return null;
        }

        return $filename;
    }

    /**
     * URL publik untuk logo, atau null jika belum ada logo.
     */
    public function getLogoUrl(): ?string
    {
        $filename = $this->getLogoFilename();
        if (! $filename) {
            return null;
        }

        return Storage::disk('public')->url($filename);
    }

    /**
     * Simpan logo baru. Hapus file logo lama, simpan file baru, update settings.
     * Mengembalikan nama file yang disimpan.
     */
    public function setLogo(\Illuminate\Http\UploadedFile $file): string
    {
        $disk = Storage::disk('public');
        $oldFilename = $this->getLogoFilename();
        if ($oldFilename) {
            $disk->delete($oldFilename);
        }

        $ext = $file->getClientOriginalExtension() ?: 'png';
        $filename = 'logo.' . strtolower($ext);
        $file->storeAs('', $filename, 'public');

        $settings = $this->getSettings();
        $settings['logo'] = $filename;
        $this->setSettings($settings);

        return $filename;
    }

    /**
     * Hapus logo (kembali ke teks default).
     */
    public function removeLogo(): void
    {
        $filename = $this->getLogoFilename();
        if ($filename) {
            Storage::disk('public')->delete($filename);
        }
        $settings = $this->getSettings();
        unset($settings['logo']);
        $this->setSettings($settings);
    }

    /**
     * Path absolut untuk logo (untuk PDF generation).
     */
    public function getLogoPath(): ?string
    {
        $filename = $this->getLogoFilename();
        if (!$filename) {
            return null;
        }

        return Storage::disk('public')->path($filename);
    }

    /**
     * Get company address from settings atau default.
     */
    public function getCompanyAddress(): string
    {
        $settings = $this->getSettings();
        $address = $settings['company_address'] ?? null;
        
        if ($address && trim($address) !== '') {
            return $address;
        }

        // Default address dari config atau APP_URL
        $appUrl = config('app.url');
        $appName = config('app.name');
        $host = parse_url($appUrl, PHP_URL_HOST);
        
        return $appName . "\n" . ($host ?: 'www.example.com');
    }

    /**
     * Set company address.
     */
    public function setCompanyAddress(string $address): void
    {
        $settings = $this->getSettings();
        $settings['company_address'] = $address;
        $this->setSettings($settings);
    }
}
