<?php

namespace App\Http\Controllers\Admin;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AnnouncementController extends CrudController
{
    protected function modelClass(): string
    {
        return Announcement::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Pengumuman',
            'description' => 'Informasi resmi yang tampil pada halaman pengumuman.',
            'route' => 'admin.announcements',
            'permission' => 'announcement',
            'upload_dir' => 'announcements',
            'search' => ['title', 'content'],
            'order' => ['created_at', 'desc'],
            'columns' => [
                ['label' => 'Judul', 'key' => 'title'],
                ['label' => 'Mulai', 'key' => 'start_date', 'type' => 'date'],
                ['label' => 'Berakhir', 'key' => 'end_date', 'type' => 'date'],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'content', 'label' => 'Isi Pengumuman', 'type' => 'richtext', 'required' => true, 'rules' => 'required|string'],
                ['name' => 'file', 'label' => 'Lampiran', 'type' => 'file', 'hint' => 'PDF atau dokumen pendukung, maks 5 MB.', 'rules' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:5120'],
                ['name' => 'start_date', 'label' => 'Tanggal Mulai', 'type' => 'date'],
                ['name' => 'end_date', 'label' => 'Tanggal Berakhir', 'type' => 'date', 'rules' => 'nullable|date|after_or_equal:start_date'],
            ],
        ];
    }
}
