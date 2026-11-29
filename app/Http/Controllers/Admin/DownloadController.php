<?php

namespace App\Http\Controllers\Admin;

use App\Models\Download;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class DownloadController extends CrudController
{
    protected function modelClass(): string
    {
        return Download::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Unduhan',
            'description' => 'Berkas yang dapat diunduh pengunjung situs.',
            'route' => 'admin.downloads',
            'permission' => 'download',
            'upload_dir' => 'downloads',
            'search' => ['title', 'category'],
            'order' => ['created_at', 'desc'],
            'columns' => [
                ['label' => 'Judul', 'key' => 'title'],
                ['label' => 'Kategori', 'key' => 'category'],
                ['label' => 'Diunduh', 'key' => 'download_count'],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Berkas', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'category', 'label' => 'Kategori', 'type' => 'text', 'placeholder' => 'Akademik, PPDB, Kesiswaan'],
                ['name' => 'file', 'label' => 'Berkas', 'type' => 'file', 'required' => true, 'rules' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip|max:10240', 'hint' => 'PDF, dokumen, atau ZIP. Maks 10 MB.'],
            ],
        ];
    }
}
