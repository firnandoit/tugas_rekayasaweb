<?php

namespace App\Http\Controllers\Admin;

use App\Models\Event;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class EventController extends CrudController
{
    protected function modelClass(): string
    {
        return Event::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Agenda',
            'description' => 'Jadwal kegiatan madrasah yang akan datang.',
            'route' => 'admin.events',
            'permission' => 'event',
            'upload_dir' => 'events',
            'search' => ['title', 'location'],
            'order' => ['start_at', 'desc'],
            'columns' => [
                ['label' => 'Judul', 'key' => 'title'],
                ['label' => 'Lokasi', 'key' => 'location'],
                ['label' => 'Mulai', 'key' => 'start_at', 'type' => 'datetime'],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Agenda', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'richtext'],
                ['name' => 'location', 'label' => 'Lokasi', 'type' => 'text'],
                ['name' => 'start_at', 'label' => 'Mulai', 'type' => 'datetime', 'required' => true, 'rules' => 'required|date'],
                ['name' => 'end_at', 'label' => 'Selesai', 'type' => 'datetime', 'rules' => 'nullable|date|after_or_equal:start_at'],
            ],
        ];
    }
}
